<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActasLoteRequest extends FormRequest
{
    /** Máximo de actas por impresión, para que el navegador no se vuelva lento. */
    public const MAXIMO = 100;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1', 'max:'.self::MAXIMO],
            'ids.*' => ['integer', 'min:1', 'distinct'],
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'Seleccione al menos un registro para imprimir.',
            'ids.min' => 'Seleccione al menos un registro para imprimir.',
            'ids.max' => 'Se pueden imprimir como máximo :max actas a la vez.',
            'ids.*.integer' => 'La selección de registros no es válida.',
            'ids.*.min' => 'La selección de registros no es válida.',
            'ids.*.distinct' => 'La selección de registros no es válida.',
        ];
    }

    /** @return list<int> en el orden en que se seleccionaron */
    public function ids(): array
    {
        return array_map('intval', $this->validated('ids'));
    }
}
