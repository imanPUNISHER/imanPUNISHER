<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Portfolio;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_count_includes_only_active_clients(): void
    {
        User::factory()->count(2)->create(['role' => Role::Client]);
        User::factory()->create(['role' => Role::Client, 'banned_at' => now()]);
        User::factory()->create(['role' => Role::User]);

        $this->get('/')->assertOk()->assertSee('data-client-count="2"', false);
    }

    public function test_roles_are_enforced(): void
    {
        $user = User::factory()->create(['role' => Role::User]);
        $support = User::factory()->create(['role' => Role::Support]);
        $admin = User::factory()->create(['role' => Role::Admin]);

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($support)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($support)->get(route('admin.tickets.index'))->assertOk();
        $this->actingAs($support)->get('/admin')->assertRedirect(route('admin.tickets.index'));
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }

    public function test_banned_user_is_signed_out(): void
    {
        $user = User::factory()->create([
            'email' => 'banned@example.com',
            'password' => 'Secret#123',
            'role' => Role::User,
            'banned_at' => now(),
        ]);

        $this->actingAs($user)->get('/account')->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'banned@example.com',
            'password' => 'Secret#123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_last_admin_cannot_be_removed(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_ticket_hides_internal_notes_from_the_owner(): void
    {
        $user = User::factory()->create(['role' => Role::User]);
        $support = User::factory()->create(['role' => Role::Support]);

        $this->actingAs($user)->post(route('tickets.store'), [
            'subject' => 'سفارش سایت',
            'category' => 'project',
            'priority' => 'high',
            'body' => 'یک سایت معرفی لازم دارم.',
        ])->assertRedirect();

        $ticket = Ticket::query()->firstOrFail();

        $this->actingAs($support)->post(route('admin.tickets.reply', $ticket), [
            'body' => 'یادداشت محرمانه کارکنان',
            'is_internal' => '1',
        ])->assertRedirect();

        $this->actingAs($user)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertDontSee('یادداشت محرمانه کارکنان');

        $this->actingAs($support)->post(route('admin.tickets.reply', $ticket), [
            'body' => 'پاسخ قابل مشاهده',
        ])->assertRedirect();

        $this->actingAs($user)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('پاسخ قابل مشاهده');
    }

    public function test_sitemap_lists_published_work(): void
    {
        Portfolio::query()->create([
            'title' => 'نمونه',
            'slug' => 'sample-work',
            'description' => 'توضیح',
            'client_name' => 'کارفرما',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('sample-work', false);

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
    }
}
