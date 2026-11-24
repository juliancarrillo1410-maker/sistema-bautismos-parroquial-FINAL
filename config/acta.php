<?php

/*
|--------------------------------------------------------------------------
| Configuración de la plantilla del acta de bautismo
|--------------------------------------------------------------------------
|
| IMPORTANTE: la parroquia todavía no ha proporcionado su formato oficial.
| Los valores siguientes NO reproducen ningún documento real. Cuando se
| reciba el escaneo o fotografía del acta, se deben ajustar aquí:
|
|  1. 'plantilla'  → cambiar a 'posicionada' (o a una plantilla nueva en
|                    resources/views/actas/plantillas/).
|  2. 'papel'      → tamaño y orientación exactos del formato impreso.
|  3. 'margenes'   → márgenes reales.
|  4. 'fondo'      → imagen del formato escaneado para alinear los campos
|                    en pantalla (por defecto no se imprime).
|  5. 'campos'     → posición en milímetros de cada dato sobre la hoja.
|
| Un valor null significa "no definido": se usa el comportamiento por
| defecto del navegador y no se supone ninguna medida.
|
*/

return [

    // Nombre del archivo en resources/views/actas/plantillas/ (sin .blade.php).
    // 'provisional' = vista de prueba, claramente marcada como no oficial.
    'plantilla' => env('ACTA_PLANTILLA', 'provisional'),

    'papel' => [
        // Ej.: 'letter', 'legal', 'A4' o medidas exactas '216mm 330mm'. null = no definido.
        'tamano' => null,
        // 'portrait' (vertical) o 'landscape' (horizontal). null = no definido.
        'orientacion' => null,
    ],

    // Márgenes de impresión (ej. '15mm'). null = margen por defecto del navegador.
    'margenes' => [
        'superior' => null,
        'derecho' => null,
        'inferior' => null,
        'izquierdo' => null,
    ],

    'tipografia' => [
        // Solo fuentes instaladas en Windows (no se descargan de internet).
        'familia' => 'Georgia, "Times New Roman", serif',
        'tamano_base' => '12pt',
        'tamano_titulo' => '16pt',
        'interlineado' => '1.6',
        'color' => '#1f1a14',
    ],

    // Encabezado y logotipo del acta. El texto del encabezado debe copiarse
    // literalmente del formato oficial; mientras tanto se deja vacío.
    'encabezado' => [
        'mostrar_logo' => false,   // usa el logotipo cargado en Configuración
        'lineas' => [],            // ej. ['Línea 1 del encabezado oficial', 'Línea 2']
    ],

    // Imagen de fondo con el formato escaneado (ruta dentro de public/, p. ej.
    // 'actas/formato-oficial.jpg'). Sirve para colocar los campos encima.
    'fondo' => [
        'imagen' => null,
        'imprimir' => false, // false = solo se ve en pantalla, no en papel
        'opacidad' => 0.5,
    ],

    // Posición de cada campo para la plantilla 'posicionada' (en milímetros,
    // medidos desde la esquina superior izquierda de la hoja).
    // Campos disponibles: nombre_completo, nombres, apellido_paterno,
    // apellido_materno, nombre_padre, nombre_madre, padrinos_texto, fecha,
    // fecha_larga, dia, mes, anio, lugar_bautismo, parroquia, libro, pagina, acta.
    'campos' => [
        // 'nombre_completo' => ['arriba' => 60, 'izquierda' => 40, 'ancho' => 120, 'tamano' => '13pt', 'alineacion' => 'left'],
    ],

];
