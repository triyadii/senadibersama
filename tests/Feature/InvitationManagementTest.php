<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Models\InvitationSetting;
use App\Models\WeddingWish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvitationManagementTest extends TestCase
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

        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);
    }

    public function test_admin_dashboard_loads_with_invitation_settings_and_rsvp_stats(): void
    {
        WeddingWish::factory()->create([
            'guest_name' => 'Citra Kirana',
            'attendance' => 'hadir',
            'guest_count' => 2,
        ]);

        $response = $this->get(route('admin.invitation.index'));

        $response->assertOk();
        $response->assertSee('Studio Manajemen Undangan');
        $response->assertSee('Senadina Putri Wijaya');
        $response->assertSee('Citra Kirana');
    }

    public function test_admin_can_update_invitation_details_and_public_page_reflects_changes(): void
    {
        $payload = [
            'ring_left' => 'R',
            'ring_right' => 'D',
            'doves_subtitle' => "Akhirnya\nMenikah!",
            'opening_line_1' => 'Dengan memohon rahmat Tuhan',
            'opening_line_2' => 'Kami mengundang Anda ke pernikahan',
            'bride_nickname' => 'Rani',
            'bride_full_name' => 'Rani Puspita Sari',
            'bride_parents' => 'Putri Bpk. Santoso & Ibu Dewi',
            'bride_instagram' => '@ranipuspita',
            'groom_nickname' => 'Dimas',
            'groom_full_name' => 'Dimas Pratama Putra',
            'groom_parents' => 'Putra Bpk. Agung & Ibu Sri',
            'groom_instagram' => '@dimaspratama',
            'event_date' => '2026-08-15',
            'event_start_time' => '09:00',
            'akad_label' => 'AKAD NIKAH',
            'akad_time' => '09.00 - 10.30 WIB',
            'reception_label' => 'RESEPSI',
            'reception_time' => '11.00 - 14.00 WIB',
            'venue_name' => 'Pendopo Melati Jogja',
            'venue_address' => 'Jl. Kaliurang KM 7, Sleman, Yogyakarta',
            'venue_maps_url' => 'https://maps.google.com/?q=Yogyakarta',
            'gift_message' => 'Kehadiran Anda sudah sangat berarti bagi kami.',
            'gifts' => [
                [
                    'bank' => 'BSI',
                    'number' => '7123 4567 89',
                    'holder' => 'Rani Puspita Sari',
                ],
            ],
            'gallery_submitted' => '1',
            'gallery_items' => [
                [
                    'id' => 'main-wall',
                    'caption' => 'Foto Utama Kami di Jogja',
                    'orientation' => 'auto',
                    'frame' => 'olive-wide',
                    'default_asset' => 'images/invitation/gallery-couple-main.jpg',
                ],
            ],
            'closing_line_1' => 'Sampai bertemu',
            'closing_line_2' => 'di hari bahagia kami!',
        ];

        $response = $this->put(route('admin.invitation.update'), $payload);

        $response->assertRedirect(route('admin.invitation.index'));

        $publicResponse = $this->get(route('invitation.show'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('Rani Puspita Sari');
        $publicResponse->assertSee('Dimas Pratama Putra');
        $publicResponse->assertSee('AUGUST 2026');
        $publicResponse->assertSee('Pendopo Melati Jogja');
        $publicResponse->assertSee('7123 4567 89');
        $publicResponse->assertSee('Foto Utama Kami di Jogja');
    }

    public function test_admin_can_upload_and_reset_portrait_and_gallery_photos(): void
    {
        Storage::fake('public');

        $setting = InvitationSetting::current();

        $payload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'bride_portrait_file' => UploadedFile::fake()->image('bride.jpg', 600, 800),
            'gallery_submitted' => '1',
            'gallery_items' => [
                [
                    'id' => 'main-wall',
                    'caption' => 'Main Portrait',
                    'orientation' => 'auto',
                    'frame' => 'olive-wide',
                    'image_file' => UploadedFile::fake()->image('main.jpg', 800, 600),
                ],
            ],
        ]);

        $response = $this->put(route('admin.invitation.update'), $payload);
        $response->assertRedirect(route('admin.invitation.index'));

        $setting->refresh();
        $this->assertNotNull($setting->bride_portrait_path);
        Storage::disk('public')->assertExists($setting->bride_portrait_path);

        $mainSlot = collect($setting->normalizedGallery())->firstWhere('id', 'main-wall');
        $this->assertNotNull($mainSlot['image_path']);
        Storage::disk('public')->assertExists($mainSlot['image_path']);

        $uploadedBridePath = $setting->bride_portrait_path;

        $resetResponse = $this->delete(route('admin.invitation.media.reset', 'bride_portrait'));
        $resetResponse->assertRedirect(route('admin.invitation.index'));

        $setting->refresh();
        $this->assertNull($setting->bride_portrait_path);
        Storage::disk('public')->assertMissing($uploadedBridePath);
    }

    public function test_admin_can_upload_and_reset_custom_background_music(): void
    {
        Storage::fake('public');

        $setting = InvitationSetting::current();

        $payload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'music_title' => 'Nadhif Basalamah - Penjaga Hati',
            'music_file' => UploadedFile::fake()->create('penjaga-hati.mp3', 1024, 'audio/mpeg'),
        ]);

        $response = $this->put(route('admin.invitation.update'), $payload);
        $response->assertRedirect(route('admin.invitation.index'));

        $setting->refresh();
        $this->assertNotNull($setting->music_path);
        $this->assertSame('Nadhif Basalamah - Penjaga Hati', $setting->music_title);
        Storage::disk('public')->assertExists($setting->music_path);

        $publicResponse = $this->get(route('invitation.show'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('id="wedding-bg-audio"', false);
        $publicResponse->assertSee('Nadhif Basalamah - Penjaga Hati');

        $storedMusicPath = $setting->music_path;

        $resetResponse = $this->delete(route('admin.invitation.media.reset', 'music'));
        $resetResponse->assertRedirect(route('admin.invitation.index'));

        $setting->refresh();
        $this->assertNull($setting->music_path);
        $this->assertNull($setting->music_title);
        Storage::disk('public')->assertMissing($storedMusicPath);
    }

    public function test_admin_can_manage_love_story_text(): void
    {
        $storyText = "Pertemuan singkat di sore yang hujan menjadi awal cerita kami.\n\nKini kami siap melangkah bersama menuju hari bahagia.";

        $payload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'love_story_title' => 'Kisah Cinta Kami',
            'love_story_text' => $storyText,
        ]);

        $response = $this->put(route('admin.invitation.update'), $payload);
        $response->assertRedirect(route('admin.invitation.index'));

        $setting = InvitationSetting::current()->fresh();
        $this->assertSame('Kisah Cinta Kami', $setting->love_story_title);
        $this->assertSame($storyText, $setting->love_story_text);

        $publicResponse = $this->get(route('invitation.show'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('Kisah Cinta Kami');
        $publicResponse->assertSee('Pertemuan singkat di sore yang hujan menjadi awal cerita kami.');
        $publicResponse->assertSee('Kini kami siap melangkah bersama menuju hari bahagia.');
    }

    public function test_gallery_is_dynamic_and_adapts_to_landscape_and_portrait_orientations(): void
    {
        Storage::fake('public');

        // Add 4 dynamic photos with mixed landscape & portrait orientations
        $payload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'gallery_submitted' => '1',
            'gallery_items' => [
                [
                    'id' => 'p-1',
                    'caption' => 'Foto Wide',
                    'orientation' => 'landscape',
                    'frame' => 'olive-wide',
                    'image_file' => UploadedFile::fake()->image('wide.jpg', 1200, 600),
                ],
                [
                    'id' => 'p-2',
                    'caption' => 'Foto Tall',
                    'orientation' => 'portrait',
                    'frame' => 'pink-oval',
                    'image_file' => UploadedFile::fake()->image('tall.jpg', 600, 1200),
                ],
                [
                    'id' => 'p-3',
                    'caption' => 'Foto Auto Landscape',
                    'orientation' => 'auto',
                    'frame' => 'photobooth-top',
                    'image_file' => UploadedFile::fake()->image('auto-wide.jpg', 1000, 500),
                ],
                [
                    'id' => 'p-4',
                    'caption' => 'Foto Auto Portrait',
                    'orientation' => 'auto',
                    'frame' => 'gold-tall',
                    'image_file' => UploadedFile::fake()->image('auto-tall.jpg', 500, 1000),
                ],
            ],
        ]);

        $this->put(route('admin.invitation.update'), $payload)
            ->assertRedirect(route('admin.invitation.index'));

        $gallery = collect(InvitationSetting::current()->fresh()->normalizedGallery())->keyBy('id');

        $this->assertCount(4, $gallery);
        $this->assertSame('landscape', $gallery['p-1']['resolved_orientation']);
        $this->assertSame('portrait', $gallery['p-2']['resolved_orientation']);
        $this->assertSame('landscape', $gallery['p-3']['resolved_orientation']);
        $this->assertSame('portrait', $gallery['p-4']['resolved_orientation']);

        $publicResponse = $this->get(route('invitation.show'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('data-orientation="landscape"', false);
        $publicResponse->assertSee('data-orientation="portrait"', false);

        // Reduce gallery down to 2 photos and verify removed uploads are cleaned up
        $removedPath3 = $gallery['p-3']['image_path'];
        $removedPath4 = $gallery['p-4']['image_path'];

        $reducedPayload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'gallery_submitted' => '1',
            'gallery_items' => [
                [
                    'id' => 'p-1',
                    'caption' => 'Foto Wide',
                    'orientation' => 'landscape',
                    'frame' => 'olive-wide',
                    'existing_image' => $gallery['p-1']['image_path'],
                ],
                [
                    'id' => 'p-2',
                    'caption' => 'Foto Tall',
                    'orientation' => 'portrait',
                    'frame' => 'pink-oval',
                    'existing_image' => $gallery['p-2']['image_path'],
                ],
            ],
        ]);

        $this->put(route('admin.invitation.update'), $reducedPayload)
            ->assertRedirect(route('admin.invitation.index'));

        $this->assertCount(2, InvitationSetting::current()->fresh()->normalizedGallery());
        Storage::disk('public')->assertMissing($removedPath3);
        Storage::disk('public')->assertMissing($removedPath4);
    }

    public function test_whatsapp_open_graph_metadata_and_custom_share_thumbnail(): void
    {
        Storage::fake('public');

        $payload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'share_description' => 'Undangan resmi pernikahan Sena & Adi di Surabaya.',
            'share_image_file' => UploadedFile::fake()->image('wa-cover.jpg', 1400, 735),
        ]);

        $this->put(route('admin.invitation.update'), $payload)
            ->assertRedirect(route('admin.invitation.index'));

        $setting = InvitationSetting::current()->fresh();
        $this->assertNotNull($setting->share_image_path);
        Storage::disk('public')->assertExists($setting->share_image_path);

        $publicResponse = $this->get(route('invitation.show', ['to' => 'Budi Santoso']));
        $publicResponse->assertOk();
        $publicResponse->assertSee('property="og:title" content="The Wedding of Sena &amp; Adi — Undangan untuk Budi Santoso"', false);
        $publicResponse->assertSee('property="og:description" content="Undangan resmi pernikahan Sena &amp; Adi di Surabaya."', false);
        $publicResponse->assertSee('property="og:image" content="', false);
        $publicResponse->assertSee('property="og:image:secure_url" content="', false);
        $publicResponse->assertSee('property="og:image:type" content="image/jpeg"', false);
        $publicResponse->assertSee('property="og:image:width" content="1200"', false);
        $publicResponse->assertSee('property="og:image:height" content="630"', false);
        $publicResponse->assertSee('name="twitter:card" content="summary_large_image"', false);

        // Portrait photo upload should also be rendered into a WhatsApp-friendly 1200x630 landscape card
        $portraitPayload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'share_image_file' => UploadedFile::fake()->image('wa-portrait.jpg', 570, 1152),
        ]);

        $this->put(route('admin.invitation.update'), $portraitPayload)
            ->assertRedirect(route('admin.invitation.index'));

        $setting = InvitationSetting::current()->fresh();
        $portraitResponse = $this->get(route('invitation.show'));
        $portraitResponse->assertOk();
        $portraitResponse->assertSee('property="og:image:width" content="1200"', false);
        $portraitResponse->assertSee('property="og:image:height" content="630"', false);

        $oldSharePath = $setting->share_image_path;

        $this->delete(route('admin.invitation.media.reset', 'share_image'))
            ->assertRedirect(route('admin.invitation.index'));

        $this->assertNull(InvitationSetting::current()->fresh()->share_image_path);
        Storage::disk('public')->assertMissing($oldSharePath);
    }

    public function test_admin_can_delete_guest_wish(): void
    {
        $wish = WeddingWish::factory()->create([
            'guest_name' => 'Tamu Spam',
        ]);

        $response = $this->delete(route('admin.invitation.wishes.destroy', $wish));

        $response->assertRedirect(route('admin.invitation.index', ['#rsvp']));
        $this->assertDatabaseMissing('wedding_wishes', ['id' => $wish->id]);
    }
}
