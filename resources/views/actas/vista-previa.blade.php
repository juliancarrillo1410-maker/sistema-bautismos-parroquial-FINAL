{{--
    Vista de impresión de una o varias actas: documento HTML independiente de la
    interfaz administrativa (no incluye menú, alertas ni scripts del sistema).
    Cada acta ocupa su propia hoja.
--}}
@php $total = count($actas); @endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $total === 1 ? 'Acta · '.$actas[0]['nombre_completo'] : $total.' actas de bautismo' }}</title>
    @vite(['resources/css/acta.css'])
    <style>{!! \App\Support\EstiloActa::css($config) !!}</style>
</head>
<body>
    <div class="barra-acta no-imprimir" role="toolbar" aria-label="Acciones del acta">
        <div class="barra-acta__acciones">
            <a href="{{ $volver }}">← {{ $textoVolver }}</a>
        </div>
        @if ($plantilla === 'provisional')
            <span class="aviso-provisional">Plantilla provisional — no corresponde al formato oficial de la parroquia</span>
        @endif
        @if ($total > 1 || $omitidos > 0)
            <span class="barra-acta__resumen" data-total-actas="{{ $total }}">
                {{ $total }} {{ $total === 1 ? 'acta' : 'actas' }} · {{ $total }} {{ $total === 1 ? 'hoja' : 'hojas' }}
                @if ($omitidos > 0)
                    <span class="aviso-provisional">{{ $omitidos }} {{ $omitidos === 1 ? 'registro omitido porque está' : 'registros omitidos porque están' }} en la papelera o ya no existen</span>
                @endif
            </span>
        @endif
        <div class="barra-acta__acciones">
            <button type="button" class="principal" onclick="window.print()">Imprimir{{ $total > 1 ? ' '.$total.' actas' : '' }}</button>
        </div>
    </div>

    <div class="escritorio">
        @foreach ($actas as $acta)
            <article class="hoja" data-plantilla="{{ $plantilla }}">
                @if ($fondo = $config['fondo']['imagen'] ?? null)
                    <img src="{{ asset($fondo) }}" alt="" class="hoja__fondo {{ ($config['fondo']['imprimir'] ?? false) ? '' : 'solo-pantalla' }}"
                         style="opacity: {{ (float) ($config['fondo']['opacidad'] ?? 1) }}">
                @endif

                @include("actas.plantillas.{$plantilla}")
            </article>
        @endforeach
    </div>
</body>
</html>
