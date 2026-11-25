@props(['nombre', 'etiqueta', 'tipo' => 'text', 'valor' => null, 'requerido' => false, 'ayuda' => null, 'id' => null])
@php
    $id = $id ?? 'campo-'.str_replace(['.', '[', ']'], '-', $nombre);
    $claveError = str_replace(['[', ']'], ['.', ''], $nombre);
    $error = $errors->first($claveError);
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-cafe">
        {{ $etiqueta }}
        @if ($requerido)<span class="text-dorado-oscuro" title="Obligatorio">*</span>@endif
    </label>
    <input id="{{ $id }}" name="{{ $nombre }}" type="{{ $tipo }}" value="{{ old($claveError, $valor) }}"
        @if ($requerido) required @endif
        @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except('class')->merge(['class' => 'campo-input', 'autocomplete' => 'off']) }}>
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-vino">{{ $error }}</p>
    @elseif ($ayuda)
        <p class="mt-1 text-xs text-cafe-claro">{{ $ayuda }}</p>
    @endif
</div>
