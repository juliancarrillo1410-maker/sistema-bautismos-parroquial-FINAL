<x-layouts.app :titulo="$bautismo->nombre_completo">
    <header class="mb-6 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <a href="{{ $bautismo->trashed() ? route('papelera.index') : route('bautismos.index') }}" class="inline-flex items-center gap-1 text-sm text-cafe-medio hover:text-cafe">
                <x-icono nombre="volver" clase="size-4" /> {{ $bautismo->trashed() ? 'Papelera' : 'Bautizados' }}
            </a>
            <p class="mt-2 text-sm font-medium tracking-wide text-dorado-oscuro uppercase">Ficha del bautizado</p>
            <h1 class="text-3xl font-semibold">{{ $bautismo->nombre_completo }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($bautismo->trashed())
                <x-confirmar :accion="route('papelera.restaurar', $bautismo)" metodo="PATCH" titulo="Restaurar registro" :peligro="false"
                    :mensaje="'¿Restaurar el registro de «'.$bautismo->nombre_completo.'»?'" texto-confirmar="Restaurar">
                    <x-boton tipo="submit" icono="restaurar">Restaurar</x-boton>
                </x-confirmar>
            @else
                <x-boton :href="route('bautismos.acta', $bautismo)" variante="dorado" icono="documento">GENERAR ACTA</x-boton>
                <x-boton :href="route('bautismos.edit', $bautismo)" variante="secundario" icono="editar">Editar</x-boton>
                <x-confirmar :accion="route('bautismos.destroy', $bautismo)" titulo="Enviar a la papelera"
                    :mensaje="'¿Enviar el registro de «'.$bautismo->nombre_completo.'» a la papelera? Podrá restaurarlo después.'"
                    texto-confirmar="Enviar a la papelera">
                    <x-boton tipo="submit" variante="peligro-suave" icono="papelera">Eliminar</x-boton>
                </x-confirmar>
            @endif
        </div>
    </header>

    @if ($bautismo->trashed())
        <div class="mb-6 flex items-start gap-3 rounded-md border border-beige-oscuro bg-beige px-4 py-3 text-cafe" role="status">
            <x-icono nombre="papelera" clase="mt-0.5 size-5 shrink-0" />
            <p>Este registro está en la papelera desde el {{ $bautismo->deleted_at->format('d/m/Y H:i') }}. Restáurelo para editarlo o generar su acta.</p>
        </div>
    @endif

    <x-alertas />

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-seccion titulo="Datos del bautizado">
                <dl class="grid gap-x-6 sm:grid-cols-3">
                    <x-dato etiqueta="Nombre(s)">{{ $bautismo->nombres }}</x-dato>
                    <x-dato etiqueta="Apellido paterno">{{ $bautismo->apellido_paterno }}</x-dato>
                    <x-dato etiqueta="Apellido materno">{{ $bautismo->apellido_materno }}</x-dato>
                </dl>
            </x-seccion>

            <x-seccion titulo="Padres">
                <dl class="grid gap-x-6 sm:grid-cols-2">
                    <x-dato etiqueta="Padre">{{ $bautismo->nombre_padre }}</x-dato>
                    <x-dato etiqueta="Madre">{{ $bautismo->nombre_madre }}</x-dato>
                </dl>
            </x-seccion>

            <x-seccion titulo="Padrinos">
                @if ($bautismo->padrinos->isEmpty())
                    <p class="text-cafe-claro italic">No se registraron padrinos.</p>
                @else
                    <ol class="divide-y divide-beige">
                        @foreach ($bautismo->padrinos as $padrino)
                            <li class="flex items-center gap-3 py-2.5">
                                <span class="flex size-6 items-center justify-center rounded-full bg-crema text-xs font-semibold text-cafe-medio">{{ $loop->iteration }}</span>
                                {{ $padrino->nombre_completo }}
                            </li>
                        @endforeach
                    </ol>
                @endif
            </x-seccion>
        </div>

        <div class="space-y-6">
            <x-seccion titulo="Bautismo">
                <dl class="divide-y divide-beige">
                    <x-dato etiqueta="Fecha">{{ $bautismo->fecha_bautismo->locale('es')->translatedFormat('j \d\e F \d\e Y') }}</x-dato>
                    <x-dato etiqueta="Sacerdote">{{ $bautismo->sacerdote }}</x-dato>
                    <x-dato etiqueta="Lugar">{{ $bautismo->lugar_bautismo }}</x-dato>
                    <x-dato etiqueta="Parroquia">{{ $bautismo->parroquia }}</x-dato>
                </dl>
            </x-seccion>
            <x-seccion titulo="Libro parroquial">
                <dl class="grid grid-cols-3 text-center">
                    <x-dato etiqueta="Libro"><span class="font-serif text-2xl">{{ $bautismo->libro }}</span></x-dato>
                    <x-dato etiqueta="Página"><span class="font-serif text-2xl">{{ $bautismo->pagina }}</span></x-dato>
                    <x-dato etiqueta="Acta"><span class="font-serif text-2xl">{{ $bautismo->acta }}</span></x-dato>
                </dl>
            </x-seccion>
            <p class="text-xs text-cafe-claro">Registrado el {{ $bautismo->created_at->format('d/m/Y H:i') }}@if ($bautismo->updated_at->ne($bautismo->created_at)) · última modificación {{ $bautismo->updated_at->format('d/m/Y H:i') }}@endif</p>
        </div>
    </div>
</x-layouts.app>
