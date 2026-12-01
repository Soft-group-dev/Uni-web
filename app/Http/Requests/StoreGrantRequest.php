<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGrantRequest extends FormRequest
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
        return [
            'name' => 'required|string',
            'davomat' => 'required|string',
            'yakuniy' => 'required|string',
            'anjuman' => 'required|string',
            'til_daraja' => 'required|string',
            'til_sertifikat' => 'nullable|file',
            'kompyuter' => 'required|string',
            'faoliyat' => 'required|string',
            'yutuqlar' => 'required|string',
            'odobi' => 'required|string',
            'izoh' => 'nullable|string',
            'status' => 'nullable|string'
        ];
    }
}
