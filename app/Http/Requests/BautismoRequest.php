<?php

namespace App\Http\Requests;

use App\Support\Texto;
use Illuminate\Foundation\Http\FormRequest;

class BautismoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Limpia espacios y descarta filas de padrino que vienen completamente vacías del final. */
    protected function prepareForValidation(): void
    {
        $textos = ['nombres', 'apellido_paterno', 'apellido_materno', 'nombre_padre', 'nombre_madre', 'lugar_bautismo', 'parroquia', 'sacerdote'];
        $limpios = [];
        foreach ($textos as $campo) {
            if ($this->has($campo)) {
                $limpios[$campo] = Texto::limpiar($this->input($campo));
            }
        }

        $padrinos = $this->input('padrinos', []);
        $limpios['padrinos'] = is_array($padrinos)
            ? array_values(array_map(fn ($p) => is_string($p) ? Texto::limpiar($p) : $p, $padrinos))
            : $padrinos;

        $this->merge($limpios);
    }

    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:120'],
            'apellido_paterno' => ['required', 'string', 'max:80'],
            'apellido_materno' => ['required', 'string', 'max:80'],
            'nombre_padre' => ['nullable', 'string', 'max:200'],
            'nombre_madre' => ['nullable', 'string', 'max:200'],
            'fecha_bautismo' => ['required', 'date_format:Y-m-d', 'after_or_equal:1500-01-01', 'before_or_equal:today'],
            'lugar_bautismo' => ['nullable', 'string', 'max:200'],
            'parroquia' => ['required', 'string', 'max:200'],
            'sacerdote' => ['nullable', 'string', 'max:200'],
            'libro' => ['required', 'integer', 'min:1', 'max:999999'],
            'pagina' => ['required', 'integer', 'min:1', 'max:999999'],
            'acta' => ['required', 'integer', 'min:1', 'max:999999'],
            'padrinos' => ['present', 'array', 'max:20'],
            'padrinos.*' => ['required', 'string', 'max:200'],
            'confirmar_duplicado' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'padrinos.*.required' => 'Escriba el nombre del padrino :position o quite esa fila.',
            'padrinos.*.max' => 'El nombre del padrino :position no debe superar :max caracteres.',
            'padrinos.max' => 'Se pueden registrar como máximo :max padrinos.',
            'fecha_bautismo.before_or_equal' => 'La fecha del bautismo no puede ser posterior a hoy.',
            'fecha_bautismo.after_or_equal' => 'La fecha del bautismo no es válida.',
            'fecha_bautismo.date_format' => 'La fecha del bautismo no es válida.',
        ];
    }

    /** Datos del bautismo (sin padrinos). */
    public function datosBautismo(): array
    {
        return collect($this->validated())->except(['padrinos', 'confirmar_duplicado'])->all();
    }

    /** @return list<string> */
    public function padrinos(): array
    {
        return $this->validated('padrinos', []);
    }
}
