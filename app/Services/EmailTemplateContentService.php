<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class EmailTemplateContentService
{
    private HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig())
            ->allowSafeElements()
            ->allowElement('a', ['href', 'title', 'target', 'rel'])
            ->allowElement('p', ['data-text-align'])
            ->allowElement('h2', ['data-text-align'])
            ->allowElement('h3', ['data-text-align'])
            ->allowElement('h4', ['data-text-align'])
            ->allowRelativeLinks()
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->withMaxInputLength(2_000_000);

        $this->sanitizer = new HtmlSanitizer($config);
    }

    public function sanitize(string $html, string $field = 'body_html'): string
    {
        $sanitized = trim($this->sanitizer->sanitize($html));
        $plainText = trim(html_entity_decode(strip_tags($sanitized), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($plainText === '') {
            throw ValidationException::withMessages([
                $field => 'The content field is required.',
            ]);
        }

        return $sanitized;
    }

    public function subject(string $subject): string
    {
        $subject = trim(preg_replace('/\s+/u', ' ', strip_tags($subject)) ?? '');

        if ($subject === '') {
            throw ValidationException::withMessages([
                'subject' => 'The subject field is required.',
            ]);
        }

        return $subject;
    }

    public function toPlainText(string $html): string
    {
        $text = preg_replace('/<br\s*\/?\s*>/i', "\n", $html) ?? $html;
        $text = preg_replace('/<li\b[^>]*>/i', "\u{2022} ", $text) ?? $text;
        $text = preg_replace('/<\/(p|div|h[1-6]|li|tr|blockquote)>/i', "$0\n", $text) ?? $text;
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+\n/u', "\n", $text) ?? $text;
        $text = preg_replace('/\n{3,}/u', "\n\n", $text) ?? $text;

        return trim($text);
    }
}
