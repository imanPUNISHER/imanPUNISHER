<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_and_iranian_addresses_use_persian(): void
    {
        Http::preventStrayRequests();

        $this->get('/')
            ->assertOk()
            ->assertSee('lang="fa"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('نمونه‌کارها', false);

        Http::fake([
            'ipwho.is/*' => Http::response(['success' => true, 'country_code' => 'IR'], 200),
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '5.160.10.10'])
            ->get('/')
            ->assertOk()
            ->assertSee('lang="fa"', false);
    }

    public function test_non_iranian_ip_uses_english(): void
    {
        Http::fake([
            'ipwho.is/*' => Http::response(['success' => true, 'country_code' => 'DE'], 200),
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->get('/')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false)
            ->assertSee('Sign up', false);

        $this->withHeader('CF-IPCountry', 'US')
            ->get('/')
            ->assertOk()
            ->assertSee('lang="en"', false);
    }

    public function test_failed_lookup_stays_persian(): void
    {
        Http::fake([
            'ipwho.is/*' => Http::response([], 503),
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '1.2.3.4'])
            ->get('/')
            ->assertOk()
            ->assertSee('lang="fa"', false);
    }

    public function test_language_switch_overrides_the_ip(): void
    {
        $this->withHeader('CF-IPCountry', 'US')
            ->get('/locale/fa')
            ->assertRedirect(route('home'))
            ->assertCookie('locale', 'fa')
            ->assertCookie('locale_manual', '1');

        $this->withHeader('CF-IPCountry', 'US')
            ->withCookie('locale', 'fa')
            ->withCookie('locale_manual', '1')
            ->get('/')
            ->assertOk()
            ->assertSee('lang="fa"', false)
            ->assertSee('dir="rtl"', false);
    }

    public function test_panels_include_a_mobile_menu_and_language_switch(): void
    {
        $user = User::factory()->create(['role' => Role::User]);
        $admin = User::factory()->create(['role' => Role::Admin]);

        $this->actingAs($user)
            ->get(route('account.home'))
            ->assertOk()
            ->assertSee('data-panel-toggle', false)
            ->assertSee('lang-switch', false)
            ->assertSee(__('ui.panel.my_tickets'), false);

        $this->actingAs($admin)
            ->get(route('admin.home'))
            ->assertOk()
            ->assertSee('data-panel-toggle', false)
            ->assertSee(__('ui.panel.users'), false);
    }
}
