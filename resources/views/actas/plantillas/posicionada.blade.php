{{--
    Plantilla para reproducir el formato oficial colocando cada dato en una
    posición exacta (en mm) sobre la hoja. Se configura en config/acta.php:
      - papel.tamano / orientacion  → tamaño real del formato
      - fondo.imagen                → escaneo del formato para alinear en pantalla
      - campos                      → posición de cada dato
    Los textos fijos del formato (encabezados, leyendas) vienen impresos en el
    papel oficial o se agregan aquí literalmente cuando se conozcan.
--}}
@php $campos = $config['campos'] ?? []; @endphp

@if (! \App\Support\EstiloActa::dimensiones($config) || ! $campos)
    <div class="provisional no-imprimir">
        <p class="provisional__aviso">La plantilla «posicionada» todavía no está configurada: defina el tamaño del papel y la posición de los campos en <code>config/acta.php</code>.</p>
    </div>
@endif

@foreach ($campos as $clave => $c)
    @continue(! array_key_exists($clave, $acta) || is_array($acta[$clave]))
    <div class="campo-posicionado" data-campo="{{ $clave }}" style="
        top: {{ (float) ($c['arriba'] ?? 0) }}mm;
        left: {{ (float) ($c['izquierda'] ?? 0) }}mm;
        @isset($c['ancho']) width: {{ (float) $c['ancho'] }}mm; @endisset
        @isset($c['tamano']) font-size: {{ preg_replace('/[^\w.]/', '', $c['tamano']) }}; @endisset
        text-align: {{ in_array($c['alineacion'] ?? 'left', ['left', 'center', 'right'], true) ? $c['alineacion'] ?? 'left' : 'left' }};
    ">{{ $acta[$clave] }}</div>
@endforeach
