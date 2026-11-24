<x-layouts.app titulo="Inicio">
    <header class="mb-8">
        <p class="text-sm font-medium tracking-wide text-dorado-oscuro uppercase">Inicio</p>
        <h1 class="mt-1 text-3xl font-semibold text-cafe">{{ \App\Models\Configuracion::actual()->nombre_parroquia ?: 'Registro parroquial de bautismos' }}</h1>
    </header>

    <x-alertas />

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Total de bautizados --}}
        <section class="tarjeta relative overflow-hidden p-6">
            <div class="absolute inset-x-0 top-0 h-1 bg-dorado"></div>
            <p class="text-sm font-medium text-cafe-medio">Total de bautizados registrados</p>
            <p class="mt-3 font-serif text-5xl font-semibold text-cafe" data-total-bautizados>{{ number_format($total) }}</p>
            <a href="{{ route('bautismos.index') }}" class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-dorado-oscuro hover:underline">
                Ver todos los registros →
            </a>
        </section>

        {{-- Buscador rápido --}}
        <section class="tarjeta p-6 lg:col-span-2">
            <h2 class="text-lg font-semibold text-cafe">Buscar un bautizado</h2>
            <p class="text-sm text-cafe-claro">Escriba el nombre o los apellidos; seleccione un resultado para abrir su ficha.</p>
            <form action="{{ route('bautismos.index') }}" method="GET" class="mt-4" role="search">
                <div class="relative" data-buscador-rapido data-url="{{ route('bautismos.buscar') }}">
                    <label for="busqueda-rapida" class="sr-only">Nombre del bautizado</label>
                    <x-icono nombre="buscar" clase="pointer-events-none absolute top-3 left-3 size-5 text-cafe-claro" />
                    <input id="busqueda-rapida" name="q" type="search" autocomplete="off" placeholder="Ej. María López"
                        class="campo-input py-2.5 pl-10 text-base" aria-autocomplete="list" aria-controls="resultados-rapidos">
                    <div id="resultados-rapidos" data-resultados hidden role="listbox"
                         class="absolute inset-x-0 top-full z-20 mt-1 max-h-80 overflow-y-auto rounded-md border border-beige bg-blanco shadow-lg"></div>
                </div>
                <p class="mt-2 text-xs text-cafe-claro">Pulse <kbd class="rounded border border-beige px-1">Enter</kbd> para ver todos los resultados en la tabla.</p>
            </form>
        </section>
    </div>

    {{-- Registro rápido --}}
    <section class="tarjeta mt-6 flex flex-col items-start justify-between gap-4 p-6 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-lg font-semibold text-cafe">Registrar un nuevo bautizado</h2>
            <p class="text-sm text-cafe-claro">Capture los datos del bautizado, sus padres, padrinos y la referencia del libro parroquial.</p>
        </div>
        <x-boton :href="route('bautismos.create')" variante="dorado" icono="mas" tamano="grande">Registrar bautizado</x-boton>
    </section>
</x-layouts.app>
