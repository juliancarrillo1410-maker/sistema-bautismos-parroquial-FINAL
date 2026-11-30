<x-layouts.app titulo="Bautizados">
    <header class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-3xl font-semibold">Bautizados</h1>
            <p class="text-sm text-cafe-claro">{{ number_format($bautismos->total()) }} {{ $bautismos->total() === 1 ? 'registro' : 'registros' }}{{ $filtros ? ' con los filtros aplicados' : '' }}</p>
        </div>
        <x-boton :href="route('bautismos.create')" variante="dorado" icono="mas">Registrar bautizado</x-boton>
    </header>

    <x-alertas />

    {{-- Filtros combinables --}}
    <form method="GET" action="{{ route('bautismos.index') }}" class="tarjeta mb-6 p-5" role="search" autocomplete="off">
        <input type="hidden" name="orden" value="{{ $orden }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        <div class="grid gap-4 md:grid-cols-12">
            <div class="md:col-span-4">
                <label for="f-q" class="mb-1 block text-sm font-medium">Nombre</label>
                <input id="f-q" name="q" type="search" value="{{ $filtros['q'] ?? '' }}" placeholder="Nombre o apellidos" class="campo-input">
            </div>
            <div class="md:col-span-2">
                <label for="f-desde" class="mb-1 block text-sm font-medium">Bautizado desde</label>
                <input id="f-desde" name="desde" type="date" value="{{ $filtros['desde'] ?? '' }}" class="campo-input">
            </div>
            <div class="md:col-span-2">
                <label for="f-hasta" class="mb-1 block text-sm font-medium">Hasta</label>
                <input id="f-hasta" name="hasta" type="date" value="{{ $filtros['hasta'] ?? '' }}" class="campo-input">
            </div>
            <div class="grid grid-cols-3 gap-3 md:col-span-4">
                <div>
                    <label for="f-libro" class="mb-1 block text-sm font-medium">Libro</label>
                    <input id="f-libro" name="libro" type="number" min="1" value="{{ $filtros['libro'] ?? '' }}" class="campo-input">
                </div>
                <div>
                    <label for="f-pagina" class="mb-1 block text-sm font-medium">Página</label>
                    <input id="f-pagina" name="pagina" type="number" min="1" value="{{ $filtros['pagina'] ?? '' }}" class="campo-input">
                </div>
                <div>
                    <label for="f-acta" class="mb-1 block text-sm font-medium">Acta</label>
                    <input id="f-acta" name="acta" type="number" min="1" value="{{ $filtros['acta'] ?? '' }}" class="campo-input">
                </div>
            </div>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-3">
            <x-boton tipo="submit" icono="filtro">Buscar</x-boton>
            @if ($filtros)
                <x-boton :href="route('bautismos.index')" variante="fantasma" icono="cerrar">Quitar filtros</x-boton>
            @endif
        </div>
    </form>

    {{-- Barra de impresión de varias actas (la selección se conserva al cambiar de página) --}}
    <div data-seleccion data-url="{{ route('bautismos.actas.lote') }}" data-maximo="{{ \App\Http\Requests\ActasLoteRequest::MAXIMO }}" hidden
         class="sticky top-0 z-20 mb-3 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-dorado bg-dorado-claro/60 px-4 py-3 shadow-sm lg:top-2">
        <p class="text-sm font-medium text-cafe" aria-live="polite">
            <span data-seleccion-total>0</span> <span data-seleccion-texto>registros seleccionados</span>
            <span data-seleccion-aviso hidden class="ml-2 text-vino"></span>
        </p>
        <div class="flex gap-2">
            <x-boton variante="fantasma" tamano="chico" icono="cerrar" data-seleccion-limpiar>Quitar selección</x-boton>
            <x-boton variante="primario" icono="imprimir" data-seleccion-imprimir>Imprimir actas seleccionadas</x-boton>
        </div>
    </div>

    <div class="tarjeta overflow-hidden">
        <div class="overflow-x-auto">
            <table class="tabla w-full min-w-[900px] text-sm">
                <thead class="border-b border-beige bg-crema">
                    <tr>
                        <th class="w-10 !pr-0">
                            <input type="checkbox" data-seleccionar-pagina title="Seleccionar todos los de esta página" aria-label="Seleccionar todos los de esta página"
                                   class="size-4 rounded border-beige-oscuro text-dorado focus:ring-dorado">
                        </th>
                        <th><x-orden columna="nombre" :actual="$orden" :dir="$dir">Bautizado</x-orden></th>
                        <th><x-orden columna="fecha" :actual="$orden" :dir="$dir">Fecha</x-orden></th>
                        <th>Padres</th>
                        <th class="text-center"><x-orden columna="libro" :actual="$orden" :dir="$dir">Libro</x-orden></th>
                        <th class="text-center">Página</th>
                        <th class="text-center">Acta</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige">
                    @forelse ($bautismos as $b)
                        <tr class="hover:bg-crema/60 has-[:checked]:bg-dorado-claro/30">
                            <td class="!pr-0">
                                <input type="checkbox" value="{{ $b->id }}" data-seleccionar-registro
                                       aria-label="Seleccionar a {{ $b->nombre_completo }} para imprimir su acta"
                                       class="size-4 rounded border-beige-oscuro text-dorado focus:ring-dorado">
                            </td>
                            <td>
                                <a href="{{ route('bautismos.show', $b) }}" class="font-medium text-cafe hover:text-dorado-oscuro hover:underline">
                                    {{ $b->apellido_paterno }} {{ $b->apellido_materno }}, {{ $b->nombres }}
                                </a>
                            </td>
                            <td class="whitespace-nowrap">{{ $b->fecha_bautismo->format('d/m/Y') }}</td>
                            <td class="text-cafe-medio">
                                <span class="block">{{ $b->nombre_padre ?: '—' }}</span>
                                <span class="block">{{ $b->nombre_madre ?: '—' }}</span>
                            </td>
                            <td class="text-center tabular-nums">{{ $b->libro }}</td>
                            <td class="text-center tabular-nums">{{ $b->pagina }}</td>
                            <td class="text-center tabular-nums">{{ $b->acta }}</td>
                            <td>
                                <div class="flex justify-end gap-1.5">
                                    <x-boton :href="route('bautismos.show', $b)" variante="secundario" tamano="chico" icono="ver">Ver</x-boton>
                                    <x-boton :href="route('bautismos.edit', $b)" variante="secundario" tamano="chico" icono="editar">Editar</x-boton>
                                    <x-confirmar :accion="route('bautismos.destroy', $b)" titulo="Enviar a la papelera"
                                        :mensaje="'¿Enviar el registro de «'.$b->nombre_completo.'» a la papelera? Podrá restaurarlo después.'"
                                        texto-confirmar="Enviar a la papelera">
                                        <x-boton tipo="submit" variante="peligro-suave" tamano="chico" icono="papelera">Eliminar</x-boton>
                                    </x-confirmar>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-cafe-claro">
                                @if ($filtros)
                                    No se encontraron bautizados con los filtros aplicados.
                                @else
                                    Todavía no hay bautizados registrados.
                                    <a href="{{ route('bautismos.create') }}" class="font-medium text-dorado-oscuro hover:underline">Registrar el primero</a>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bautismos->hasPages())
            <div class="border-t border-beige px-4 py-3">{{ $bautismos->links() }}</div>
        @endif
    </div>
</x-layouts.app>
