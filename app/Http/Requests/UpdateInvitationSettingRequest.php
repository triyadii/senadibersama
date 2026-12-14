<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateInvitationSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ring_left' => ['required', 'string', 'max:4'],
            'ring_right' => ['required', 'string', 'max:4'],
            'doves_subtitle' => ['required', 'string', 'max:120'],
            'opening_line_1' => ['required', 'string', 'max:180'],
            'opening_line_2' => ['required', 'string', 'max:180'],

            'bride_nickname' => ['required', 'string', 'max:60'],
            'bride_full_name' => ['required', 'string', 'max:160'],
            'bride_parents' => ['required', 'string', 'max:255'],
            'bride_instagram' => ['nullable', 'string', 'max:80'],
            'bride_portrait_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'groom_nickname' => ['required', 'string', 'max:60'],
            'groom_full_name' => ['required', 'string', 'max:160'],
            'groom_parents' => ['required', 'string', 'max:255'],
            'groom_instagram' => ['nullable', 'string', 'max:80'],
            'groom_portrait_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'living_room_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'share_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'share_description' => ['nullable', 'string', 'max:260'],
            'music_title' => ['nullable', 'string', 'max:120'],
            'music_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:15360'],

            'love_story_title' => ['nullable', 'string', 'max:120'],
            'love_story_text' => ['nullable', 'string', 'max:4000'],

            'event_date' => ['required', 'date'],
            'event_start_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'akad_label' => ['required', 'string', 'max:40'],
            'akad_time' => ['required', 'string', 'max:60'],
            'reception_label' => ['required', 'string', 'max:40'],
            'reception_time' => ['required', 'string', 'max:60'],

            'venue_name' => ['required', 'string', 'max:160'],
            'venue_address' => ['required', 'string', 'max:255'],
            'venue_maps_url' => ['nullable', 'url', 'max:500'],

            'gift_message' => ['required', 'string', 'max:800'],
            'gifts' => ['nullable', 'array', 'max:8'],
            'gifts.*.bank' => ['nullable', 'string', 'max:50'],
            'gifts.*.number' => ['nullable', 'string', 'max:60'],
            'gifts.*.holder' => ['nullable', 'string', 'max:120'],

            'gallery_items' => ['nullable', 'array', 'max:12'],
            'gallery_items.*.id' => ['nullable', 'string', 'max:60'],
            'gallery_items.*.caption' => ['nullable', 'string', 'max:120'],
            'gallery_items.*.orientation' => ['nullable', 'in:auto,landscape,portrait,square'],
            'gallery_items.*.frame' => ['nullable', 'in:olive-wide,pink-oval,photobooth-top,gold-tall,rose-tall'],
            'gallery_items.*.existing_image' => ['nullable', 'string', 'max:255'],
            'gallery_items.*.default_asset' => ['nullable', 'string', 'max:255'],
            'gallery_items.*.image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'closing_line_1' => ['required', 'string', 'max:120'],
            'closing_line_2' => ['required', 'string', 'max:120'],
        ];
    }

    /**
     * Get custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bride_nickname.required' => 'Nama panggilan mempelai wanita wajib diisi.',
            'groom_nickname.required' => 'Nama panggilan mempelai pria wajib diisi.',
            'event_date.required' => 'Tanggal acara wajib diisi.',
            'event_start_time.regex' => 'Format jam mulai harus HH:MM (contoh 16:00).',
            'venue_maps_url.url' => 'Link Google Maps harus berupa URL valid (diawali https://).',
            '*.image' => 'File yang diunggah harus berupa gambar (JPG, PNG, atau WEBP).',
            '*.max' => 'Ukuran file melebihi batas maksimal yang diizinkan.',
            'music_file.mimes' => 'Format lagu harus berupa MP3, WAV, OGG, M4A, atau AAC.',
            'music_file.max' => 'Ukuran file lagu maksimal 15 MB.',
        ];
    }
}
