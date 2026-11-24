@props(['etiqueta'])
<div {{ $attributes->merge(['class' => 'py-3']) }}>
    <dt class="text-xs font-semibold uppercase tracking-wider text-cafe-claro">{{ $etiqueta }}</dt>
    <dd class="mt-1 text-cafe">
        @if (trim($slot) === '')<span class="text-cafe-claro italic">No registrado</span>@else{{ $slot }}@endif
    </dd>
</div>
