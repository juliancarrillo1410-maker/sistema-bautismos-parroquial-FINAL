<x-layouts.app titulo="Papelera">
    <header class="mb-6">
        <h1 class="text-3xl font-semibold">Papelera</h1>
        <p class="mt-1 max-w-3xl text-sm text-cafe-claro">Los registros eliminados se conservan aquí indefinidamente, junto con sus padrinos. Puede restaurarlos o eliminarlos de forma definitiva.</p>
    </header>

    <x-alertas />

    <form method="GET" action="{{ route('papelera.index') }}" class="mb-6 flex max-w-xl gap-3" role="search" autocomplete="off">
        <label for="p-q" class="sr-only">Buscar en la papelera</label>
        <input id="p-q" name="q" type="search" value="{{ $q }}" placeholder="Buscar por nombre en la papelera" class="campo-input">
        <x-boton tipo="submit" variante="secundario" icono="buscar">Buscar</x-boton>
    </form>

    <div class="tarjeta overflow-hidden">
        <div class="overflow-x-auto">
            <table class="tabla w-full min-w-[820px] text-sm">
                <thead class="border-b border-beige bg-crema">
                    <tr>
                        <th>Bautizado</th><th>Fecha de bautismo</th><th class="text-center">Libro / pág. / acta</th><th>Eliminado el</th><th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige">
                    @forelse ($bautismos as $b)
                        <tr class="hover:bg-crema/60">
                            <td><a href="{{ route('bautismos.show', $b) }}" class="font-medium hover:text-dorado-oscuro hover:underline">{{ $b->nombre_completo }}</a></td>
                            <td>{{ $b->fecha_bautismo->format('d/m/Y') }}</td>
                            <td class="text-center tabular-nums">{{ $b->libro }} / {{ $b->pagina }} / {{ $b->acta }}</td>
                            <td class="text-cafe-medio">{{ $b->deleted_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="flex justify-end gap-1.5">
                                    <x-confirmar :accion="route('papelera.restaurar', $b)" metodo="PATCH" titulo="Restaurar registro" :peligro="false"
                                        :mensaje="'¿Restaurar el registro de «'.$b->nombre_completo.'»? Volverá a aparecer en la lista de bautizados.'" texto-confirmar="Restaurar">
                                        <x-boton tipo="submit" variante="secundario" tamano="chico" icono="restaurar">Restaurar</x-boton>
                                    </x-confirmar>
                                    <x-confirmar :accion="route('papelera.destruir', $b)" titulo="Eliminar definitivamente"
                                        :mensaje="'Se borrará para siempre el registro de «'.$b->nombre_completo.'» y sus padrinos. Esta acción NO se puede deshacer.'"
                                        texto-confirmar="Eliminar definitivamente">
                                        <x-boton tipo="submit" variante="peligro" tamano="chico" icono="papelera">Eliminar definitivamente</x-boton>
                                    </x-confirmar>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-12 text-center text-cafe-claro">{{ $q ? 'No hay registros en la papelera que coincidan con la búsqueda.' : 'La papelera está vacía.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bautismos->hasPages())
            <div class="border-t border-beige px-4 py-3">{{ $bautismos->links() }}</div>
        @endif
    </div>
</x-layouts.app>
