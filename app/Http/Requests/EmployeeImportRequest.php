<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeImportRequest extends FormRequest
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
     * Validasi file Excel: wajib, format xlsx/xls, maksimal 5MB
     */
    public function rules(): array
    {
        return [
            'file' => 'required|mimes:xlsx,xls|max:5120', // 5MB max
        ];
    }

    /**
     * Custom error messages untuk validasi
     */
    public function messages(): array
    {
        return [
            'file.required' => 'File Excel wajib diupload.',
            'file.mimes' => 'File harus berformat Excel (.xlsx atau .xls).',
            'file.max' => 'Ukuran file maksimal 5MB.',
        ];
    }
}
