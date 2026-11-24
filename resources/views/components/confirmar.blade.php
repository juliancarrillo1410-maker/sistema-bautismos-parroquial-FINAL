{{-- Formulario para una acción destructiva. El JavaScript muestra un diálogo de confirmación antes de enviarlo. --}}
@props(['accion', 'metodo' => 'DELETE', 'mensaje', 'titulo' => '¿Está seguro?', 'textoConfirmar' => 'Confirmar', 'peligro' => true])
<form method="POST" action="{{ $accion }}" class="inline"
      data-confirmar="{{ $mensaje }}" data-confirmar-titulo="{{ $titulo }}"
      data-confirmar-boton="{{ $textoConfirmar }}" data-confirmar-peligro="{{ $peligro ? '1' : '0' }}">
    @csrf
    @method($metodo)
    {{ $slot }}
</form>
