<?php

/*
|--------------------------------------------------------------------------
| Configuración de la plantilla del acta de bautismo
|--------------------------------------------------------------------------
|
| La plantilla 'bautismo' reproduce el formato de certificado entregado por
| la parroquia (Diócesis de Tepic, El Señor de la Misericordia), adaptado del
| certificado de Confirmación a los datos de bautismo que guarda el sistema.
|
| Plantillas disponibles en resources/views/actas/plantillas/:
|   'bautismo'     → formato de la parroquia (predeterminada)
|   'posicionada'  → coloca cada dato en milímetros sobre papel preimpreso
|   'provisional'  → vista de prueba, marcada como no oficial
|
| Un valor null significa "no definido": se respeta el comportamiento por
| defecto del navegador.
|
*/

return [

    'plantilla' => env('ACTA_PLANTILLA', 'bautismo'),

    'papel' => [
        // Media carta (5.5 × 8.5 pulgadas), que coincide con la proporción del
        // formato entregado. Para carta use 'letter'; para medidas exactas '216mm 279mm'.
        'tamano' => '139.7mm 215.9mm',
        'orientacion' => null,
    ],

    // El marco del certificado ya deja su propio margen, por eso la hoja va sin margen.
    // Si la impresora recorta el borde, aumente estos valores (ej. '4mm').
    'margenes' => [
        'superior' => '0',
        'derecho' => '0',
        'inferior' => '0',
        'izquierdo' => '0',
    ],

    'tipografia' => [
        // Solo fuentes instaladas en Windows o incluidas en el sistema (sin internet).
        'familia' => '"Times New Roman", Times, Tinos, "Liberation Serif", serif',
        'tamano_base' => '10.5pt',
        'tamano_titulo' => '16pt',
        'interlineado' => '1.25',
        'color' => '#000000',
    ],

    // Textos e imágenes del formato. Las imágenes son rutas dentro de public/
    // (la carpeta public/actas/ no se sube a GitHub).
    'encabezado' => [
        'titulo' => 'CERTIFICADO DE BAUTISMO',
        'diocesis' => 'DIOCESIS DE TEPIC',
        'parroquia' => 'EL SEÑOR DE LA MISERICORDIA',
        'logo' => 'actas/logo-parroquia.png',
        // Si no existe el archivo anterior, se usa el logotipo cargado en Configuración.
        'usar_logo_configuracion' => true,
        'marca_agua' => 'actas/paloma.png',
        'cita' => '“Todos los que han sido bautizados en Cristo, se han revestido de Cristo”.',
        'cita_referencia' => '(Gálatas 3,27)',
        'sacramento' => 'Recibió el Sacramento del Bautismo',
        'firma' => 'Lo certifica',
        // Para la plantilla 'provisional'.
        'mostrar_logo' => false,
        'lineas' => [],
    ],

    // Imagen de fondo con un formato escaneado (solo plantilla 'posicionada').
    'fondo' => [
        'imagen' => null,
        'imprimir' => false,
        'opacidad' => 0.5,
    ],

    // Posición de cada campo para la plantilla 'posicionada' (en milímetros).
    'campos' => [
        // 'nombre_completo' => ['arriba' => 60, 'izquierda' => 40, 'ancho' => 120, 'tamano' => '13pt', 'alineacion' => 'left'],
    ],

];
