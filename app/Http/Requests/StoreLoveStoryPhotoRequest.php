<?php

namespace App\Http\Requests;

use App\Models\InvitationSetting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLoveStoryPhotoRequest extends FormRequest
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
            'photo_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:120'],
            'top_text' => ['nullable', 'string', 'max:160'],
            'top_font' => ['nullable', 'string', Rule::in(array_keys(InvitationSetting::loveStoryTopFontOptions()))],
            'top_size' => ['nullable', 'string', Rule::in(array_keys(InvitationSetting::loveStoryTopSizeOptions()))],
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
            'photo_file.required' => 'Pilih file foto Love Story terlebih dahulu.',
            'photo_file.image' => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
            'photo_file.max' => 'Ukuran foto maksimal 5 MB.',
        ];
    }
}
