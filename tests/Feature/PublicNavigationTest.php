<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_has_labelled_navigation_with_articles_and_an_accessible_mobile_menu(): void
    {
        $response = $this->get(route('home'));

        $response->assertSee('aria-label="القائمة الرئيسية"', false);
        $response->assertSee('href="'.route('articles.index').'"', false);
        $response->assertSee('id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu"', false);
        $response->assertSee('<nav id="mobile-menu" aria-label="القائمة" hidden', false);
        $response->assertSee('data-section-link="services"', false);
        $response->assertSee('href="#main"', false);
        $response->assertSee('<main id="main"', false);
    }

    public function test_articles_link_is_marked_as_the_current_page(): void
    {
        $html = $this->get(route('articles.index'))->getContent();

        $this->assertMatchesRegularExpression('#href="'.preg_quote(route('articles.index'), '#').'"\s+aria-current="page"#', $html);
    }
}
