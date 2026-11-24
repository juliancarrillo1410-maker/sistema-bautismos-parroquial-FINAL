<?php

namespace App\Support;

/**
 * Traduce config/acta.php a reglas CSS (@page, tipografía, tamaño de hoja).
 * Si un valor no está definido, no se genera la regla correspondiente y se
 * respeta el comportamiento por defecto del navegador.
 */
class EstiloActa
{
    /** Medidas en milímetros de los tamaños de papel con nombre (ancho × alto, vertical). */
    private const PAPELES = [
        'letter' => [215.9, 279.4],
        'legal' => [215.9, 355.6],
        'a4' => [210, 297],
        'a5' => [148, 210],
    ];

    /** Devuelve [ancho, alto] en mm si el tamaño de papel se conoce, o null. */
    public static function dimensiones(array $config): ?array
    {
        $tamano = $config['papel']['tamano'] ?? null;
        if (! $tamano) {
            return null;
        }

        if (preg_match('/^\s*([\d.]+)mm\s+([\d.]+)mm\s*$/', $tamano, $m)) {
            $medidas = [(float) $m[1], (float) $m[2]];
        } else {
            $medidas = self::PAPELES[strtolower($tamano)] ?? null;
        }

        if ($medidas && ($config['papel']['orientacion'] ?? null) === 'landscape') {
            $medidas = [$medidas[1], $medidas[0]];
        }

        return $medidas;
    }

    public static function css(array $config): string
    {
        $limpiar = fn ($v) => preg_replace('/[^\w\s.,%#"\'()-]/u', '', (string) $v);
        $reglas = [];

        $page = [];
        if ($tamano = $config['papel']['tamano'] ?? null) {
            $page[] = 'size: '.$limpiar($tamano).(($o = $config['papel']['orientacion'] ?? null) ? ' '.$limpiar($o) : '');
        } elseif ($o = $config['papel']['orientacion'] ?? null) {
            $page[] = 'size: '.$limpiar($o);
        }
        $margenes = $config['margenes'] ?? [];
        if (array_filter($margenes, fn ($m) => $m !== null && $m !== '')) {
            $page[] = 'margin: '.implode(' ', array_map(fn ($k) => $limpiar($margenes[$k] ?? '0') ?: '0', ['superior', 'derecho', 'inferior', 'izquierdo']));
        }
        if ($page) {
            $reglas[] = '@page { '.implode('; ', $page).'; }';
        }

        $t = $config['tipografia'] ?? [];
        $variables = array_filter([
            '--acta-fuente' => $t['familia'] ?? null,
            '--acta-tamano' => $t['tamano_base'] ?? null,
            '--acta-tamano-titulo' => $t['tamano_titulo'] ?? null,
            '--acta-interlineado' => $t['interlineado'] ?? null,
            '--acta-color' => $t['color'] ?? null,
        ]);
        if ($dim = self::dimensiones($config)) {
            $variables['--acta-ancho'] = $dim[0].'mm';
            $variables['--acta-alto'] = $dim[1].'mm';
        }
        if ($variables) {
            $reglas[] = ':root { '.implode(' ', array_map(fn ($k, $v) => "$k: ".$limpiar($v).';', array_keys($variables), $variables)).' }';
        }

        return implode("\n", $reglas);
    }
}
