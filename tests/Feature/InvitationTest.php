<?php

namespace Tests\Feature;

use App\Models\WeddingWish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitation_page_renders_all_storybook_scenes(): void
    {
        WeddingWish::factory()->create([
            'guest_name' => 'Tamu Spesial',
            'attendance' => 'hadir',
            'guest_count' => 2,
            'message' => 'Selamat berbahagia selalu!',
        ]);

        $response = $this->get(route('invitation.show'));

        $response->assertOk();
        $response->assertSee('THE WEDDING OF');
        $response->assertSee('Finally tied');
        $response->assertSee('Save');
        $response->assertSee('Rumah Dua Sejoli');
        $response->assertSee('Amplop Digital');
        $response->assertSee('Tamu Spesial');
    }

    public function test_invitation_personalizes_guest_name_from_query_string(): void
    {
        $response = $this->get(route('invitation.show', ['to' => 'Budi Santoso']));

        $response->assertOk();
        $response->assertSee('Kepada Yth.');
        $response->assertSee('Budi Santoso');
    }

    public function test_guest_can_submit_rsvp_and_wedding_wish_via_json(): void
    {
        $response = $this->postJson(route('invitation.wishes.store'), [
            'guest_name' => 'Alya Rahma',
            'attendance' => 'hadir',
            'guest_count' => 2,
            'message' => 'Semoga menjadi keluarga sakinah mawaddah warahmah!',
        ]);

        $response->assertCreated();
        $response->assertJsonPath('wish.guest_name', 'Alya Rahma');
        $response->assertJsonPath('wish.attendance', 'hadir');

        $this->assertDatabaseHas('wedding_wishes', [
            'guest_name' => 'Alya Rahma',
            'attendance' => 'hadir',
            'guest_count' => 2,
        ]);
    }

    public function test_wish_submission_validates_required_fields(): void
    {
        $response = $this->postJson(route('invitation.wishes.store'), [
            'guest_name' => '',
            'attendance' => 'invalid-status',
            'guest_count' => 99,
            'message' => '',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['guest_name', 'attendance', 'guest_count', 'message']);
    }

    public function test_calendar_download_returns_valid_ics_file(): void
    {
        $response = $this->get(route('invitation.calendar'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
        $response->assertSee('BEGIN:VCALENDAR', false);
        $response->assertSee('Rumah Dua Sejoli', false);
    }
}
