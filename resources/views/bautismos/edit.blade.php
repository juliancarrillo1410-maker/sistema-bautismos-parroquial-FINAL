<x-layouts.app titulo="Editar registro">
    <header class="mb-6">
        <a href="{{ route('bautismos.show', $bautismo) }}" class="inline-flex items-center gap-1 text-sm text-cafe-medio hover:text-cafe"><x-icono nombre="volver" clase="size-4" /> Ficha de {{ $bautismo->nombre_completo }}</a>
        <h1 class="mt-2 text-3xl font-semibold">Editar registro</h1>
    </header>
    @include('bautismos._formulario', ['accion' => route('bautismos.update', $bautismo), 'metodo' => 'PUT'])
</x-layouts.app>
