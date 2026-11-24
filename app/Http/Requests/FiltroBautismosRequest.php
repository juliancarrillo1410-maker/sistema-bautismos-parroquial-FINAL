<?php

namespace App\Http\Requests;

use App\Models\Bautismo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FiltroBautismosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:200'],
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:desde'],
            'libro' => ['nullable', 'integer', 'min:1'],
            'pagina' => ['nullable', 'integer', 'min:1'],
            'acta' => ['nullable', 'integer', 'min:1'],
            'orden' => ['nullable', Rule::in(array_keys(Bautismo::ORDENES))],
            'dir' => ['nullable', Rule::in(['asc', 'desc'])],
        ];
    }

    public function messages(): array
    {
        return [
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
        ];
    }

    public function filtros(): array
    {
        return collect($this->validated())->only(['q', 'desde', 'hasta', 'libro', 'pagina', 'acta'])->filter(fn ($v) => $v !== null && $v !== '')->all();
    }
}
