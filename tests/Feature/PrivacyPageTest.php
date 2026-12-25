<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_privacy_pages_have_distinct_notices_and_working_navigation(): void
    {
        $this->get('/changelog.html')->assertStatus(301)->assertRedirect('/privacy-policy');
        $this->get('/privacy-policy')->assertOk()->assertSee('Information you give us')
            ->assertSee('Global Privacy Control')->assertSee(route('community.privacy'))
            ->assertSee('id="requests-and-appeals"', false)->assertDontSee('Changelog');
        $this->get('/community/privacy-policy')->assertOk()->assertSee('last eight characters')
            ->assertSee('Payment references')->assertSee('Privacy appeal')->assertSee(route('privacy'))
            ->assertSee('mailto:')->assertDontSee('Changelog');
    }

    public function test_notices_are_available_at_collection(): void
    {
        foreach (['/community', '/buyer/apply', '/member'] as $path) {
            $this->get($path)->assertOk()->assertSee(route('community.privacy'));
        }
        $this->get('/contact')->assertOk()->assertSeeInOrder([route('privacy'), 'name="consent"'], false);
    }
}
