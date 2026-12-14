<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Models\WeddingWish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'invitation.admin_username' => 'admin',
            'invitation.admin_password' => 'SuperSecret#2026',
            'invitation.admin_access_token' => 'static_tok_abc123',
        ]);
    }

    public function test_unauthenticated_requests_to_admin_routes_are_blocked(): void
    {
        $wish = WeddingWish::factory()->create();

        $this->get(route('admin.invitation.index'))->assertRedirect(route('admin.login'));
        $this->put(route('admin.invitation.update'), [])->assertRedirect(route('admin.login'));
        $this->delete(route('admin.invitation.media.reset', 'music'))->assertRedirect(route('admin.login'));
        $this->delete(route('admin.invitation.wishes.destroy', $wish))->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('wedding_wishes', ['id' => $wish->id]);
    }

    public function test_admin_can_login_with_static_env_username_and_password(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('Studio Admin');

        $this->post(route('admin.login.store'), [
            'username' => 'admin',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('auth');

        $this->post(route('admin.login.store'), [
            'username' => 'admin',
            'password' => 'SuperSecret#2026',
        ])->assertRedirect(route('admin.invitation.index'));

        $this->get(route('admin.invitation.index'))->assertOk()->assertSee('Studio Manajemen Undangan');
    }

    public function test_admin_can_login_with_static_access_token_form_or_query_string(): void
    {
        // Invalid token via form is rejected
        $this->post(route('admin.login.store'), [
            'access_token' => 'wrong-token',
        ])->assertSessionHasErrors('access_token');

        // Valid token via direct URL sets session & strips token from URL
        $this->get(route('admin.invitation.index', ['token' => 'static_tok_abc123']))
            ->assertRedirect(route('admin.invitation.index'));

        $this->get(route('admin.invitation.index'))->assertOk();
    }

    public function test_rotating_env_credentials_invalidates_active_admin_session(): void
    {
        $oldSignature = EnsureAdminAuthenticated::currentSignature();

        $this->withSession([EnsureAdminAuthenticated::SESSION_KEY => $oldSignature])
            ->get(route('admin.invitation.index'))
            ->assertOk();

        // Simulate rotating ADMIN_PASSWORD in .env
        config(['invitation.admin_password' => 'NewRotatedPassword#2027']);

        $this->withSession([EnsureAdminAuthenticated::SESSION_KEY => $oldSignature])
            ->get(route('admin.invitation.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_logout_and_loses_access(): void
    {
        $this->post(route('admin.login.store'), [
            'access_token' => 'static_tok_abc123',
        ])->assertRedirect(route('admin.invitation.index'));

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->get(route('admin.invitation.index'))->assertRedirect(route('admin.login'));
    }
}
