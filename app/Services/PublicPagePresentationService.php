<?php

namespace App\Services;

class PublicPagePresentationService
{
    public function prepare(string $html): string
    {
        $depth = 0;
        $heroSeen = str_contains($html, 'article-hero');
        $inHero = false;
        $heroTitleSeen = false;

        // Annotate only outer sections and leave original HTML/scripts intact.
        return preg_replace_callback(
            '~<!--.*?-->|<script\b[^>]*>.*?</script\s*>|<style\b[^>]*>.*?</style\s*>|</?section\b[^>]*>|<h[12]\b[^>]*>~is',
            function (array $match) use (&$depth, &$heroSeen, &$inHero, &$heroTitleSeen) {
                $tag = $match[0];
                if (str_starts_with($tag, '<!--') || preg_match('~^<(script|style)\b~i', $tag)) {
                    return $tag;
                }
                if (preg_match('~^<h[12]\b~i', $tag)) {
                    if (! $inHero || $heroTitleSeen || str_contains($tag, 'inline-flex')) {
                        return $tag;
                    }
                    $heroTitleSeen = true;
                    return $this->addClass($tag, 'cch-hero-title');
                }
                if (str_starts_with(strtolower($tag), '</section')) {
                    $depth = max(0, $depth - 1);
                    if ($depth === 0) { $inHero = false; }
                    return $tag;
                }
                if ($depth++ !== 0) {
                    return $tag;
                }

                $inHero = ! $heroSeen;
                $class = $heroSeen ? 'cch-page-section' : 'cch-page-hero';
                $heroSeen = true;
                return $this->addClass($tag, $class);
            }, $html
        ) ?? $html;
    }
    private function addClass(string $tag, string $class): string
    {
        if (preg_match('~\sclass\s*=\s*([\'"])(.*?)\1~is', $tag)) {
            return preg_replace_callback('~\sclass\s*=\s*([\'"])(.*?)\1~is',
                fn (array $attr) => ' class='.$attr[1].$attr[2].' '.$class.$attr[1], $tag, 1);
        }
        return substr($tag, 0, -1).' class="'.$class.'">';
    }
}
