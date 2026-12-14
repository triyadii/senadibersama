<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Models\WeddingGuest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeddingGuestManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'invitation.admin_username' => 'admin',
            'invitation.admin_password' => 'test-secret-pass',
            'invitation.admin_access_token' => 'test-static-token',
        ]);
    }

    public function test_unauthenticated_requests_cannot_manage_guests(): void
    {
        $guest = WeddingGuest::factory()->create();

        $this->post(route('admin.invitation.guests.store'), ['guest_names' => 'Hacker'])
            ->assertRedirect(route('admin.login'));
        $this->patch(route('admin.invitation.guests.toggle-sent', $guest))
            ->assertRedirect(route('admin.login'));
        $this->delete(route('admin.invitation.guests.destroy', $guest))
            ->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('wedding_guests', ['id' => $guest->id]);
    }

    public function test_admin_can_bulk_save_guests_skip_duplicates_and_copy_personalized_links(): void
    {
        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $response = $this->post(route('admin.invitation.guests.store'), [
            'guest_names' => "Budi Santoso\nRania & Partner\nBudi Santoso\n\nKeluarga Besar Bapak Ahmad",
            'group_label' => 'Teman Kantor',
        ]);

        $response->assertRedirect(route('admin.invitation.index', ['#tamu']));

        $this->assertDatabaseCount('wedding_guests', 3);
        $this->assertDatabaseHas('wedding_guests', [
            'name' => 'Budi Santoso',
            'group_label' => 'Teman Kantor',
            'is_sent' => false,
        ]);

        $dashboard = $this->get(route('admin.invitation.index'));
        $dashboard->assertOk();
        $dashboard->assertSee('Budi Santoso');
        $dashboard->assertSee('Salin Link');
        $dashboard->assertSee(rawurlencode('Budi Santoso'), false);
    }

    public function test_admin_can_toggle_sent_status_and_delete_guest(): void
    {
        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $guest = WeddingGuest::factory()->create([
            'name' => 'Dina Marlina',
            'phone' => '081234567890',
            'is_sent' => false,
        ]);

        $this->assertStringContainsString('https://wa.me/6281234567890?text=', $guest->whatsAppShareUrl('Sena & Adi'));

        $this->patch(route('admin.invitation.guests.toggle-sent', $guest))
            ->assertRedirect(route('admin.invitation.index', ['#tamu']));

        $this->assertTrue($guest->fresh()->is_sent);

        $this->delete(route('admin.invitation.guests.destroy', $guest))
            ->assertRedirect(route('admin.invitation.index', ['#tamu']));

        $this->assertDatabaseMissing('wedding_guests', ['id' => $guest->id]);
    }
}
