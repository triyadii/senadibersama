<?php

namespace App\Models;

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
     * Build the personalized invitation link for this guest.
     */
    public function invitationUrl(): string
    {
        return route('invitation.show', ['to' => $this->name]);
    }

    /**
     * Build the ready-to-send Indonesian WhatsApp invitation message.
     */
    public function whatsAppMessage(string $coupleTitle): string
    {
        return "Assalamu'alaikum Wr. Wb.\n"
            ."Kepada Yth. {$this->name},\n\n"
            ."Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan {$coupleTitle}.\n\n"
            ."Buka undangan digital kami di:\n"
            .$this->invitationUrl()."\n\n"
            .'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu. Terima kasih ♡';
    }

    /**
     * Build the WhatsApp deep link (targeting the guest's phone if provided).
     */
    public function whatsAppShareUrl(string $coupleTitle): string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->phone ?? '')) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        $base = $digits !== '' ? 'https://wa.me/'.$digits : 'https://wa.me/';

        return $base.'?text='.rawurlencode($this->whatsAppMessage($coupleTitle));
    }
}
