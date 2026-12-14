<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWeddingWishRequest extends FormRequest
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
            'guest_name' => ['required', 'string', 'min:2', 'max:120'],
            'attendance' => ['required', 'string', Rule::in(['hadir', 'ragu', 'berhalangan'])],
            'guest_count' => ['required', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:4', 'max:600'],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'guest_name.required' => 'Nama tamu wajib diisi.',
            'attendance.in' => 'Pilih status kehadiran yang valid.',
            'message.required' => 'Tuliskan doa atau ucapan terbaikmu terlebih dahulu.',
        ];
    }
}
