<?php

namespace Tests\Feature;

use App\Filament\Widgets\RecentEnquiries;
use App\Filament\Widgets\WebsiteOverview;
use App\Models\ContactSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_links_to_the_buyer_panel_and_website_editors(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin')->assertOk()->assertSee('Open portal')->assertSee('href="'.url('/buyer').'"', false);
        $this->get('/admin/faqs')->assertOk()->assertSee('Buyer Portal')->assertSee('href="'.url('/buyer').'"', false);
        $cards = Livewire::test(WebsiteOverview::class)->assertSee('Live website content');
        foreach (['journal-posts', 'client-stories', 'partner-logos', 'faqs'] as $slug) {
            $cards->assertSee(url('/admin/'.$slug));
        }
        $this->get('/buyer')->assertOk()->assertDontSee('Open portal');
    }

    public function test_both_dashboards_offer_copy_and_open_for_public_links(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (['/admin', '/buyer'] as $panel) {
            $page = $this->get($panel)->assertOk()->assertSee('Quick links')->assertSee('navigator.clipboard.writeText');
            foreach (['member.index' => 'Member check', 'buyer.apply' => 'Buyer application', 'home' => 'Website', 'contact' => 'Contact'] as $route => $label) {
                $page->assertSee('value="'.route($route).'"', false)
                    ->assertSee('href="'.route($route).'"', false)
                    ->assertSee("Copy {$label} link")->assertSee("Open {$label}");
            }
        }
    }

    public function test_recent_enquiries_limits_rows_but_counts_all_unread_messages(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(RecentEnquiries::class)->assertSee('No enquiries yet');
        foreach (range(1, 7) as $i) {
            $entry = ContactSubmission::create([
                'name' => 'Visitor '.$i, 'email' => 'test@example.com', 'interest' => 'Book a call', 'consented_at' => now(),
            ]);
        }
        $entry->is_read = true;
        $entry->save();
        Livewire::test(RecentEnquiries::class)->assertSee('6 unread in Contact Inbox')
            ->assertSee(url('/admin/contact-submissions'))->assertSee('Unread')
            ->assertSeeInOrder(['Visitor 7', 'Visitor 6', 'Visitor 5', 'Visitor 4', 'Visitor 3'])
            ->assertDontSee('Visitor 2')->assertDontSee('Visitor 1');
    }
}
