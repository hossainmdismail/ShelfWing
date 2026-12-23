<?php

namespace Tests\Feature;

use App\Filament\Pages\SeoSettings;
use App\Models\ClientStory;
use App\Models\Faq;
use App\Models\JournalPost;
use App\Models\PartnerLogo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_is_linked_and_uses_the_template(): void
    {
        $this->get('/about.html')->assertMovedPermanently()->assertRedirect('/about');
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertSame(2, substr_count($home, 'href="'.route('about').'"'));
        $html = $this->get('/about?utm_source=example')->assertOk()
            ->assertSee('data-wf-page="6af2854734e29c9d0ca1339e"', false)
            ->assertSee('<title>About ShelfWing | Amazon SEO</title>', false)
            ->assertSee('rel="canonical" href="'.route('about').'"', false)
            ->assertSeeInOrder(['About us', 'Our focus', 'Core services', 'Our SEO Process', 'Our people'])
            ->assertSee('webflow.pages.js')->assertDontSee('webflow.home.js')
            ->assertDontSee('SEC Registered')->getContent();
        $this->assertSame(1, substr_count($html, '<h1 '));
        preg_match_all('~/assets/[\w./-]+~', $html, $assets);
        $this->assertContains('/assets/images/about-office.webp', $assets[0]);
        foreach (array_unique($assets[0]) as $file) {
            $this->assertFileExists(public_path(ltrim($file, '/')));
        }
        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $schema);
        $this->assertContains('AboutPage', array_column(json_decode($schema[1], true, flags: JSON_THROW_ON_ERROR)['@graph'], '@type'));
    }

    public function test_home_and_about_share_amazon_services_and_examples(): void
    {
        foreach (['/', '/about'] as $url) {
            $page = $this->get($url)->assertOk()
                ->assertSeeInOrder(['Amazon Keyword Research', 'Listing Optimization', 'Organic Ranking Strategy', 'Competitor Analysis'])
                ->assertSeeInOrder(['Audit the Listing', 'Research Keywords', 'Optimize the Copy', 'Track Rankings'])
                ->assertSee('Blue Water Bottle, 32 oz')
                ->assertSee('32 oz <mark>Insulated Stainless Steel</mark> Water Bottle with <mark>Carry Handle</mark>, Blue', false)
                ->assertSee('Sample results over 90')
                ->assertSeeInOrder(['+42%', 'Organic traffic', '18', 'Keywords in the top', '+3.2 pts', 'Conversion rate', '+26%', 'Organic sales']);
            $this->assertSame(1, substr_count($page->getContent(), 'id="seo-search"'));
        }
    }

    public function test_about_follows_homepage_publication_and_order(): void
    {
        Storage::fake('public');
        $this->seed();
        $faq = Faq::first();
        $story = ClientStory::first();
        $logo = PartnerLogo::first();
        $post = JournalPost::first();
        foreach (['/', '/about'] as $url) {
            $page = $this->get($url)->assertOk()->assertSee($faq->question)
                ->assertSee('webflow.home.js')->assertSee($story->name)->assertSee($logo->name)->assertSee($post->title);
            $this->assertSame(2, substr_count($page->getContent(), 'class="blog-card w-inline-block"'));
        }
        foreach ([$faq, $story, $logo, $post] as $record) {
            $record->update(['is_active' => false]);
        }
        Faq::findOrFail(5)->update(['sort_order' => 0]);
        foreach (['/', '/about'] as $url) {
            $this->get($url)->assertOk()->assertDontSee($faq->question)
                ->assertDontSee($story->name)->assertDontSee($logo->name)->assertDontSee($post->title)
                ->assertSeeInOrder([Faq::findOrFail(5)->question, Faq::findOrFail(2)->question]);
        }
    }

    public function test_about_metadata_can_be_edited_independently(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(SeoSettings::class)->fillForm([
            'about_title' => 'About our team',
            'about_description' => 'Meet the listing specialists.',
            'about_robots' => 'noindex,follow',
        ])->call('save')->assertHasNoFormErrors();
        $this->get('/about')->assertOk()->assertSee('<title>About our team</title>', false)
            ->assertSee('Meet the listing specialists.')->assertSee('noindex,follow');
        $this->get('/')->assertDontSee('About our team')->assertDontSee('noindex,follow');
    }
}
