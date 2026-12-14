<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\WeddingGuestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeddingGuest extends Model
{
    /** @use HasFactory<WeddingGuestFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'group_label',
        'phone',
        'is_sent',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_sent' => 'boolean',
        ];
    }

    /**
     * Default Indonesian WhatsApp invitation message template with dynamic placeholders.
     */
    public static function defaultWhatsAppTemplate(): string
    {
        return "Assalamu'alaikum Wr. Wb.\n"
            ."Kepada Yth. {nama},\n\n"
            ."Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan {pasangan}.\n\n"
            ."Buka undangan digital kami di:\n"
            ."{link}\n\n"
            .'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu. Terima kasih ♡';
    }

    /**
     * Build the personalized invitation link for this guest.
     */
    public function invitationUrl(): string
    {
        return route('invitation.show', ['to' => $this->name]);
    }

    /**
     * Render the WhatsApp invitation message using the dynamic template (or built-in default if blank).
     */
    public function whatsAppMessage(string $coupleTitle, ?string $customTemplate = null, ?string $eventDateLabel = null, ?string $venueName = null): string
    {
        $template = $customTemplate !== null && trim($customTemplate) !== ''
            ? trim($customTemplate)
            : self::defaultWhatsAppTemplate();

        return strtr($template, [
            '{nama}' => $this->name,
            '{pasangan}' => $coupleTitle,
            '{link}' => $this->invitationUrl(),
            '{tanggal}' => $eventDateLabel ?? '',
            '{tempat}' => $venueName ?? '',
        ]);
    }

    /**
     * Build the WhatsApp deep link (targeting the guest's phone if provided).
     */
    public function whatsAppShareUrl(string $coupleTitle, ?string $customTemplate = null, ?string $eventDateLabel = null, ?string $venueName = null): string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->phone ?? '')) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        $base = $digits !== '' ? 'https://wa.me/'.$digits : 'https://wa.me/';

        return $base.'?text='.rawurlencode($this->whatsAppMessage($coupleTitle, $customTemplate, $eventDateLabel, $venueName));
    }

    /**
     * Serialize this guest into a JSON-ready payload for the zero-reload admin AJAX UI.
     *
     * @return array{id: int, name: string, group_label: ?string, phone: ?string, is_sent: bool, invitation_url: string, wa_message: string, wa_share_url: string, toggle_url: string, delete_url: string}
     */
    public function toAdminPayload(InvitationSetting $setting): array
    {
        $coupleTitle = $setting->bride_nickname.' & '.$setting->groom_nickname;
        $eventDate = $setting->event_date instanceof Carbon
            ? $setting->event_date->format('d F Y')
            : (string) ($setting->event_date ?? '');
        $template = $setting->effectiveWhatsAppTemplate();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'group_label' => $this->group_label,
            'phone' => $this->phone,
            'is_sent' => (bool) $this->is_sent,
            'invitation_url' => $this->invitationUrl(),
            'wa_message' => $this->whatsAppMessage($coupleTitle, $template, $eventDate, $setting->venue_name),
            'wa_share_url' => $this->whatsAppShareUrl($coupleTitle, $template, $eventDate, $setting->venue_name),
            'toggle_url' => route('admin.invitation.guests.toggle-sent', $this),
            'delete_url' => route('admin.invitation.guests.destroy', $this),
        ];
    }
}
