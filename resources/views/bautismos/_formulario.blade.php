{{--
    Formulario compartido para registrar y editar.
    Variables: $bautismo (modelo), $accion (URL), $metodo ('POST'|'PUT')
--}}
@php
    $padrinos = session()->hasOldInput()
        ? (array) old('padrinos', [])
        : ($bautismo->exists ? $bautismo->padrinos->pluck('nombre_completo')->all() : ['']);
    $duplicados = session('duplicados', []);
@endphp

<x-alertas />

@if ($duplicados)
    <section class="mb-6 rounded-lg border border-dorado bg-dorado-claro/40 p-5" role="alert" aria-labelledby="titulo-duplicados">
        <h2 id="titulo-duplicados" class="flex items-center gap-2 font-serif text-lg font-semibold text-cafe">
            <x-icono nombre="advertencia" clase="size-6 text-dorado-oscuro" /> Posible registro duplicado
        </h2>
        <p class="mt-1 text-sm text-cafe-medio">Encontramos {{ count($duplicados) === 1 ? 'un registro que podría corresponder' : count($duplicados).' registros que podrían corresponder' }} a la misma persona o acta. Revíselos antes de continuar. <strong>Todavía no se ha guardado nada.</strong></p>
        <div class="mt-4 overflow-x-auto rounded-md border border-beige bg-blanco">
            <table class="tabla w-full text-sm">
                <thead class="bg-crema"><tr><th>Bautizado</th><th>Fecha</th><th>Padres</th><th>Libro / pág. / acta</th><th>Coincidencia</th><th></th></tr></thead>
                <tbody class="divide-y divide-beige">
                    @foreach ($duplicados as $d)
                        <tr>
                            <td class="font-medium">{{ $d['nombre'] }}
                                @if ($d['en_papelera'])<span class="ml-1 rounded bg-beige px-1.5 py-0.5 text-xs text-cafe-medio">En papelera</span>@endif
                            </td>
                            <td>{{ $d['fecha'] }}</td>
                            <td class="text-cafe-medio">{{ $d['padre'] ?: '—' }}<br>{{ $d['madre'] ?: '—' }}</td>
                            <td>{{ $d['libro'] }} / {{ $d['pagina'] }} / {{ $d['acta'] }}</td>
                            <td class="text-cafe-medio">{{ implode('; ', $d['motivos']) }}</td>
                            <td><a href="{{ route('bautismos.show', $d['id']) }}" target="_blank" class="text-dorado-oscuro hover:underline">Abrir ficha</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-sm text-cafe-medio">Si está seguro de que se trata de un registro distinto, pulse <strong>«Guardar de todos modos»</strong> al final del formulario.</p>
    </section>
@endif

<form method="POST" action="{{ $accion }}" class="space-y-6" autocomplete="off">
    @csrf
    @if ($metodo !== 'POST') @method($metodo) @endif
    @if ($duplicados)<input type="hidden" name="confirmar_duplicado" value="1">@endif

    <x-seccion titulo="Datos del bautizado" numero="1">
        <div class="grid gap-4 md:grid-cols-3">
            <x-campo nombre="nombres" etiqueta="Nombre(s)" :valor="$bautismo->nombres" requerido maxlength="120" autofocus />
            <x-campo nombre="apellido_paterno" etiqueta="Apellido paterno" :valor="$bautismo->apellido_paterno" requerido maxlength="80" />
            <x-campo nombre="apellido_materno" etiqueta="Apellido materno" :valor="$bautismo->apellido_materno" requerido maxlength="80" />
        </div>
    </x-seccion>

    <x-seccion titulo="Datos de los padres" numero="2" descripcion="Escriba el nombre completo de cada uno.">
        <div class="grid gap-4 md:grid-cols-2">
            <x-campo nombre="nombre_padre" etiqueta="Nombre completo del padre" :valor="$bautismo->nombre_padre" maxlength="200" />
            <x-campo nombre="nombre_madre" etiqueta="Nombre completo de la madre" :valor="$bautismo->nombre_madre" maxlength="200" />
        </div>
    </x-seccion>

    <x-seccion titulo="Padrinos" numero="3" descripcion="Agregue a todos los padrinos y madrinas. Puede quitar una fila antes de guardar.">
        <div data-padrinos>
            <div data-padrinos-lista class="space-y-3">
                @foreach ($padrinos as $i => $nombre)
                    @include('bautismos._padrino', ['indice' => $i, 'nombre' => $nombre])
                @endforeach
            </div>
            <p data-padrinos-vacio class="rounded-md border border-dashed border-beige-oscuro px-4 py-3 text-sm text-cafe-claro" @if (count($padrinos)) hidden @endif>No hay padrinos agregados.</p>
            <template data-padrino-plantilla>@include('bautismos._padrino', ['indice' => null, 'nombre' => ''])</template>
            <x-boton variante="secundario" icono="mas" class="mt-4" data-padrino-agregar>Agregar padrino</x-boton>
            @error('padrinos')<p class="mt-2 text-sm text-vino">{{ $message }}</p>@enderror
        </div>
    </x-seccion>

    <x-seccion titulo="Datos del bautismo" numero="4">
        <div class="grid gap-4 md:grid-cols-2">
            <x-campo nombre="fecha_bautismo" etiqueta="Fecha del bautismo" tipo="date" :valor="$bautismo->fecha_bautismo?->format('Y-m-d')" requerido min="1500-01-01" :max="now()->format('Y-m-d')" />
            <x-campo nombre="sacerdote" etiqueta="Sacerdote que bautizó" :valor="$bautismo->sacerdote" maxlength="200"
                placeholder="Ej. Pbro. Nombre Apellido" ayuda="Aparece en el acta en el renglón «De manos de»." />
            <x-campo nombre="lugar_bautismo" etiqueta="Lugar del bautismo" :valor="$bautismo->lugar_bautismo" maxlength="200" />
            <x-campo nombre="parroquia" etiqueta="Nombre de la parroquia" :valor="$bautismo->parroquia" requerido maxlength="200" />
        </div>
    </x-seccion>

    <x-seccion titulo="Información del libro parroquial" numero="5">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-campo nombre="libro" etiqueta="Número de libro" tipo="number" :valor="$bautismo->libro" requerido min="1" max="999999" step="1" inputmode="numeric" />
            <x-campo nombre="pagina" etiqueta="Número de página" tipo="number" :valor="$bautismo->pagina" requerido min="1" max="999999" step="1" inputmode="numeric" />
            <x-campo nombre="acta" etiqueta="Número de acta" tipo="number" :valor="$bautismo->acta" requerido min="1" max="999999" step="1" inputmode="numeric" />
        </div>
    </x-seccion>

    <div class="flex flex-col-reverse items-stretch justify-end gap-3 border-t border-beige pt-6 sm:flex-row sm:items-center">
        <x-boton :href="$bautismo->exists ? route('bautismos.show', $bautismo) : route('bautismos.index')" variante="secundario">Cancelar</x-boton>
        @if ($duplicados)
            <x-boton tipo="submit" variante="dorado" icono="advertencia">Guardar de todos modos</x-boton>
        @else
            <x-boton tipo="submit" icono="correcto">{{ $bautismo->exists ? 'Guardar cambios' : 'Registrar bautizado' }}</x-boton>
        @endif
    </div>
    <p class="text-xs text-cafe-claro"><span class="text-dorado-oscuro">*</span> Campo obligatorio</p>
</form>
