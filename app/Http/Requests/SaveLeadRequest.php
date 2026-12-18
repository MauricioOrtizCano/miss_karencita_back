<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveLeadRequest extends FormRequest
{
    /**
     * Public Endpoint
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'caregiverName' => 'required|string|max:255',
            'caregiverWhatsapp' => 'required|string|max:20',
            'caregiverEmail' => 'nullable|email|max:255',
            'caregiverDataAuthorization' => 'required|accepted',
            'children' => 'nullable|array',
            'children.*.name' => 'nullable|string|max:255',
            'children.*.ageRange' => 'nullable|in:6-8,9-12,13-18,19-24,25-36',
            'children.*.gender' => 'nullable|string|max:20',
            'children.*.message' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'caregiverName.required' => 'El nombre del cuidador es obligatorio.',
            'caregiverWhatsapp.required' => 'El número de WhatsApp del cuidador es obligatorio.',
            'caregiverEmail.email' => 'El correo electrónico del cuidador debe ser una dirección de correo válida.',
            'caregiverDataAuthorization.required' => 'La autorización de datos es obligatoria.',
        ];
    }


}
