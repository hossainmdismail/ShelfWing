<?php

namespace Tests\Feature;

use App\Filament\Pages\SeoSettings;
use App\Filament\Resources\ContactSubmissions\Pages\ManageContactSubmissions;
use App\Models\ContactSubmission;
use App\Models\GlobalSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_uses_site_details_and_homepage_services(): void
    {
        $settings = GlobalSetting::current();
        $settings->update(['general' => [...$settings->general, 'email' => 'hello@example.org', 'phone' => '+8801700000000', 'address' => "Dhaka\nBangladesh", 'map_url' => 'https://example.org/map']]);
        $this->get('/contact.html')->assertMovedPermanently()->assertRedirect('/contact');
        $this->get('/')->assertSee(route('contact', ['interest' => 'call']).'#contact-form')
            ->assertSee(route('contact', ['interest' => 'audit']).'#contact-form');
        $this->get('/contact?interest=audit')->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('contact').'">', false)
            ->assertSee('ContactPage')->assertSee('mailto:hello@example.org')
            ->assertSee('tel:+8801700000000')->assertSee('https://example.org/map')
            ->assertSee('Dhaka')->assertSee('value="audit" selected', false)
            ->assertSee('Amazon Keyword Research')->assertSee('Competitor Analysis')
            ->assertSee('name="_token"', false);
        $this->get('/contact?interest=call')->assertSee('value="call" selected', false);
    }

    public function test_contact_seo_overrides_are_independent(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(SeoSettings::class)->fillForm(['contact_title' => 'Reach our team', 'contact_description' => 'Contact the SEO specialists.', 'contact_robots' => 'noindex,follow'])
            ->call('save')->assertHasNoFormErrors();
        $this->get('/contact')->assertSee('<title>Reach our team</title>', false)->assertSee('Contact the SEO specialists.')->assertSee('noindex,follow');
        $this->get('/')->assertDontSee('Reach our team');
    }

    public function test_submission_is_saved_and_visible_only_to_admins(): void
    {
        $this->post('/contact', [
            'name' => 'Jane Doe', 'email' => 'jane@example.org', 'phone' => '+1 (415) 555-0123',
            'interest' => 'audit', 'listing' => 'B012345678', 'message' => 'Check the title please.', 'consent' => '1', 'is_read' => true,
        ])->assertRedirect(route('contact').'#contact-form')->assertSessionHas('contact_sent');
        $this->get('/contact')->assertSee('has received your enquiry')->assertDontSee('jane@example.org');
        $submission = ContactSubmission::sole();
        $this->assertFalse($submission->is_read);
        $this->assertNotNull($submission->consented_at);
        $this->assertSame('Free Amazon listing audit', $submission->interest);
        $this->get('/admin/contact-submissions')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/contact-submissions')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin/contact-submissions')->assertOk();
        Livewire::test(ManageContactSubmissions::class)->assertCanSeeTableRecords([$submission])
            ->mountTableAction('view', $submission)->assertTableActionDataSet(['listing' => 'B012345678', 'message' => 'Check the title please.']);
        Livewire::test(ManageContactSubmissions::class)->callTableAction('toggleRead', $submission);
        $this->assertTrue($submission->refresh()->is_read);
    }

    public function test_failed_validation_preserves_the_message_and_does_not_save(): void
    {
        $this->followingRedirects()->post('/contact', ['email' => 'invalid', 'interest' => 'unknown', 'listing' => 'bad', 'message' => 'Keep this text'])
            ->assertOk()->assertSee('The name field is required.')->assertSee('Enter a 10-character ASIN')->assertSee('Keep this text')->assertSee('Please confirm');
        $this->assertDatabaseCount('contact_submissions', 0);
    }

    public function test_repeat_submissions_are_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', [])->assertSessionHasErrors('email');
        }
        $this->post('/contact', [])->assertStatus(429);
    }
}
