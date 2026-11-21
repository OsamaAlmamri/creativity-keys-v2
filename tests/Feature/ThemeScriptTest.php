<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeScriptTest extends TestCase
{
    use RefreshDatabase;

    public function test_theme_script_reads_the_saved_mode_only_when_visitors_may_toggle(): void
    {
        Setting::set('theme_visitor_toggle', '1');
        $this->get(route('home'))
            ->assertSee("var stored = true ? window.siteThemeStorage.get('keyshop_theme_mode') : null;", false)
            ->assertDontSee('&#039;keyshop_theme_mode', false);

        Setting::set('theme_visitor_toggle', '0');
        $this->get(route('home'))
            ->assertSee("var stored = false ? window.siteThemeStorage.get('keyshop_theme_mode') : null;", false);
    }
}
