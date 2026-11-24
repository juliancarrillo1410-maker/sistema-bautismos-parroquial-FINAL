{{--
    Vista de impresión del acta: documento HTML independiente de la interfaz
    administrativa (no incluye menú, alertas ni scripts del sistema).
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Acta · {{ $acta['nombre_completo'] }}</title>
    @vite(['resources/css/acta.css'])
    <style>{!! \App\Support\EstiloActa::css($config) !!}</style>
</head>
<body>
    <div class="barra-acta no-imprimir" role="toolbar" aria-label="Acciones del acta">
        <div class="barra-acta__acciones">
            <a href="{{ route('bautismos.show', $bautismo) }}">← Volver a la ficha</a>
        </div>
        @if ($plantilla === 'provisional')
            <span class="aviso-provisional">Plantilla provisional — no corresponde al formato oficial de la parroquia</span>
        @endif
        <div class="barra-acta__acciones">
            <button type="button" class="principal" onclick="window.print()">Imprimir</button>
        </div>
    </div>

    <div class="escritorio">
        <article class="hoja" data-plantilla="{{ $plantilla }}">
            @if ($fondo = $config['fondo']['imagen'] ?? null)
                <img src="{{ asset($fondo) }}" alt="" class="hoja__fondo {{ ($config['fondo']['imprimir'] ?? false) ? '' : 'solo-pantalla' }}"
                     style="opacity: {{ (float) ($config['fondo']['opacidad'] ?? 1) }}">
            @endif

            @include("actas.plantillas.{$plantilla}")
        </article>
    </div>
</body>
</html>
