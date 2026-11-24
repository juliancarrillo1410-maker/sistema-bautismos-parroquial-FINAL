<x-layouts.app titulo="Configuración">
    <header class="mb-6">
        <h1 class="text-3xl font-semibold">Configuración</h1>
        <p class="mt-1 text-sm text-cafe-claro">Identidad visual del sistema. Los cambios se aplican de inmediato, sin modificar el código.</p>
    </header>

    <x-alertas />

    <form method="POST" action="{{ route('configuracion.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <x-seccion titulo="Nombres">
            <div class="grid gap-4">
                <x-campo nombre="nombre_parroquia" etiqueta="Nombre de la parroquia" :valor="$configuracion->nombre_parroquia" maxlength="200"
                    ayuda="Aparece en el menú y se propone al registrar un nuevo bautizado." />
                <x-campo nombre="nombre_sistema" etiqueta="Nombre visible del sistema" :valor="$configuracion->nombre_sistema" requerido maxlength="120" />
            </div>
        </x-seccion>

        <x-seccion titulo="Logotipo" descripcion="Imagen PNG, JPG o WEBP de hasta 2 MB.">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <div class="flex size-28 shrink-0 items-center justify-center rounded-lg border border-beige bg-crema">
                    @if ($configuracion->tieneLogo())
                        <img src="{{ route('configuracion.logo') }}?v={{ $configuracion->updated_at?->timestamp }}" alt="Logotipo actual" class="max-h-24 max-w-24 object-contain">
                    @else
                        <span class="px-2 text-center text-xs text-cafe-claro">Sin logotipo</span>
                    @endif
                </div>
                <div class="flex-1 space-y-3">
                    <div>
                        <label for="logo" class="mb-1 block text-sm font-medium">{{ $configuracion->tieneLogo() ? 'Reemplazar logotipo' : 'Subir logotipo' }}</label>
                        <input id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp"
                            class="block w-full text-sm text-cafe-medio file:mr-3 file:rounded-md file:border-0 file:bg-cafe file:px-4 file:py-2 file:text-sm file:font-medium file:text-crema hover:file:bg-cafe-medio">
                        @error('logo')<p class="mt-1 text-sm text-vino">{{ $message }}</p>@enderror
                    </div>
                    @if ($configuracion->tieneLogo())
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="quitar_logo" value="1" class="rounded border-beige-oscuro text-dorado focus:ring-dorado"> Quitar el logotipo actual
                        </label>
                    @endif
                </div>
            </div>
        </x-seccion>

        <div class="flex justify-end">
            <x-boton tipo="submit" icono="correcto">Guardar configuración</x-boton>
        </div>
    </form>
</x-layouts.app>
