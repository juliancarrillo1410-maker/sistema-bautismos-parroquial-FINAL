<x-layouts.app titulo="Registrar bautizado">
    <header class="mb-6">
        <a href="{{ route('bautismos.index') }}" class="inline-flex items-center gap-1 text-sm text-cafe-medio hover:text-cafe"><x-icono nombre="volver" clase="size-4" /> Bautizados</a>
        <h1 class="mt-2 text-3xl font-semibold">Registrar bautizado</h1>
    </header>
    @include('bautismos._formulario', ['accion' => route('bautismos.store'), 'metodo' => 'POST'])
</x-layouts.app>
