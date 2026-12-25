<?php

namespace App\Services;

class PublicPagePresentationService
{
    public function prepare(string $html): string
    {
        $html = $this->normalizePublicBrand($html);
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

    /**
     * Normalize any remaining rendered brand copy inside <main> while leaving scripts, URLs, and asset paths intact.
     */
    private function normalizePublicBrand(string $html): string
    {
        $stashed = [];
        $protected = preg_replace_callback(
            '~<(script|style)\b[^>]*>.*?</\1\s*>|\b(?:href|src|action)\s*=\s*([\'"]).*?\2|https?://(?:clients\.cloudcarehost\.com|(?:www\.)?(?:instagram|facebook|linkedin)\.com)[^\s"\'<>]*|(?:/?images/|why-choose-)[^\s"\'<>]*~is',
            function (array $m) use (&$stashed): string {
                $stashed[] = $m[0];

                return '__EH_MAIN_HOLD_'.(count($stashed) - 1).'__';
            },
            $html
        );

        $normalized = preg_replace(
            ['~\bCLOUD\s*CARE\s*HOST\b~', '~\bcloud\s*care\s*host\b~i', '~\bcloudcarehost\.com\b~i'],
            ['EAZIHOST', 'EaziHost', 'eazihost.com'],
            $protected ?? $html
        );

        foreach ($stashed as $index => $original) {
            $normalized = str_replace('__EH_MAIN_HOLD_'.$index.'__', $original, (string) $normalized);
        }

        return (string) $normalized;
    }
}
