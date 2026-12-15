<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Models\InvitationSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LoveStoryPhotoTest extends TestCase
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

    public function test_unauthenticated_requests_cannot_upload_or_delete_love_story_photos(): void
    {
        $this->postJson(route('admin.invitation.love-story.photos.store'), [])
            ->assertUnauthorized();

        $this->patchJson(route('admin.invitation.love-story.photos.update', ['photoId' => 'story-1']), [])
            ->assertUnauthorized();

        $this->deleteJson(route('admin.invitation.love-story.photos.destroy', ['photoId' => 'story-1']))
            ->assertUnauthorized();
    }

    public function test_admin_can_upload_insert_inline_and_delete_love_story_photos(): void
    {
        Storage::fake('public');

        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $uploadResponse = $this->postJson(route('admin.invitation.love-story.photos.store'), [
            'photo_file' => UploadedFile::fake()->image('pertemuan.jpg', 900, 600),
            'caption' => 'Pertemuan pertama di 2021',
        ]);

        $uploadResponse->assertCreated();
        $uploadResponse->assertJsonPath('photo.tag', '[foto:1]');
        $uploadResponse->assertJsonPath('photo.caption', 'Pertemuan pertama di 2021');
        $uploadResponse->assertJsonPath('photo.orientation', 'landscape');

        $photoId = $uploadResponse->json('photo.id');
        $storedPath = $uploadResponse->json('photo.path');
        Storage::disk('public')->assertExists($storedPath);

        // Insert [foto:1] inline between two paragraphs
        $payload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'love_story_title' => 'Perjalanan Cinta Kami',
            'love_story_text' => "Paragraf pembuka cerita.\n\n[foto:1]\n\nParagraf penutup cerita.",
        ]);

        $this->put(route('admin.invitation.update'), $payload)
            ->assertRedirect(route('admin.invitation.index'));

        $publicResponse = $this->get(route('invitation.show'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('Paragraf pembuka cerita.');
        $publicResponse->assertSee('data-story-photo-tag="[foto:1]"', false);
        $publicResponse->assertSee('Pertemuan pertama di 2021');
        $publicResponse->assertSee('Paragraf penutup cerita.');
        $publicResponse->assertDontSee('>[foto:1]<', false);

        // Delete the Love Story photo via AJAX and verify storage cleanup
        $deleteResponse = $this->deleteJson(route('admin.invitation.love-story.photos.destroy', ['photoId' => $photoId]));
        $deleteResponse->assertOk();
        $deleteResponse->assertJsonPath('deleted_tag', '[foto:1]');

        Storage::disk('public')->assertMissing($storedPath);
        $this->assertCount(0, InvitationSetting::current()->fresh()->normalizedLoveStoryPhotos());
    }

    public function test_untagged_uploaded_love_story_photo_still_renders_automatically(): void
    {
        Storage::fake('public');

        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $uploadResponse = $this->postJson(route('admin.invitation.love-story.photos.store'), [
            'photo_file' => UploadedFile::fake()->image('lamaran.jpg', 600, 900),
            'caption' => 'Momen Lamaran',
        ]);

        $uploadResponse->assertCreated();

        $publicResponse = $this->get(route('invitation.show'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('data-story-photo-tag="[foto:1]"', false);
        $publicResponse->assertSee('Momen Lamaran');
    }

    public function test_love_story_supports_bold_formatting_and_side_by_side_photo_rows(): void
    {
        Storage::fake('public');

        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $this->postJson(route('admin.invitation.love-story.photos.store'), [
            'photo_file' => UploadedFile::fake()->image('satu.jpg', 800, 1000),
            'caption' => 'Foto Satu',
        ])->assertCreated();

        $this->postJson(route('admin.invitation.love-story.photos.store'), [
            'photo_file' => UploadedFile::fake()->image('dua.jpg', 1000, 800),
            'caption' => 'Foto Dua',
        ])->assertCreated();

        $payload = array_merge(InvitationSetting::defaultAttributes(), [
            'event_date' => '2026-06-21',
            'love_story_title' => 'Our Love Story',
            'love_story_text' => "Awal **cerita kita** bersama *selamanya*.\n\n[foto:1][foto:2]\n\nMenuju <strong>seNADIbersama</strong> <script>alert(1)</script>.",
        ]);

        $this->put(route('admin.invitation.update'), $payload)
            ->assertRedirect(route('admin.invitation.index'));

        $publicResponse = $this->get(route('invitation.show'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('data-story-photo-row', false);
        $publicResponse->assertSee('data-story-photo-tag="[foto:1]"', false);
        $publicResponse->assertSee('data-story-photo-tag="[foto:2]"', false);
        $publicResponse->assertSee('<strong class="font-bold text-crimson">cerita kita</strong>', false);
        $publicResponse->assertSee('<strong class="font-bold text-crimson">selamanya</strong>', false);
        $publicResponse->assertSee('<strong class="font-bold text-crimson">seNADIbersama</strong>', false);
        $publicResponse->assertDontSee('<script>alert(1)</script>', false);
        $publicResponse->assertSee('Great+Vibes', false);
        $publicResponse->assertSee('font-couple', false);
    }

    public function test_admin_can_update_top_text_font_and_size_above_love_story_photo(): void
    {
        Storage::fake('public');

        $this->withSession([
            EnsureAdminAuthenticated::SESSION_KEY => EnsureAdminAuthenticated::currentSignature(),
        ]);

        $upload = $this->postJson(route('admin.invitation.love-story.photos.store'), [
            'photo_file' => UploadedFile::fake()->image('dm.jpg', 1000, 900),
            'caption' => '',
        ])->assertCreated();

        $photoId = $upload->json('photo.id');

        $updateResponse = $this->patchJson(route('admin.invitation.love-story.photos.update', ['photoId' => $photoId]), [
            'top_text' => 'Lanjut ke **DM** hehe',
            'top_font' => 'sans',
            'top_size' => 'xs',
            'caption' => 'DM Pertama',
        ]);

        $updateResponse->assertOk();
        $updateResponse->assertJsonPath('photo.top_text', 'Lanjut ke **DM** hehe');
        $updateResponse->assertJsonPath('photo.top_font', 'sans');
        $updateResponse->assertJsonPath('photo.top_size', 'xs');
        $updateResponse->assertJsonPath('photo.caption', 'DM Pertama');

        $publicResponse = $this->get(route('invitation.show'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('data-story-photo-top-text="[foto:1]"', false);
        $publicResponse->assertSee('Lanjut ke <strong class="font-bold text-crimson">DM</strong> hehe', false);
        $publicResponse->assertSee('font-sans text-[0.72rem]', false);
    }
}
