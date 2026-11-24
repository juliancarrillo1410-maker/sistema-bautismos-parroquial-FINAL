@props(['titulo', 'descripcion' => null, 'numero' => null])
<section {{ $attributes->merge(['class' => 'tarjeta p-6']) }}>
    <header class="mb-5 flex items-start gap-3 border-b border-beige pb-3">
        @if ($numero)
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-dorado-claro font-serif text-sm font-semibold text-dorado-oscuro">{{ $numero }}</span>
        @endif
        <div>
            <h2 class="text-lg font-semibold text-cafe">{{ $titulo }}</h2>
            @if ($descripcion)<p class="text-sm text-cafe-claro">{{ $descripcion }}</p>@endif
        </div>
    </header>
    {{ $slot }}
</section>
