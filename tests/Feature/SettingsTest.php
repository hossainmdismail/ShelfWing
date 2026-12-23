<?php

namespace Tests\Feature;

use App\Filament\Pages\GlobalSettings;
use App\Filament\Pages\SeoSettings;
use App\Models\GlobalSetting;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_filament_command_creates_an_administrator_who_can_sign_in(): void
    {
        $this->artisan('make:filament-user', [
            '--name' => 'Test Administrator',
            '--email' => 'owner@example.org',
            '--password' => 'example-test-password',
            '--panel' => 'admin',
        ])->assertSuccessful();

        Livewire::test(Login::class)
            ->set('data.email', 'owner@example.org')
            ->set('data.password', 'example-test-password')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs(User::where('email', 'owner@example.org')->sole());
        $this->get('/admin/global-settings')->assertOk();
    }

    public function test_regular_users_cannot_sign_in_to_filament(): void
    {
        $user = User::factory()->create();

        Livewire::test(Login::class)
            ->set('data.email', $user->email)
            ->set('data.password', 'password')
            ->call('authenticate')
            ->assertHasErrors(['data.email']);

        $this->assertGuest();
    }

    public function test_only_administrators_can_access_settings(): void
    {
        $this->get('/admin/login')->assertOk();
        $this->get('/admin/global-settings')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create());
        $this->get('/admin/global-settings')->assertForbidden();
        $this->get('/admin/seo-settings')->assertForbidden();
    }

    public function test_brand_and_contact_changes_survive_reseeding(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin')->assertOk();
        $this->get('/admin/global-settings')->assertOk();
        Livewire::test(GlobalSettings::class)->set('data.site_name', 'Wings & Co')
            ->set('data.email', 'info@example.org')->set('data.phone', '+8801700000000')
            ->call('save')->assertHasNoErrors();
        $this->seed();
        $this->assertDatabaseCount('global_settings', 1);
        $this->assertSame('Wings & Co', GlobalSetting::first()->general['site_name']);
        $response = $this->get('/')->assertOk()->assertSee('Wings & Co')->assertSee('mailto:info@example.org');
        $this->assertSame(2, substr_count($response->getContent(), 'tel:+8801700000000'));
    }

    public function test_homepage_inherits_defaults_and_escapes_overrides(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/seo-settings')->assertOk();
        Livewire::test(SeoSettings::class)->set('data.title', 'Default')
            ->set('data.canonical_base', 'https://example.org')
            ->set('data.robots', 'noindex,follow')
            ->set('data.home_title', 'Amazon </script>')->call('save')->assertHasNoErrors();
        $html = $this->get('/?utm_source=example')->assertOk()
            ->assertSee('<title>Amazon &lt;/script&gt;</title>', false)
            ->assertSee('href="https://example.org/"', false)
            ->assertSee('noindex,follow')->getContent();
        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $matches);
        $this->assertSame('Amazon </script>', json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR)['@graph'][2]['name']);
        Livewire::test(SeoSettings::class)->set('data.home_title', '')->call('save')->assertHasNoErrors();
        $this->get('/')->assertSee('<title>Default</title>', false);
    }

    public function test_invalid_settings_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(GlobalSettings::class)->set('data.site_name', '')->set('data.email', 'bad')
            ->call('save')->assertHasErrors(['data.site_name', 'data.email']);
        Livewire::test(SeoSettings::class)->set('data.canonical_base', 'javascript:alert(1)')
            ->call('save')->assertHasErrors(['data.canonical_base']);
    }
}
