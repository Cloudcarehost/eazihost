<?php

namespace App\Services;

use Illuminate\Support\Str;

class ContentOutlineService
{
    /** @return array{0: string, 1: array<int, array{id: string, text: string, level: int}>} */
    public function build(string $html): array
    {
        // Older editor content sometimes puts an entire section inside one heading.
        // Keep the opening title and render blank-line-separated prose as paragraphs.
        $html = preg_replace_callback('#<h([2-4])([^>]*)>(.*?)</h\1>#is', function (array $match) {
            $parts = preg_split('#(?:<br\s*/?>\s*){2,}#i', $match[3]);
            if (count($parts) < 2) {
                return $match[0];
            }

            $result = '<h'.$match[1].$match[2].'>'.array_shift($parts).'</h'.$match[1].'>';
            foreach ($parts as $part) {
                if (trim(strip_tags($part)) === '') {
                    continue;
                }
                $isTitle = preg_match('#^\s*<(strong|b)\b[^>]*>[^<]+</\1>\s*$#is', $part);
                $tag = $isTitle ? 'h'.$match[1] : 'p';
                $result .= '<'.$tag.'>'.$part.'</'.$tag.'>';
            }

            return $result;
        }, $html) ?? $html;

        $used = [];
        $items = [];

        $html = preg_replace_callback('#<h([2-3])([^>]*)>(.*?)</h\1>#is', function (array $match) use (&$used, &$items) {
            $level = (int) $match[1];
            $attributes = $match[2];
            $text = trim(html_entity_decode(strip_tags($match[3]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($text === '') {
                return $match[0];
            }

            if (preg_match('/\sid=["\']([^"\']+)["\']/i', $attributes, $idMatch)) {
                $id = $idMatch[1];
            } else {
                $base = Str::slug($text) ?: 'section';
                $count = ($used[$base] ?? 0) + 1;
                $used[$base] = $count;
                $id = $count === 1 ? $base : $base.'-'.$count;
                $attributes .= ' id="'.$id.'"';
            }

            $items[] = compact('id', 'text', 'level');
            return '<h'.$level.$attributes.'>'.$match[3].'</h'.$level.'>';
        }, $html) ?? $html;

        return [$html, $items];
    }
}
