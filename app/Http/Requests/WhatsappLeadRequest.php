<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WhatsappLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'phone_code' => ['required', 'string', 'max:6'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^[\d\s\-\(\)\.]{8,}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'equipment' => ['required', 'string', 'max:100'],
            'page_url' => ['nullable', 'string', 'max:300'],
            'sitio_web' => ['nullable', 'string'], // campo trampa para robots
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Escribe tu :attribute.',
            'equipment.required' => 'Elige un equipo o «Tengo otra duda».',
            'phone.regex' => 'Escribe un teléfono válido.',
            'max' => 'El campo :attribute no puede tener más de :max caracteres.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'phone' => 'teléfono',
            'company' => 'empresa',
            'equipment' => 'equipo',
        ];
    }
}
