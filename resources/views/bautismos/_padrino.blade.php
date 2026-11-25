@php
    $error = $indice !== null ? $errors->first("padrinos.$indice") : null;
    $numero = $indice !== null ? $indice + 1 : '';
@endphp
<div data-padrino class="flex items-start gap-3">
    <div class="flex-1">
        <label for="padrino-{{ $numero }}" class="mb-1 block text-sm font-medium text-cafe">
            <span data-padrino-numero>Padrino {{ $numero }}</span> <span class="text-dorado-oscuro">*</span>
        </label>
        <input id="padrino-{{ $numero }}" type="text" name="padrinos[]" value="{{ $nombre }}" required maxlength="200" autocomplete="off"
               placeholder="Nombre completo" class="campo-input" @if ($error) aria-invalid="true" @endif>
        @if ($error)<p class="mt-1 text-sm text-vino">{{ $error }}</p>@endif
    </div>
    <x-boton variante="peligro-suave" icono="cerrar" class="mt-6" data-padrino-quitar aria-label="Quitar este padrino" title="Quitar este padrino">
        <span class="hidden sm:inline">Quitar</span>
    </x-boton>
</div>
