<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminOwnerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_pages_are_available(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Akun Anda');
        $this->get('/register')->assertOk()->assertSee('Buat Akun Baru');
    }

    public function test_customer_can_register_and_role_is_forced_to_pelanggan(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan@example.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan@example.test',
            'phone' => '081234567890',
            'role' => 'pelanggan',
        ]);
    }

    public function test_registration_rejects_invalid_phone(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan@example.test',
            'phone' => 'abc123',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard.admin'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_owner_login_redirects_to_owner_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'owner@example.test',
            'role' => 'owner',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard.owner'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_login_redirects_to_customer_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'pelanggan@example.test',
            'role' => 'pelanggan',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard.pelanggan'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_each_role_cannot_access_other_role_dashboards(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = User::factory()->create(['role' => 'pelanggan']);

        $this->actingAs($admin);
        $this->get('/dashboard/pelanggan')->assertForbidden();
        $this->get('/dashboard/owner')->assertForbidden();

        $this->actingAs($owner);
        $this->get('/dashboard/admin')->assertForbidden();
        $this->get('/dashboard/pelanggan')->assertForbidden();

        $this->actingAs($customer);
        $this->get('/dashboard/admin')->assertForbidden();
        $this->get('/dashboard/owner')->assertForbidden();
    }

    public function test_guest_cannot_access_dashboards(): void
    {
        $this->get('/dashboard/admin')->assertRedirect(route('login'));
        $this->get('/dashboard/pelanggan')->assertRedirect(route('login'));
        $this->get('/dashboard/owner')->assertRedirect(route('login'));
    }

    public function test_logout_invalidates_session_and_redirects_to_login(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_and_owner_seeder_is_idempotent(): void
    {
        putenv('SYFA_ADMIN_EMAIL=admin@seeder.test');
        putenv('SYFA_ADMIN_PASSWORD=SeederAdminPassword123!');
        putenv('SYFA_OWNER_EMAIL=owner@seeder.test');
        putenv('SYFA_OWNER_PASSWORD=SeederOwnerPassword123!');

        $seeder = app(AdminOwnerSeeder::class);
        $seeder->run();
        $seeder->run();

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@seeder.test',
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'owner@seeder.test',
            'role' => 'owner',
        ]);
    }
}
