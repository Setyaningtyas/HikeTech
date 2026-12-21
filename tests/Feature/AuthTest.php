<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_authentication_forms_are_available_with_password_toggles(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Lupa kata sandi?')
            ->assertSee('data-password-toggle')
            ->assertSee('eye-icon')
            ->assertSee('eye-off-icon');
        $this->get(route('register'))->assertOk()->assertSee('eye-icon');
        $this->get(route('password.request'))->assertOk();
    }

    public function test_registration_persists_a_customer_and_never_accepts_a_submitted_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pendaki HikeTech',
            'email' => 'Hiker@example.com',
            'password' => 'mountain-pass',
            'password_confirmation' => 'mountain-pass',
            'role' => User::ROLE_ADMIN,
        ]);

        $user = User::where('email', 'hiker@example.com')->firstOrFail();

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertTrue(Hash::check('mountain-pass', $user->password));
    }

    public function test_registration_rejects_malformed_input_and_duplicate_emails(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'name' => '<script>alert(1)</script>',
            'email' => 'not-an-email',
            'password' => 'mountain-pass',
            'password_confirmation' => 'different-pass',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);

        User::factory()->create(['email' => 'hiker@example.com']);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Pendaki Kedua',
            'email' => 'Hiker@example.com',
            'password' => 'mountain-pass',
            'password_confirmation' => 'mountain-pass',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');
    }

    public function test_valid_customer_can_log_in_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'hiker@example.com',
            'password' => Hash::make('mountain-pass'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->post(route('login.store'), [
            'email' => 'Hiker@example.com',
            'password' => 'mountain-pass',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_blocked_customer_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'blocked@example.com',
            'password' => Hash::make('mountain-pass'),
            'role' => User::ROLE_CUSTOMER,
            'is_blocked' => true,
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'blocked@example.com',
            'password' => 'mountain-pass',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_password_reset_link_is_simulated_and_can_only_be_used_once(): void
    {
        User::factory()->create([
            'email' => 'hiker@example.com',
            'password' => Hash::make('mountain-pass'),
        ]);

        $this->post(route('password.email'), [
            'email' => 'Hiker@example.com',
        ])->assertRedirect(route('password.request'));

        $simulation = session('password_reset_simulation');
        $this->assertSame('hiker@example.com', $simulation['email']);

        $link = parse_url($simulation['url']);
        parse_str($link['query'], $query);
        $token = basename($link['path']);

        $this->get($link['path'].'?'.$link['query'])
            ->assertOk()
            ->assertSee('Atur kata sandi')
            ->assertSee('data-password-toggle');

        $this->post(route('password.reset.store', ['token' => $token]), [
            'email' => $query['email'],
            'password' => 'new-mountain-pass',
            'password_confirmation' => 'new-mountain-pass',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Kata sandi berhasil diubah. Silakan masuk.');

        $user = User::where('email', 'hiker@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('new-mountain-pass', $user->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'hiker@example.com']);

        $this->get($link['path'].'?'.$link['query'])
            ->assertOk()
            ->assertSee('Tautan tidak berlaku');
    }

    public function test_password_reset_rejects_an_invalid_email_and_expired_or_mismatched_tokens(): void
    {
        $this->post(route('password.email'), [
            'email' => 'not-an-email',
        ])->assertSessionHasErrors('email');

        $user = User::factory()->create(['email' => 'hiker@example.com']);
        $token = str_repeat('a', 64);
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($token),
            'created_at' => now()->subMinutes(31),
        ]);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Tautan tidak berlaku');

        $this->post(route('password.reset.store', ['token' => $token]), [
            'email' => 'someone-else@example.com',
            'password' => 'new-mountain-pass',
            'password_confirmation' => 'new-mountain-pass',
        ])->assertSessionHasErrors('email');
    }
}
