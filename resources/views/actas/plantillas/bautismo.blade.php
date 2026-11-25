{{--
    Certificado de Bautismo — formato de la parroquia El Señor de la Misericordia
    (Diócesis de Tepic), adaptado del certificado de Confirmación entregado.
    Textos fijos e imágenes: config/acta.php → 'encabezado'.
    Medidas: resources/css/acta.css → sección "Certificado de bautismo".
--}}
@php
    $e = $config['encabezado'] ?? [];
    $imagen = fn (?string $ruta) => $ruta && is_file(public_path($ruta)) ? asset($ruta) : null;
    $logo = $imagen($e['logo'] ?? null)
        ?? (($e['usar_logo_configuracion'] ?? false) && $acta['tiene_logo'] ? route('configuracion.logo') : null);
    $paloma = $imagen($e['marca_agua'] ?? null);

    // Reparte una lista de nombres en dos renglones.
    $dosRenglones = function (array $nombres): array {
        $nombres = array_values(array_filter($nombres));
        $mitad = (int) ceil(count($nombres) / 2);
        return [implode(', ', array_slice($nombres, 0, $mitad)), implode(', ', array_slice($nombres, $mitad))];
    };
    $padrinos = $dosRenglones($acta['padrinos']);
    $compacto = fn (string $texto, int $limite = 42) => mb_strlen($texto) > $limite ? 'compacto' : '';
@endphp

<div class="acta-bautismo">
    <div class="ab-marco">
        @if ($paloma)
            <img src="{{ $paloma }}" alt="" class="ab-paloma" aria-hidden="true">
        @endif

        <header class="ab-encabezado">
            <h1 class="ab-titulo">{{ $e['titulo'] ?? '' }}</h1>
            <div class="ab-barra"></div>
            @if ($logo)
                <img src="{{ $logo }}" alt="Logotipo de la parroquia" class="ab-logo">
            @endif
            <p class="ab-diocesis">{{ $e['diocesis'] ?? '' }}</p>
            <p class="ab-parroquia">{{ $e['parroquia'] ?? '' }}</p>
        </header>

        @if (! empty($e['cita']))
            <p class="ab-cita">{{ $e['cita'] }} <span class="ab-cita-ref">{{ $e['cita_referencia'] ?? '' }}</span></p>
        @endif

        <div class="ab-nombre"><span data-campo="nombre_completo" class="{{ $compacto($acta['nombre_completo'], 46) }}">{{ $acta['nombre_completo'] }}</span></div>
        <p class="ab-sacramento">{{ $e['sacramento'] ?? '' }}</p>

        <div class="ab-campos">
            <div class="ab-renglon">
                <span>En</span>
                <span class="ab-linea {{ $compacto((string) $acta['lugar_bautismo'], 48) }}" data-campo="lugar_bautismo">{{ $acta['lugar_bautismo'] }}</span>
            </div>

            <div class="ab-renglon">
                <span>el día</span><span class="ab-linea ab-corta" data-campo="dia">{{ $acta['dia'] }}</span>
                <span>de</span><span class="ab-linea ab-mes" data-campo="mes">{{ $acta['mes'] }}</span>
                <span>del año</span><span class="ab-linea ab-anio" data-campo="anio">{{ $acta['anio'] }}</span>
            </div>

            {{-- Si el registro no tiene sacerdote, el renglón queda en blanco para llenarse a mano. --}}
            <div class="ab-renglon">
                <span>De manos de:</span>
                <span class="ab-linea {{ $compacto((string) $acta['sacerdote'], 44) }}" data-campo="sacerdote">{{ $acta['sacerdote'] }}</span>
            </div>

            <div class="ab-renglon">
                <span>Papás:</span>
                <span class="ab-linea {{ $compacto((string) $acta['nombre_padre'], 46) }}" data-campo="nombre_padre">{{ $acta['nombre_padre'] }}</span>
            </div>
            <div class="ab-renglon">
                <span class="ab-linea {{ $compacto((string) $acta['nombre_madre'], 52) }}" data-campo="nombre_madre">{{ $acta['nombre_madre'] }}</span>
            </div>

            <div class="ab-renglon ab-separado">
                <span>Padrinos:</span>
                <span class="ab-linea {{ $compacto($padrinos[0], 44) }}" data-campo="padrinos_1">{{ $padrinos[0] }}</span>
            </div>
            <div class="ab-renglon">
                <span class="ab-linea {{ $compacto($padrinos[1], 52) }}" data-campo="padrinos_2">{{ $padrinos[1] }}</span>
            </div>

            <div class="ab-renglon ab-separado">
                <span>Parroquia de:</span>
                <span class="ab-linea {{ $compacto($acta['parroquia'], 42) }}" data-campo="parroquia">{{ $acta['parroquia'] }}</span>
            </div>

            <div class="ab-renglon">
                <span>como consta en el libro</span><span class="ab-linea ab-corta" data-campo="libro">{{ $acta['libro'] }}</span>
                <span>Pag</span><span class="ab-linea ab-corta" data-campo="pagina">{{ $acta['pagina'] }}</span>
                <span>Act.</span><span class="ab-linea ab-acta" data-campo="acta">{{ $acta['acta'] }}</span>
            </div>
        </div>

        <div class="ab-firma">
            <p>{{ $e['firma'] ?? '' }}</p>
            <div class="ab-firma-linea"></div>
        </div>
    </div>
</div>
