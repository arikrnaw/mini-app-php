<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $companyId = $this->route('company');
        
        return [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'logo' => $companyId ? 'nullable|image|mimes:png|max:2048|dimensions:min_width=100,min_height=100' : 'required|image|mimes:png|max:2048|dimensions:min_width=100,min_height=100',
            'website' => 'required|url|max:255',
        ];
    }
}
