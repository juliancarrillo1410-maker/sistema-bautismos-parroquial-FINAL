<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfiguracionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_sistema' => ['required', 'string', 'max:120'],
            'nombre_parroquia' => ['nullable', 'string', 'max:200'],
            // Solo imágenes rasterizadas (no SVG, que puede contener scripts).
            'logo' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
            'quitar_logo' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'logo.mimes' => 'El logotipo debe ser una imagen PNG, JPG o WEBP.',
            'logo.max' => 'El logotipo no debe pesar más de 2 MB.',
            'logo.dimensions' => 'El logotipo no debe medir más de 4000 × 4000 píxeles.',
        ];
    }
}
