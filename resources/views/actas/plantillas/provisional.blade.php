{{--
    ╔══════════════════════════════════════════════════════════════════╗
    ║  PLANTILLA PROVISIONAL — NO ES EL FORMATO OFICIAL DE LA PARROQUIA ║
    ╚══════════════════════════════════════════════════════════════════╝
    Sirve únicamente para comprobar que la vista previa y la impresión
    funcionan con los datos actuales. No reproduce textos, encabezados,
    logotipos, firmas ni sellos reales. Cuando se reciba el formato oficial,
    se creará una plantilla nueva (o se usará "posicionada") y se cambiará
    'plantilla' en config/acta.php.
--}}
<div class="provisional">
    <div class="provisional__marca" aria-hidden="true">PLANTILLA<br>PROVISIONAL</div>

    <p class="provisional__aviso">
        Documento de prueba generado por el sistema. No es un acta oficial ni reproduce el formato de la parroquia.
    </p>

    {{-- [ADAPTAR] Encabezado: copiar literalmente el del formato oficial (config/acta.php → encabezado). --}}
    @if (($config['encabezado']['mostrar_logo'] ?? false) && $acta['tiene_logo'])
        <img src="{{ route('configuracion.logo') }}" alt="" class="provisional__logo">
    @endif
    @forelse ($config['encabezado']['lineas'] ?? [] as $linea)
        <p class="provisional__encabezado">{{ $linea }}</p>
    @empty
        <div class="provisional__espacio">[ Espacio reservado para el encabezado oficial ]</div>
    @endforelse

    <h1>Datos del registro de bautismo</h1>

    <dl>
        <dt>Bautizado(a)</dt>        <dd data-campo="nombre_completo">{{ $acta['nombre_completo'] }}</dd>
        <dt>Fecha del bautismo</dt>  <dd data-campo="fecha_larga">{{ $acta['fecha_larga'] }}</dd>
        <dt>Lugar del bautismo</dt>  <dd data-campo="lugar_bautismo">{{ $acta['lugar_bautismo'] ?: '—' }}</dd>
        <dt>Sacerdote</dt>           <dd data-campo="sacerdote">{{ $acta['sacerdote'] ?: '—' }}</dd>
        <dt>Parroquia</dt>           <dd data-campo="parroquia">{{ $acta['parroquia'] }}</dd>
        <dt>Padre</dt>               <dd data-campo="nombre_padre">{{ $acta['nombre_padre'] ?: '—' }}</dd>
        <dt>Madre</dt>               <dd data-campo="nombre_madre">{{ $acta['nombre_madre'] ?: '—' }}</dd>
        <dt>Padrinos</dt>
        <dd data-campo="padrinos">
            @if ($acta['padrinos'])
                <ul>@foreach ($acta['padrinos'] as $padrino)<li>{{ $padrino }}</li>@endforeach</ul>
            @else — @endif
        </dd>
        <dt>Libro / Página / Acta</dt>
        <dd><span data-campo="libro">{{ $acta['libro'] }}</span> / <span data-campo="pagina">{{ $acta['pagina'] }}</span> / <span data-campo="acta">{{ $acta['acta'] }}</span></dd>
    </dl>

    {{-- [ADAPTAR] Firmas y sellos: se definirán según el formato oficial. --}}
    <div class="provisional__espacio" style="margin-top: 20mm">[ Espacio reservado para firmas y sellos del formato oficial ]</div>
</div>
