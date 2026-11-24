@props(['columna', 'actual', 'dir'])
@php
    $activa = $actual === $columna;
    $siguiente = $activa && $dir === 'asc' ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['orden' => $columna, 'dir' => $siguiente, 'page' => null]);
@endphp
<a href="{{ $url }}" class="inline-flex items-center gap-1 hover:text-cafe {{ $activa ? 'text-cafe' : '' }}"
   title="Ordenar {{ $siguiente === 'asc' ? 'ascendente' : 'descendente' }}">
    {{ $slot }}
    <x-icono :nombre="$activa ? ($dir === 'asc' ? 'arriba' : 'abajo') : 'ordenar'" clase="size-3.5" />
</a>
