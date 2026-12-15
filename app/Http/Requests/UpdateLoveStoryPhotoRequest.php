<?php

namespace App\Http\Requests;

use App\Models\InvitationSetting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLoveStoryPhotoRequest extends FormRequest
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
            'caption.max' => 'Keterangan bawah foto maksimal 120 karakter.',
            'top_text.max' => 'Teks di atas foto maksimal 160 karakter.',
            'top_font.in' => 'Pilihan jenis font tidak valid.',
            'top_size.in' => 'Pilihan ukuran font tidak valid.',
        ];
    }
}
