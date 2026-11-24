@props(['variante' => 'primario', 'href' => null, 'icono' => null, 'tipo' => 'button', 'tamano' => 'normal'])
@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-md font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dorado disabled:opacity-50 whitespace-nowrap';
    $tamanos = ['normal' => 'px-4 py-2 text-sm', 'chico' => 'px-2.5 py-1.5 text-xs', 'grande' => 'px-5 py-3 text-base'];
    $variantes = [
        'primario' => 'bg-cafe text-crema hover:bg-cafe-medio shadow-sm',
        'dorado' => 'bg-dorado text-white hover:bg-dorado-oscuro shadow-sm',
        'secundario' => 'border border-beige-oscuro bg-blanco text-cafe hover:bg-beige/60',
        'peligro' => 'bg-vino text-white hover:bg-vino/85 shadow-sm',
        'peligro-suave' => 'border border-vino/30 bg-blanco text-vino hover:bg-vino-claro',
        'fantasma' => 'text-cafe-medio hover:bg-beige/60 hover:text-cafe',
    ];
    $clases = $base.' '.($tamanos[$tamano] ?? $tamanos['normal']).' '.($variantes[$variante] ?? $variantes['primario']);
    $tamIcono = $tamano === 'chico' ? 'size-4' : 'size-5';
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $clases]) }}>
        @if ($icono)<x-icono :nombre="$icono" :clase="$tamIcono" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $tipo }}" {{ $attributes->merge(['class' => $clases]) }}>
        @if ($icono)<x-icono :nombre="$icono" :clase="$tamIcono" />@endif
        {{ $slot }}
    </button>
@endif
