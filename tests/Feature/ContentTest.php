<?php

namespace Tests\Feature;

use App\Filament\Resources\ClientStories\Pages\CreateClientStory;
use App\Filament\Resources\ClientStories\Pages\EditClientStory;
use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Filament\Resources\JournalPosts\Pages\CreateJournalPost;
use App\Filament\Resources\JournalPosts\Pages\EditJournalPost;
use App\Filament\Resources\JournalPosts\Pages\ListJournalPosts;
use App\Filament\Resources\PartnerLogos\Pages\CreatePartnerLogo;
use App\Models\ClientStory;
use App\Models\Faq;
use App\Models\JournalPost;
use App\Models\PartnerLogo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_template_import_and_public_pages(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('partner_logos', 14);
        $this->assertDatabaseCount('client_stories', 5);
        $this->assertDatabaseCount('journal_posts', 7);
        $this->assertDatabaseCount('faqs', 5);
        $home = $this->get('/')->assertOk()->assertSee('Helena Duarte')->assertSee('What is Amazon SEO?')
            ->assertSee('FAQPage')->assertSee('brand-orbit')->assertSee('Vaultline')->assertSee('4.9');
        $this->assertSame(5, substr_count($home->getContent(), 'class="stories-slide w-slide"'));
        $this->assertSame(2, substr_count($home->getContent(), 'class="blog-card w-inline-block"'));
        $this->get('/journal')->assertOk()->assertSee('Five Retirement Moves')->assertSee('Planning');
        $this->get('/journal-five-retirement-moves-before-50.html')->assertRedirect('/journal/five-retirement-moves-before-50');
        foreach (JournalPost::all() as $post) {
            $this->get('/journal/'.$post->slug)->assertOk()->assertSee($post->title)->assertSee('BlogPosting')->assertSee($post->author);
        }
    }

    public function test_only_admins_can_access_content_editors(): void
    {
        $this->seed();
        $member = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        foreach (['faqs', 'partner-logos', 'journal-posts', 'client-stories'] as $resource) {
            $this->actingAs($member)->get('/admin/'.$resource)->assertForbidden();
            $this->actingAs($admin)->get('/admin/'.$resource)->assertOk();
            $this->get('/admin/'.$resource.'/create')->assertOk();
            $this->get('/admin/'.$resource.'/1/edit')->assertOk();
        }
        $this->assertFalse($member->can('delete', Faq::first()));
    }

    public function test_new_article_can_be_published_from_filament(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $cover = UploadedFile::fake()->createWithContent('cover.png', file_get_contents(public_path('assets/images/favicon.png')));
        Livewire::test(CreateJournalPost::class)
            ->fillForm(['title' => 'Amazon keyword research', 'category' => 'SEO', 'author' => 'Editor', 'cover' => $cover, 'body' => '<p>Start with the listing.</p>', 'is_active' => true])
            ->assertFormSet(['slug' => 'amazon-keyword-research'])
            ->call('create')->assertHasNoFormErrors();
        $post = JournalPost::sole();
        $this->get('/journal/'.$post->slug)->assertOk()->assertSee('Start with the listing.');
        $this->get('/')->assertSee('Amazon keyword research');
        Livewire::test(ListJournalPosts::class)->mountTableAction('view', $post)->assertSee('Amazon keyword research');
    }

    public function test_new_story_has_a_working_video_configuration(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $image = UploadedFile::fake()->createWithContent('portrait.png', file_get_contents(public_path('assets/images/favicon.png')));
        Livewire::test(CreateClientStory::class)
            ->fillForm(['name' => 'Example seller', 'portrait' => $image, 'quote' => 'Great results', 'video_url' => 'https://youtu.be/FTCzCcP-W5M', 'duration' => '1:22', 'is_active' => true])
            ->call('create')->assertHasNoFormErrors();
        $this->get('/')->assertSee('Example seller')->assertSee('1:22')->assertSee('youtube-nocookie.com')->assertSee('is-single')->assertDontSee('class="bars"', false);
    }

    public function test_faq_lifecycle(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/')->assertDontSee('id="faq"', false)->assertDontSee('FAQPage');
        Livewire::test(CreateFaq::class)->fillForm(['question' => 'What is ranking?', 'answer' => 'Position in search', 'is_active' => true])
            ->call('create')->assertHasNoFormErrors();
        $faq = Faq::sole();
        $this->get('/')->assertSee('Position in search');
        Livewire::test(EditFaq::class, ['record' => $faq->id])->fillForm(['answer' => 'Updated answer'])->call('save')->assertHasNoFormErrors();
        $this->get('/')->assertSee('Updated answer')->assertDontSee('Position in search');
        Livewire::test(ListFaqs::class)->callTableAction('delete', $faq);
        $this->assertDatabaseCount('faqs', 0);
        $this->get('/')->assertDontSee('Updated answer');
    }

    public function test_post_publication_seo_and_draft_copy(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $post = JournalPost::first();
        Livewire::test(EditJournalPost::class, ['record' => $post->id])->fillForm(['slug' => JournalPost::find(2)->slug])->call('save')->assertHasFormErrors(['slug' => 'unique']);
        Livewire::test(EditJournalPost::class, ['record' => $post->id])->fillForm(['meta_title' => 'Search guide', 'body' => '<p>New content</p><script>alert(45)</script>'])->call('save')->assertHasNoFormErrors();
        $url = '/journal/'.$post->slug;
        $this->get($url)->assertOk()->assertSee('<title>Search guide</title>', false)->assertSee('New content')->assertDontSee('<script>alert(45)', false);
        Livewire::test(ListJournalPosts::class)->callTableAction('replicate', $post);
        $this->assertDatabaseHas('journal_posts', ['slug' => $post->slug.'-copy-1', 'is_active' => false]);
        $this->get($url.'-copy-1')->assertNotFound();
        $post->update(['published_at' => now()->addDay()]);
        $this->get($url)->assertNotFound();
        $this->get('/')->assertDontSee($post->title);
        $post->update(['published_at' => now()->subDay(), 'is_active' => false]);
        $this->get('/journal')->assertDontSee($post->title);
        $this->get($url)->assertNotFound();
    }

    public function test_story_video_validation_and_order(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $story = ClientStory::first();
        $editor = Livewire::test(EditClientStory::class, ['record' => $story->id]);
        $editor->fillForm(['video_url' => 'https://example.org/invalid'])->call('save')->assertHasFormErrors(['video_url']);
        $editor->fillForm(['video_url' => null, 'sort_order' => 20])->call('save')->assertHasNoFormErrors();
        $html = $this->get('/')->assertSeeInOrder(['Thomas Reed', 'Helena Duarte'])->getContent();
        $this->assertSame(4, substr_count($html, 'class="w-json"'));
        ClientStory::query()->update(['is_active' => false]);
        $this->get('/')->assertDontSee('id="stories"', false);
    }

    public function test_partner_upload_and_visibility(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $image = UploadedFile::fake()->createWithContent('logo.png', file_get_contents(public_path('assets/images/favicon.png')));
        Livewire::test(CreatePartnerLogo::class)->fillForm(['name' => 'Example partner', 'style' => 'upload', 'image' => $image, 'placement' => 'partners', 'is_active' => true])
            ->call('create')->assertHasNoFormErrors();
        $logo = PartnerLogo::sole();
        Storage::disk('public')->assertExists($logo->image);
        $this->get('/')->assertSee('Example partner')->assertSee($logo->mediaUrl('image'));
        $logo->update(['is_active' => false]);
        $this->get('/')->assertDontSee('Example partner')->assertDontSee('class="trust-track"', false);
    }
}
