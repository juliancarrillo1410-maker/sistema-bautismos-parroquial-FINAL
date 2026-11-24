@if (session('exito'))
    <div class="mb-6 flex items-start gap-3 rounded-md border border-olivo/30 bg-olivo-claro px-4 py-3 text-olivo" role="status">
        <x-icono nombre="correcto" clase="mt-0.5 size-5 shrink-0" />
        <p>{{ session('exito') }}</p>
    </div>
@endif
@if (session('error'))
    <div class="mb-6 flex items-start gap-3 rounded-md border border-vino/30 bg-vino-claro px-4 py-3 text-vino" role="alert">
        <x-icono nombre="advertencia" clase="mt-0.5 size-5 shrink-0" />
        <p>{{ session('error') }}</p>
    </div>
@endif
@if ($errors->any())
    <div class="mb-6 rounded-md border border-vino/30 bg-vino-claro px-4 py-3 text-vino" role="alert">
        <p class="flex items-center gap-2 font-semibold"><x-icono nombre="advertencia" clase="size-5" /> Revise los datos marcados:</p>
        <ul class="mt-2 list-disc space-y-0.5 pl-9 text-sm">
            @foreach ($errors->all() as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    </div>
@endif
