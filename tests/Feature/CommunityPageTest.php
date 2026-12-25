<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_community_landing_page_links_to_application_and_member_history(): void
    {
        $this->get('/community')->assertOk()
            ->assertSee('ShelfWing Community | Try new products')
            ->assertSee(route('buyer.apply'))->assertSee(route('member.index'))
            ->assertSee('community-poster.webp')->assertSee('community-player.js')
            ->assertSeeInOrder(['Tell us about yourself', 'Get your member ID', 'Find a match', 'Starter', 'Advanced', 'Elite'])
            ->assertSee('Share your experience')->assertDontSee('Amazon review')->assertDontSee('Amazon customer review')
            ->assertDontSee('admin@gmail.com');
        $this->get('/')->assertOk()->assertSee(route('community'));
        $this->get('/buyer/apply')->assertOk()->assertSee('community-film.css');
    }
}
