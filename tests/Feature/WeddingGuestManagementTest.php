<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Models\InvitationSetting;
use App\Models\WeddingGuest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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
        $this->get(route('admin.invitation.guests.template'))
            ->assertRedirect(route('admin.login'));
        $this->post(route('admin.invitation.guests.import'), [])
            ->assertRedirect(route('admin.login'));
        $this->put(route('admin.invitation.guests.whatsapp-template'), ['whatsapp_template' => 'Test'])
            ->assertRedirect(route('admin.login'));
        $this->patch(route('admin.invitation.guests.toggle-sent', $guest))
            ->assertRedirect(route('admin.login'));
        $this->delete(route('admin.invitation.guests.destroy', $guest))
            ->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('wedding_guests', ['id' => $guest->id]);
    }

    public function test_admin_can_add_toggle_and_delete_guests_via_ajax_json(): void
    {
        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $storeResponse = $this->postJson(route('admin.invitation.guests.store'), [
            'guest_names' => "Budi Santoso\nRania & Partner\nBudi Santoso\n\nKeluarga Besar Bapak Ahmad",
            'group_label' => 'Teman Kantor',
        ]);

        $storeResponse->assertOk();
        $storeResponse->assertJsonPath('added_count', 3);
        $storeResponse->assertJsonPath('stats.total', 3);
        $storeResponse->assertJsonPath('stats.sent', 0);

        $budi = WeddingGuest::query()->where('name', 'Budi Santoso')->firstOrFail();

        $toggleResponse = $this->patchJson(route('admin.invitation.guests.toggle-sent', $budi));
        $toggleResponse->assertOk();
        $toggleResponse->assertJsonPath('guest.is_sent', true);
        $toggleResponse->assertJsonPath('stats.sent', 1);

        $deleteResponse = $this->deleteJson(route('admin.invitation.guests.destroy', $budi));
        $deleteResponse->assertOk();
        $deleteResponse->assertJsonPath('deleted_id', $budi->id);
        $deleteResponse->assertJsonPath('stats.total', 2);

        $this->assertDatabaseMissing('wedding_guests', ['id' => $budi->id]);
    }

    public function test_admin_can_download_csv_template_and_import_guests_via_ajax(): void
    {
        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $templateResponse = $this->get(route('admin.invitation.guests.template'));
        $templateResponse->assertOk();
        $templateResponse->assertHeader('Content-Type', 'text/csv; charset=utf-8');
        $templateResponse->assertSee('nama,grup,no_wa', false);

        // Semicolon CSV (common Indonesian Excel export) with duplicate line
        $csvContent = "nama;grup;no_wa\nAndi Wijaya;Keluarga;081234567890\nSiti Aminah;Sahabat;081398765432\nAndi Wijaya;Keluarga;081234567890\n";
        $file = UploadedFile::fake()->createWithContent('tamu.csv', $csvContent);

        $importResponse = $this->postJson(route('admin.invitation.guests.import'), [
            'import_file' => $file,
        ]);

        $importResponse->assertOk();
        $importResponse->assertJsonPath('added_count', 2);
        $importResponse->assertJsonPath('skipped_count', 1);
        $importResponse->assertJsonPath('stats.total', 2);

        $this->assertDatabaseHas('wedding_guests', [
            'name' => 'Andi Wijaya',
            'group_label' => 'Keluarga',
            'phone' => '081234567890',
        ]);
    }

    public function test_dynamic_whatsapp_template_updates_messages_and_falls_back_to_default_when_empty(): void
    {
        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $guest = WeddingGuest::factory()->create([
            'name' => 'Dina Marlina',
            'phone' => '081234567890',
        ]);

        // Save custom dynamic WhatsApp template
        $customResponse = $this->putJson(route('admin.invitation.guests.whatsapp-template'), [
            'whatsapp_template' => 'Halo {nama}! Yuk datang ke nikahan {pasangan} di {tempat}: {link}',
        ]);

        $customResponse->assertOk();
        $customResponse->assertJsonPath('is_custom_template', true);
        $customMessage = $customResponse->json('guests.0.wa_message');
        $this->assertStringContainsString('Halo Dina Marlina!', $customMessage);
        $this->assertStringContainsString('Rumah Dua Sejoli', $customMessage);
        $this->assertStringContainsString($guest->invitationUrl(), $customMessage);

        // Clearing template falls back to built-in default template
        $resetResponse = $this->putJson(route('admin.invitation.guests.whatsapp-template'), [
            'whatsapp_template' => '   ',
        ]);

        $resetResponse->assertOk();
        $resetResponse->assertJsonPath('is_custom_template', false);
        $this->assertNull(InvitationSetting::current()->fresh()->whatsapp_template);
        $this->assertStringContainsString("Assalamu'alaikum Wr. Wb.", $resetResponse->json('guests.0.wa_message'));
    }
}
