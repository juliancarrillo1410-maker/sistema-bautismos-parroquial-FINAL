@props(['titulo' => null])
@php
    $configuracion = \App\Models\Configuracion::actual();
    $menu = [
        ['ruta' => 'dashboard', 'activo' => 'dashboard', 'icono' => 'inicio', 'texto' => 'Inicio'],
        ['ruta' => 'bautismos.index', 'activo' => ['bautismos.index', 'bautismos.show', 'bautismos.edit'], 'icono' => 'personas', 'texto' => 'Bautizados'],
        ['ruta' => 'bautismos.create', 'activo' => 'bautismos.create', 'icono' => 'registrar', 'texto' => 'Registrar bautizado'],
        ['ruta' => 'papelera.index', 'activo' => 'papelera.*', 'icono' => 'papelera', 'texto' => 'Papelera'],
        ['ruta' => 'configuracion.edit', 'activo' => 'configuracion.*', 'icono' => 'ajustes', 'texto' => 'Configuración'],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $titulo ? $titulo.' · ' : '' }}{{ $configuracion->nombre_sistema }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    {{-- Barra superior solo en pantallas pequeñas --}}
    <div class="sticky top-0 z-30 flex items-center justify-between border-b border-beige bg-blanco px-4 py-3 lg:hidden">
        <span class="font-serif font-semibold text-cafe">{{ $configuracion->nombre_sistema }}</span>
        <button type="button" data-menu-abrir class="rounded-md p-2 text-cafe hover:bg-beige" aria-label="Abrir menú" aria-controls="menu-lateral">
            <x-icono nombre="menu" clase="size-6" />
        </button>
    </div>

    <div data-menu-fondo hidden class="fixed inset-0 z-30 bg-cafe/40 lg:hidden"></div>

    {{-- Menú lateral --}}
    <aside id="menu-lateral" data-menu
        class="fixed inset-y-0 left-0 z-40 flex w-68 -translate-x-full flex-col border-r border-beige-oscuro/60 bg-cafe text-crema transition-transform lg:translate-x-0">
        <div class="flex items-center gap-3 border-b border-white/10 px-5 py-6">
            @if ($configuracion->tieneLogo())
                <img src="{{ route('configuracion.logo') }}" alt="Logotipo" class="size-12 shrink-0 rounded-md bg-blanco object-contain p-1">
            @else
                <span class="flex size-12 shrink-0 items-center justify-center rounded-md border border-dorado/50 text-dorado-claro">
                    <x-icono nombre="cruz" clase="size-7" />
                </span>
            @endif
            <div class="min-w-0">
                <p class="font-serif text-base leading-tight font-semibold">{{ $configuracion->nombre_sistema }}</p>
                @if ($configuracion->nombre_parroquia)
                    <p class="mt-0.5 truncate text-xs text-dorado-claro/80" title="{{ $configuracion->nombre_parroquia }}">{{ $configuracion->nombre_parroquia }}</p>
                @endif
            </div>
            <button type="button" data-menu-cerrar class="ml-auto rounded-md p-1 text-crema/70 hover:text-crema lg:hidden" aria-label="Cerrar menú">
                <x-icono nombre="cerrar" />
            </button>
        </div>

        <nav class="flex-1 space-y-1 px-3 py-5" aria-label="Menú principal">
            @foreach ($menu as $item)
                @php $activo = request()->routeIs(...(array) $item['activo']); @endphp
                <a href="{{ route($item['ruta']) }}"
                   @class([
                       'flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition-colors',
                       'bg-crema/10 text-white font-semibold shadow-[inset_3px_0_0_var(--color-dorado)]' => $activo,
                       'text-crema/80 hover:bg-white/5 hover:text-white' => ! $activo,
                   ])
                   @if ($activo) aria-current="page" @endif>
                    <x-icono :nombre="$item['icono']" />
                    {{ $item['texto'] }}
                </a>
            @endforeach
        </nav>

        <p class="border-t border-white/10 px-5 py-4 text-xs text-crema/50">Uso exclusivo en esta computadora</p>
    </aside>

    <main class="lg:pl-68">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-10">
            {{ $slot }}
        </div>
    </main>

    {{-- Diálogo de confirmación para acciones destructivas --}}
    <dialog id="dialogo-confirmar" class="m-auto w-full max-w-md rounded-lg border border-beige bg-blanco p-0 text-cafe shadow-xl backdrop:bg-cafe/50">
        <div class="p-6">
            <div class="flex items-start gap-4">
                <span data-dialogo-icono class="flex size-10 shrink-0 items-center justify-center rounded-full bg-vino-claro text-vino">
                    <x-icono nombre="advertencia" clase="size-6" />
                </span>
                <div>
                    <h2 data-dialogo-titulo class="font-serif text-lg font-semibold"></h2>
                    <p data-dialogo-mensaje class="mt-2 text-sm text-cafe-medio"></p>
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-3 rounded-b-lg border-t border-beige bg-crema px-6 py-4">
            <x-boton variante="secundario" data-dialogo-cancelar>Cancelar</x-boton>
            <x-boton variante="peligro" data-dialogo-aceptar>Confirmar</x-boton>
        </div>
    </dialog>
</body>
</html>
