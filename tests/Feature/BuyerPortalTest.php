<?php

namespace Tests\Feature;

use App\Filament\Buyer\Resources\Assignments\Pages\ManageAssignments;
use App\Filament\Buyer\Resources\Leads\Pages\ManageLeads;
use App\Filament\Buyer\Resources\Members\Pages\ManageMembers;
use App\Filament\Buyer\Resources\Products\Pages\ManageProducts;
use App\Filament\Buyer\Widgets\DistributionOverview;
use App\Filament\Buyer\Widgets\TierBreakdown;
use App\Models\Buyer\Activity;
use App\Models\Buyer\Assignment;
use App\Models\Buyer\Lead;
use App\Models\Buyer\Member;
use App\Models\Buyer\PaymentMethod;
use App\Models\Buyer\Product;
use App\Models\User;
use App\Support\BuyerWorkflow;
use App\Support\MemberExport;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class BuyerPortalTest extends TestCase
{
    use RefreshDatabase;

    private function admin(bool $finance = false): User
    {
        $user = User::factory()->create(['is_admin' => true]);
        if ($finance) {
            DB::table('buyer_finance_access')->insert(['user_id' => $user->id]);
        }
        $this->actingAs($user);
        Filament::setCurrentPanel('buyer');

        return $user;
    }

    private function applicant(): array
    {
        return ['name' => 'Alex Smith', 'email' => 'alex@example.org', 'phone' => '+1 415 555 0123', 'location' => 'Boston', 'consent' => '1'];
    }

    private function lead(): Lead
    {
        return Lead::create([...collect($this->applicant())->except('consent')->all(), 'source' => 'Store', 'applied_at' => now(), 'status' => 'Approved']);
    }

    private function product(): Product
    {
        return Product::create(['name' => 'Example bottle', 'brand' => 'Example', 'category' => 'Sports', 'asin' => 'B012345678', 'sku' => 'BTL1', 'amazon_url' => 'https://www.amazon.com/dp/B012345678', 'retail_cents' => 2350, 'cost_cents' => 1000, 'available' => 4]);
    }

    public function test_member_history_supports_short_and_full_ids_without_exposing_private_fields(): void
    {
        $this->get('/member')->assertOk()->assertSee('Find your membership');
        $member = BuyerWorkflow::convert($this->lead(), 1, today());
        $member->update(['notes' => 'Staff note only', 'tier_id' => 2]);
        $product = $this->product();
        $first = BuyerWorkflow::assign($member->id, $product->id, 2);
        BuyerWorkflow::transition($first, 'Shipped', 'Private tracking');
        BuyerWorkflow::transition(BuyerWorkflow::assign($member->id, $product->id, 1), 'Delivered');
        BuyerWorkflow::transition(BuyerWorkflow::assign($member->id, $product->id, 1), 'Cancelled');

        $suffix = substr($member->member_code, -8);
        foreach ([$suffix, 'SW-…'.$suffix, 'sw-...'.strtolower($suffix), $member->member_code] as $code) {
            $response = $this->post('/member', ['member_id' => $code])->assertOk()
                ->assertViewHas('received', 1)->assertViewHas('pending', 2)
                ->assertSee('Starter → Advanced')->assertSee('Shipped')->assertSee('Cancelled')
                ->assertDontSee($product->name)->assertDontSee($member->member_code)
                ->assertDontSee('Alex Smith')->assertDontSee('Staff note only')->assertDontSee('Private tracking');
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        }
        $this->post('/member', ['member_id' => $suffix, 'email' => 'other@example.com'])
            ->assertStatus(422)->assertDontSee($product->name);
        $this->post('/member', ['member_id' => $suffix, 'email' => strtoupper($member->email)])
            ->assertOk()->assertSee($product->name)->assertSee('$23.50')->assertViewHas('retail', 2350)
            ->assertDontSee($member->email)->assertDontSee($member->phone)
            ->assertDontSee('Private tracking')->assertDontSee('Staff note only');
    }

    public function test_ambiguous_suffix_requires_a_full_id_and_lookup_is_limited(): void
    {
        $first = BuyerWorkflow::convert($this->lead(), 1, today());
        $lead = $this->lead();
        $lead->update(['email' => 'another@example.org']);
        $second = BuyerWorkflow::convert($lead, 2, today());
        $suffix = substr($first->member_code, -8);
        $second->update(['member_code' => 'SW-'.str_repeat('A', 18).$suffix]);
        $this->post('/member', ['member_id' => $suffix])->assertStatus(422)->assertSee('full member ID')->assertDontSee('Advanced');
        $this->post('/member', ['member_id' => $second->member_code])->assertOk()->assertSee('Advanced')->assertSee('No deliveries yet');
        foreach (range(1, 6) as $i) {
            $this->post('/member', ['member_id' => '%'])->assertStatus(422);
        }
        $this->post('/member', ['member_id' => $suffix])->assertStatus(429);
    }

    public function test_community_video_sources_support_partial_playback(): void
    {
        $this->get('/buyer/apply')->assertOk()->assertSeeInOrder([
            'apply-logo', 'controls playsinline', 'community-poster.webp',
            'community-540.mp4', 'community-720.mp4', 'Play community video', 'Video progress',
            'Enter fullscreen', 'community-player.js', 'What would you like to try?',
        ]);
        foreach ([540, 720] as $height) {
            $this->get(route('buyer.video', $height), ['Range' => 'bytes=0-99'])
                ->assertStatus(206)->assertHeader('Content-Type', 'video/mp4')->assertHeader('Content-Length', '100');
        }
        $this->get('/buyer/community-999.mp4')->assertNotFound();
    }

    public function test_public_application_is_isolated_from_admin_and_cannot_self_approve(): void
    {
        $this->get('/buyer')->assertRedirect('/buyer/login');
        $this->get('/buyer/login')->assertOk()->assertSee('Buyer Portal');
        $this->get('/buyer/apply')->assertOk()->assertSee('participation terms')->assertDontSee('Amazon customer review')->assertDontSee('Amazon review');
        $this->post('/buyer/apply', [])->assertSessionHasErrors(['email', 'consent', 'phone', 'location']);
        $this->post('/buyer/apply', [...$this->applicant(), 'status' => 'Approved', 'notes' => 'not allowed', 'source' => 'forged'])->assertRedirect('/buyer/apply')->assertSessionHas('applied');
        $lead = Lead::sole();
        $this->assertSame('New', $lead->status);
        $this->assertSame('Website', $lead->source);
        $this->assertNull($lead->notes);
        $this->actingAs(User::factory()->create())->get('/buyer')->assertForbidden();
        $this->get('/buyer/members')->assertForbidden();
        $this->get('/buyer/payment-methods')->assertNotFound();
        $this->assertDatabaseCount('buyer_members', 0);
        $this->expectException(ValidationException::class);
        BuyerWorkflow::convert($lead, 1, today());
    }

    public function test_portal_pages_and_existing_admin_remain_separate(): void
    {
        $this->admin(true);
        $this->get('/buyer')->assertOk()->assertSee('Buyer Portal')->assertDontSee('SEO Settings');
        foreach (['leads', 'members', 'products', 'assignments', 'submissions', 'tiers', 'activities'] as $path) {
            $this->get('/buyer/'.$path)->assertOk();
        }
    }

    public function test_existing_panel_has_no_buyer_resources(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin')->assertOk()->assertSee('SEO Settings')->assertDontSee('Buyer Leads');
        $this->get('/admin/leads')->assertNotFound();
    }

    public function test_cancel_restore_convert_and_export(): void
    {
        $this->admin();
        $lead = $this->lead();
        Livewire::test(ManageLeads::class)->callTableAction('edit', $lead, ['status' => 'Cancelled'])->assertHasNoFormErrors();
        $this->assertNotNull($lead->refresh()->archived_at);
        Livewire::test(ManageLeads::class)->assertCanNotSeeTableRecords([$lead])->filterTable('archive', true)->assertCanSeeTableRecords([$lead])
            ->callTableAction('edit', $lead, ['status' => 'Approved'])->assertHasNoFormErrors();
        $this->assertNull($lead->refresh()->archived_at);
        Livewire::test(ManageLeads::class)->assertCanSeeTableRecords([$lead])
            ->callTableAction('convert', $lead, ['tier_id' => 1, 'joined_on' => today()->toDateString()])
            ->assertHasNoFormErrors()->assertCanNotSeeTableRecords([$lead]);
        Livewire::test(ManageLeads::class)->filterTable('status', 'Approved')->searchTable('Alex')->assertCanNotSeeTableRecords([$lead]);
        $this->assertDatabaseHas('buyer_leads', ['id' => $lead->id, 'status' => 'Approved']);
        $member = Member::sole();
        Livewire::test(ManageMembers::class)->assertCanSeeTableRecords([$member]);
        $this->assertSame('Starter', $member->tier->name);
        Livewire::test(ManageMembers::class)->callTableAction('tier', $member, ['tier_id' => 2])->assertHasNoFormErrors();
        $this->assertSame('Advanced', $member->refresh()->tier->name);
        $this->assertStringContainsString('Starter → Advanced', $member->history()->where('event', 'Tier changed')->sole()->summary());
        Livewire::test(ManageMembers::class)->searchTable('Alex')->callTableAction('export')->assertFileDownloaded();
        $this->expectException(ValidationException::class);
        BuyerWorkflow::convert($lead, 1, today());
    }

    public function test_assignment_delivery_history_and_tier_totals(): void
    {
        $this->admin();
        $member = BuyerWorkflow::convert($this->lead(), 1, today());
        $product = $this->product();
        Livewire::test(ManageAssignments::class)->callTableAction('assign', null, ['member_id' => $member->id, 'product_id' => $product->id, 'quantity' => 2])->assertHasNoFormErrors();
        $row = Assignment::sole();
        $this->assertSame(2, $product->refresh()->available);
        $this->assertEquals(0, Member::withDeliveryTotals()->sole()->received_cents);
        $product->update(['retail_cents' => 5000]);
        $member->update(['tier_id' => 3]);
        Livewire::test(ManageAssignments::class)->callTableAction('delivery', $row, ['status' => 'Shipped', 'tracking' => 'TRACK01'])->assertHasNoFormErrors();
        $this->assertSame('Shipped', $row->refresh()->status);
        Livewire::test(ManageAssignments::class)->callTableAction('delivery', $row, ['status' => 'Delivered'])->assertHasNoFormErrors();
        Livewire::test(ManageAssignments::class)->callTableAction('feedback', $row->refresh(), ['type' => 'Product feedback', 'body' => 'Useful handle'])->assertHasNoFormErrors();
        $this->assertSame('Useful handle', $member->submissions()->sole()->body);
        $this->assertSame(1, $row->tier_id);
        $this->assertEquals(4700, Member::withDeliveryTotals()->sole()->received_cents);
        $this->get('/buyer/tiers')->assertOk()->assertSee('$47.00');
        $this->get('/buyer/members')->assertOk()->assertSee('$47.00');
        Livewire::test(TierBreakdown::class)->assertSee('$47.00')->assertSee('$20.00');
        Livewire::test(DistributionOverview::class)->assertSee('$47.00')->assertSee('$20.00');
        Livewire::test(ManageMembers::class)->mountTableAction('profile', $member)->assertHasNoErrors();
        $this->view('buyer.profile', ['member' => Member::withDeliveryTotals()->sole()])
            ->assertSee("tab: 'overview'", false)
            ->assertSeeInOrder(['Units received', 'Units in transit', 'Delivered retail value (USD)', '$47.00'])
            ->assertSee('Contact & delivery')
            ->assertSee('Useful handle')->assertSee('TRACK01')
            ->assertSeeInOrder(['id="bp-activity"', 'x-cloak', "x-show=\"tab === 'activity'\"", 'Tier changed'], false);
        $this->view('buyer.product', ['product' => $product])->assertSee('Alex Smith');
        $this->expectException(ValidationException::class);
        BuyerWorkflow::transition($row, 'Cancelled');
    }

    public function test_only_outstanding_units_appear_on_member_list_and_overview(): void
    {
        $this->admin();
        $member = BuyerWorkflow::convert($this->lead(), 1, today());
        $product = $this->product();
        $first = BuyerWorkflow::assign($member->id, $product->id, 2);
        $second = BuyerWorkflow::assign($member->id, $product->id, 1);
        BuyerWorkflow::transition($second, 'Shipped', 'TRACK42');

        $profile = fn () => $this->view('buyer.profile', ['member' => Member::withDeliveryTotals()->sole()]);
        $this->get('/buyer/members')->assertOk()->assertSee('bm-initial')->assertSee('3 units pending');
        $profile()->assertSeeInOrder(['Pending delivery', 'TRACK42', $product->name.' × 2', 'Contact & delivery']);

        BuyerWorkflow::transition($first, 'Delivered');
        $this->get('/buyer/members')->assertSee('1 unit pending');
        $profile()->assertSeeInOrder(['Pending delivery', 'TRACK42', 'Contact & delivery', $product->name.' × 2']);

        BuyerWorkflow::transition($second, 'Cancelled');
        $this->get('/buyer/members')->assertDontSee('1 unit pending');
        $profile()->assertDontSee('Pending delivery')->assertSee('TRACK42')->assertSee('Cancelled');
    }

    public function test_stock_cannot_be_oversold_or_released_twice(): void
    {
        $this->admin();
        $member = BuyerWorkflow::convert($this->lead(), 1, today());
        $product = $this->product();
        $assignment = BuyerWorkflow::assign($member->id, $product->id, 3);
        try {
            BuyerWorkflow::assign($member->id, $product->id, 2);
            $this->fail('Excess stock was assigned.');
        } catch (ValidationException) {
            $this->assertSame(1, $product->refresh()->available);
        }
        BuyerWorkflow::transition($assignment, 'Cancelled');
        $this->assertSame(4, $product->refresh()->available);
        $this->expectException(ValidationException::class);
        BuyerWorkflow::transition($assignment, 'Cancelled');
    }

    public function test_finance_permissions_encryption_and_redaction(): void
    {
        $user = $this->admin();
        $this->get('/buyer/payment-methods')->assertNotFound();
        $this->assertFalse($user->can('viewAny', PaymentMethod::class));
        $this->admin(true);
        $member = BuyerWorkflow::convert($this->lead(), 1, today());
        Livewire::test(ManageMembers::class)->callTableAction('edit', $member, [
            'references' => [['provider' => 'PayPal', 'holder' => 'Alex Smith', 'reference' => 'ref-test-123', 'is_active' => true]],
        ])->assertHasNoFormErrors();
        $method = PaymentMethod::sole();
        $this->assertSame('ref-test-123', $method->reference);
        $this->assertNotSame('ref-test-123', $method->getRawOriginal('reference'));
        $this->assertStringNotContainsString('ref-test-123', Activity::all()->toJson());
        $this->get('/buyer/members')->assertOk()->assertDontSee('ref-test-123')->assertDontSee('Payment Methods');
        $data = Livewire::test(ManageMembers::class)->mountTableAction('edit', $member)->assertMountedActionModalSee('Private references')->get('mountedActions.0.data');
        $this->assertSame('ref-test-123', collect($data['references'])->sole()['reference']);
        Livewire::test(ManageMembers::class)->callTableAction('edit', $member, [
            'references' => [['id' => $method->id, 'provider' => 'PayPal', 'reference' => 'updated-ref', 'is_active' => false]],
        ])->assertHasNoFormErrors();
        $this->assertSame('updated-ref', PaymentMethod::sole()->reference);
        $this->actingAs($user);
        $data = Livewire::test(ManageMembers::class)->mountTableAction('edit', $member)->assertMountedActionModalDontSee('Private references')->get('mountedActions.0.data');
        $this->assertArrayNotHasKey('references', $data);
        $response = MemberExport::download(Member::withDeliveryTotals());
        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();
        $this->assertStringContainsString('Alex Smith', $csv);
        $this->assertStringNotContainsString('ref-test-123', $csv);
    }

    public function test_product_can_have_a_private_word_guide_without_amazon_fields(): void
    {
        $this->admin();
        Storage::fake('local');
        Mail::fake();
        $guide = UploadedFile::fake()->create('User guide.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        Livewire::test(ManageProducts::class)->callAction('create', [
            'name' => 'Home set', 'brand' => 'Test', 'category' => 'Home', 'sku' => 'TEST1',
            'retail_cents' => '25', 'cost_cents' => '10', 'available' => 3, 'guide_path' => $guide,
        ])->assertHasNoFormErrors();
        $product = Product::sole();
        $this->assertNull($product->asin);
        $this->assertNull($product->amazon_url);
        $this->assertSame('User guide.docx', $product->guide_name);
        $this->assertStringStartsWith('buyer-guides/', $product->guide_path);
        Storage::disk('local')->assertExists($product->guide_path);
        $this->get('/buyer/products')->assertOk()->assertSee('User guide.docx');
        Livewire::test(ManageProducts::class)->callTableAction('edit', $product, ['asin' => 'b011111111'])->assertHasNoFormErrors();
        $this->assertSame('B011111111', $product->refresh()->asin);
        $this->assertSame('User guide.docx', $product->guide_name);
        BuyerWorkflow::assign(BuyerWorkflow::convert($this->lead(), 1, today())->id, $product->id, 1);
        Mail::assertNothingOutgoing();
    }

    public function test_product_accepts_private_pdf_and_public_image_together(): void
    {
        $this->admin();
        Storage::fake('local');
        Storage::fake('public');
        $product = $this->product();
        $pdf = UploadedFile::fake()->createWithContent('Instructions.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");
        $image = UploadedFile::fake()->createWithContent('product.png', file_get_contents(public_path('assets/images/favicon.png')));
        Livewire::test(ManageProducts::class)->callTableAction('edit', $product, [
            'guide_path' => $pdf, 'image' => $image,
        ])->assertHasNoFormErrors();
        $product->refresh();
        $this->assertSame('Instructions.pdf', $product->guide_name);
        Storage::disk('local')->assertExists($product->guide_path);
        Storage::disk('public')->assertMissing($product->guide_path)->assertExists($product->image);
        $url = route('filament.buyer.product-guide', $product);
        $this->get('/buyer/products')->assertOk()->assertSee($url);
        Livewire::test(ManageProducts::class)->mountTableAction('edit', $product)->assertMountedActionModalSee('View PDF');
        $response = $this->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('inline;', $response->headers->get('content-disposition'));
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    public function test_guide_preview_requires_login_and_a_saved_pdf(): void
    {
        Storage::fake('local');
        $product = $this->product();
        $url = route('filament.buyer.product-guide', $product);
        $this->get($url)->assertRedirect('/buyer/login');
        $this->admin();
        $this->get($url)->assertNotFound();
        $product->update(['guide_path' => 'buyer-guides/test.pdf']);
        Storage::disk('local')->put($product->guide_path, 'Not a PDF');
        $this->get($url)->assertNotFound();
    }

    public function test_product_validates_optional_listing_and_guide_when_supplied(): void
    {
        $this->admin();
        Storage::fake('local');
        $product = $this->product();
        Livewire::test(ManageProducts::class)->callTableAction('edit', $product, [
            'asin' => 'short', 'amazon_url' => 'https://example.org/not-amazon',
            'guide_path' => UploadedFile::fake()->create('wrong.txt', 50, 'text/plain'),
        ])->assertHasFormErrors(['asin', 'amazon_url', 'guide_path']);
        Livewire::test(ManageProducts::class)->callTableAction('edit', $product, [
            'guide_path' => UploadedFile::fake()->create('large.doc', 5121, 'application/msword'),
        ])->assertHasFormErrors(['guide_path']);
        Livewire::test(ManageProducts::class)->callTableAction('edit', $product, [
            'asin' => '', 'amazon_url' => '', 'guide_path' => UploadedFile::fake()->create('Setup.doc', 100, 'application/msword'),
        ])->assertHasNoFormErrors();
        $this->assertNull($product->refresh()->asin);
        $this->assertNull($product->amazon_url);
        $this->assertSame('Setup.doc', $product->guide_name);
    }

    public function test_product_entry_converts_dollars_to_cents_and_stock_is_adjustable(): void
    {
        $this->admin();
        Livewire::test(ManageProducts::class)->callAction('create', [
            'name' => 'Test pack', 'brand' => 'Test', 'category' => 'Home', 'sku' => 'PK1', 'asin' => 'B011111111',
            'amazon_url' => 'https://www.amazon.com/dp/B011111111', 'retail_cents' => '15.75', 'cost_cents' => '7.20', 'available' => 5, 'status' => 'Active',
        ])->assertHasNoFormErrors();
        $product = Product::sole();
        $this->assertEquals(1575, $product->retail_cents);
        $this->assertEquals(720, $product->cost_cents);
        $this->assertSame(5, $product->available);
        Livewire::test(ManageProducts::class)->callTableAction('edit', $product, ['brand' => 'Test 2'])->assertHasNoFormErrors();
        $this->assertEquals(1575, $product->refresh()->retail_cents);
        Livewire::test(ManageProducts::class)->callTableAction('stock', $product, ['delta' => -2])->assertHasNoFormErrors();
        $this->assertSame(3, $product->refresh()->available);
    }

    public function test_admin_can_register_a_member_and_change_tier_from_profile_or_badge(): void
    {
        $this->admin();
        Storage::fake('local');
        $photo = UploadedFile::fake()->createWithContent('member.png', file_get_contents(public_path('assets/images/favicon.png')));
        Livewire::test(ManageMembers::class)->assertSee('Add member')->callAction('create', [
            'name' => 'Alex Smith', 'email' => 'alex@example.org', 'phone' => '1234567890', 'location' => 'Boston',
            'profile_photo' => $photo, 'profile_url' => 'https://example.org/alex', 'tier_id' => 2,
        ])->assertHasNoFormErrors();

        $member = Member::sole();
        $this->assertSame('Advanced', $member->tier->name);
        $this->assertStringStartsWith('SW-', $member->member_code);
        $this->assertSame('Manual registration', $member->lead->source);
        Storage::disk('local')->assertExists($member->profile_photo);
        $this->get('/buyer/members')->assertOk()->assertDontSeeText('Member ID')
            ->assertDontSee('SW-…'.substr($member->member_code, -8))
            ->assertSeeInOrder(['bm-person', 'bm-avatar', 'buyer-profiles/', 'bm-details', 'bm-name', $member->name, 'bm-email', $member->email]);
        Livewire::test(ManageMembers::class)->searchTable($member->member_code)->assertCanSeeTableRecords([$member]);
        Livewire::test(ManageLeads::class)->assertCanNotSeeTableRecords([$member->lead]);
        Livewire::test(ManageMembers::class)->callTableColumnAction('tier.name', $member)->assertMountedActionModalSee('Change tier · Alex Smith');
        Livewire::test(ManageMembers::class)->callTableAction('edit', $member, ['tier_id' => 3, 'status' => 'Paused'])->assertHasNoFormErrors();
        $this->assertSame('Elite', $member->refresh()->tier->name);
        $this->assertSame('Paused', $member->status);
        $this->assertStringContainsString('Advanced → Elite', $member->history()->where('event', 'Tier changed')->sole()->summary());
        $this->view('buyer.profile', ['member' => Member::withDeliveryTotals()->sole()])
            ->assertSee('https://example.org/alex')->assertSee('buyer-profiles/');
        $this->post('/member', ['member_id' => $member->member_code])->assertOk()
            ->assertDontSee('buyer-profiles/')->assertDontSee('https://example.org/alex');
    }

    public function test_admin_can_create_a_lead_and_edit_a_member(): void
    {
        $this->admin();
        Livewire::test(ManageLeads::class)->callAction('create', [
            ...collect($this->applicant())->except('consent')->all(), 'source' => 'Referral', 'status' => 'Approved', 'notes' => 'Call first',
        ])->assertHasNoFormErrors();
        $member = BuyerWorkflow::convert(Lead::sole(), 2, today());
        Livewire::test(ManageMembers::class)->callTableAction('edit', $member, ['notes' => 'Phoned', 'status' => 'Paused', 'preferred_contact' => 'Email', 'product_interests' => 'Garden tools', 'delivery_instructions' => 'Front desk'])->assertHasNoFormErrors();
        $this->assertSame('Phoned', $member->refresh()->notes);
        $this->assertSame('Paused', $member->status);
        $this->view('buyer.profile', ['member' => Member::withDeliveryTotals()->sole()])->assertSee('Garden tools')->assertSee('Front desk');
        $this->expectException(ValidationException::class);
        BuyerWorkflow::assign($member->id, $this->product()->id, 1);
    }

    public function test_admin_login_redirects_to_the_buyer_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        Filament::setCurrentPanel('buyer');
        Livewire::test(Login::class)
            ->set('data.email', $user->email)
            ->set('data.password', 'password')
            ->call('authenticate')->assertHasNoErrors()->assertRedirect('/buyer');
        $this->get('/buyer')->assertOk();
    }

    public function test_profile_history_and_filtered_export_exclude_private_fields(): void
    {
        $this->admin();
        $lead = $this->lead();
        $member = BuyerWorkflow::convert($lead, 1, today());
        $member->update(['name' => '=Formula', 'notes' => 'Private record']);
        $entry = $member->history()->where('event', 'Updated')->firstOrFail();
        $this->assertSame('Alex Smith', $entry->profile_changes['name']['from']);
        $this->assertStringNotContainsString('Private record', $entry->getRawOriginal('profile_changes'));
        $this->assertStringNotContainsString('Private record', $entry->toJson());
        $other = Lead::create([...$lead->only(Lead::CONTACT), 'email' => 'second@example.org', 'source' => 'Store', 'applied_at' => now(), 'status' => 'Approved']);
        BuyerWorkflow::convert($other, 2, today());
        $table = Livewire::test(ManageMembers::class)->filterTable('tier', 1)->assertCountTableRecords(1);
        $response = MemberExport::download($table->instance()->getTableQueryForExport());
        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();
        $this->assertStringContainsString("'=Formula", $csv);
        $this->assertStringNotContainsString('second@example.org', $csv);
        $this->assertStringNotContainsString('Private record', $csv);
    }
}
