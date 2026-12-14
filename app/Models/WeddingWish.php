<?php

namespace App\Models;

use Database\Factories\WeddingWishFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeddingWish extends Model
{
    /** @use HasFactory<WeddingWishFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'guest_name',
        'attendance',
        'guest_count',
        'message',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'guest_count' => 'integer',
        ];
    }

    /**
     * Get the Indonesian display label for the attendance status.
     */
    public function attendanceLabel(): string
    {
        return match ($this->attendance) {
            'hadir' => 'Hadir',
            'ragu' => 'Masih Ragu',
            default => 'Berhalangan',
        };
    }

    /**
     * Get the Tailwind badge utility classes for the attendance status.
     */
    public function attendanceBadgeClass(): string
    {
        return match ($this->attendance) {
            'hadir' => 'bg-sage/20 text-[#4D6438]',
            'ragu' => 'bg-gold/20 text-[#8B6820]',
            default => 'bg-crimson/10 text-crimson',
        };
    }
}
