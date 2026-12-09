<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_remember_preference_controls_session_cookie_expiration(): void
    {
        config(['session.expire_on_close' => true, 'session.lifetime' => 120]);
        $cookieName = config('session.cookie');

        $this->asAdmin()->withSession(['admin_remember' => true])
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertCookieNotExpired($cookieName);

        config(['session.expire_on_close' => false]);
        $response = $this->withSession(['admin_remember' => false])
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertSame(0, $response->getCookie($cookieName, false)->getExpiresTime());

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionMissing(['admin_password_fingerprint', 'admin_remember']);
    }

    public function test_admin_login_requires_an_admin_account_and_rejects_stale_sessions(): void
    {
        $password = 'a-unique-fixture-password';
        $member = User::factory()->create(['password' => $password]);
        $admin = User::factory()->create(['password' => $password, 'is_admin' => true]);

        $this->withSession(['admin_logged_in' => true])
            ->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.login.post'), ['email' => $member->email, 'password' => $password])
            ->assertSessionHasErrors('email')->assertSessionMissing('admin_password_fingerprint');
        $this->post(route('admin.login.post'), ['email' => $admin->email, 'password' => $password])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $admin->password = 'a-different-fixture-password';
        $admin->save();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_login_rejects_excessive_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('admin.login.post'), [])->assertUnprocessable();
        }
        $this->postJson(route('admin.login.post'), [])->assertTooManyRequests();
    }
}
