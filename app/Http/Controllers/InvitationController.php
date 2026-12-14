<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWeddingWishRequest;
use App\Models\InvitationSetting;
use App\Models\WeddingWish;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class InvitationController extends Controller
{
    /**
     * Display the interactive storybook wedding invitation.
     */
    public function show(Request $request): View
    {
        $guestName = trim((string) $request->query('to', ''));
        $invitation = InvitationSetting::current()->toInvitationArray();

        $wishes = Schema::hasTable('wedding_wishes')
            ? WeddingWish::query()->latest()->limit(25)->get()
            : collect();

        return view('invitation', [
            'guestName' => $guestName !== '' ? $guestName : null,
            'invitation' => $invitation,
            'wishes' => $wishes,
        ]);
    }

    /**
     * Store a guest RSVP and wedding wish.
     */
    public function storeWish(StoreWeddingWishRequest $request): JsonResponse|RedirectResponse
    {
        $wish = WeddingWish::query()->create($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Terima kasih atas doa & konfirmasi kehadirannya!',
                'wish' => [
                    'id' => $wish->id,
                    'guest_name' => $wish->guest_name,
                    'attendance' => $wish->attendance,
                    'guest_count' => $wish->guest_count,
                    'message' => $wish->message,
                    'created_at_human' => $wish->created_at?->diffForHumans() ?? 'baru saja',
                ],
            ], 201);
        }

        return redirect()
            ->route('invitation.show')
            ->with('wish_success', 'Terima kasih atas doa & konfirmasi kehadirannya!');
    }

    /**
     * Download an iCalendar (.ics) file for the wedding event.
     */
    public function downloadCalendar(): Response
    {
        $data = InvitationSetting::current()->toInvitationArray();
        $summary = 'The Wedding of '.$data['couple']['short_title'];
        $location = $data['venue']['name'].', '.$data['venue']['address'];

        $startUtc = Carbon::parse($data['event']['iso_datetime'])->utc();
        $endUtc = $startUtc->copy()->addHours(5);

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Undangan Senadi//Storybook Invitation//ID',
            'BEGIN:VEVENT',
            'UID:undangan-senadi-'.$startUtc->format('Ymd').'@senadi.local',
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$startUtc->format('Ymd\THis\Z'),
            'DTEND:'.$endUtc->format('Ymd\THis\Z'),
            'SUMMARY:'.$summary,
            'DESCRIPTION:'.$data['event']['akad_label'].' '.$data['event']['akad_time'].' & '.$data['event']['reception_label'].' '.$data['event']['reception_time'],
            'LOCATION:'.$location,
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="wedding-invitation.ics"',
        ]);
    }
}
