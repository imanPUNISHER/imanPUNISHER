<?php

namespace App\Support;

class PlainText
{
    public static function toHtml(?string $text): string
    {
        $text = trim((string) $text);
        if ($text === '') {
            return '';
        }

        $html = '';
        $blocks = preg_split("/(?:\r\n|\n){2,}/", $text) ?: [];

        foreach ($blocks as $block) {
            $lines = array_values(array_filter(
                array_map('trim', preg_split("/\r\n|\n/", $block) ?: []),
                fn (string $line) => $line !== ''
            ));

            if ($lines === []) {
                continue;
            }

            if (count($lines) === 1 && str_starts_with($lines[0], '## ')) {
                $html .= '<h2>'.e(mb_substr($lines[0], 3)).'</h2>';

                continue;
            }

            $isList = true;
            foreach ($lines as $line) {
                if (! str_starts_with($line, '- ')) {
                    $isList = false;
                    break;
                }
            }

            if ($isList) {
                $html .= '<ul>';
                foreach ($lines as $line) {
                    $html .= '<li>'.e(mb_substr($line, 2)).'</li>';
                }
                $html .= '</ul>';

                continue;
            }

            $html .= '<p>'.nl2br(e(implode("\n", $lines)), false).'</p>';
        }

        return $html;
    }
}
