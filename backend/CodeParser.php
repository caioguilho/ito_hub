<?php
/**
 * CodeParser.php
 * Extrai blocos de código (```lang ... ```) e retorna uma lista.
 */

class CodeParser {
    /**
     * @param string $text
     * @return array<int, array{lang:string,codigo:string}>
     */
    public static function extractCodeBlocks(string $text): array {
        $text = (string)$text;
        if (trim($text) === '') return [];

        $blocks = [];

        // ```lang\n...```
        $pattern = '/```\s*([a-zA-Z0-9_+-]*)\s*\n(.*?)```/s';
        if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $lang = trim((string)($m[1] ?? ''));
                $codigo = (string)($m[2] ?? '');
                $codigo = trim($codigo);
                if ($codigo !== '') {
                    $blocks[] = ['lang' => $lang !== '' ? $lang : 'code', 'codigo' => $codigo];
                }
            }
        }

        return $blocks;
    }

    /**
     * Heurística: tenta achar um “tema” a partir do texto.
     */
    public static function guessTheme(string $text): string {
        $t = mb_strtolower($text, 'UTF-8');

        $map = [
            'arduino' => ['arduino', 'blink', 'led', 'servo'],
            'esp32' => ['esp32', 'wifi', 'bluetooth'],
            'rpi' => ['raspberry', 'rpi', 'gpio'],
            'mqtt' => ['mqtt'],
            'dht11' => ['dht11', 'dht'],
            'hc-sr04' => ['hc-sr04', 'ultrasonic', 'distancia', 'distância'],
            'pid' => ['pid'],
            'ros' => ['ros', 'ros2'],
        ];

        foreach ($map as $theme => $needles) {
            foreach ($needles as $n) {
                if (mb_strpos($t, $n, 0, 'UTF-8') !== false) {
                    return $theme;
                }
            }
        }

        return 'geral';
    }
}

