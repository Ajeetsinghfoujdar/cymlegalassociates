<?php

namespace App\Support;

class RichHtml
{
    private const ALLOWED_TAGS = '<p><br><h1><h2><h3><h4><strong><b><em><i><u><s><ul><ol><li><blockquote><a><table><thead><tbody><tr><th><td><hr>';

    public static function render(?string $content): string
    {
        $text = trim((string) $content);
        if ($text === '') {
            return '';
        }

        // Plain-text fallback for existing records without HTML tags
        if (! str_contains($text, '<')) {
            return nl2br(e($text));
        }

        $clean = strip_tags($text, self::ALLOWED_TAGS);
        // Strip inline event handlers and javascript: hrefs
        $clean = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/i', '', $clean) ?? $clean;
        $clean = preg_replace('/href\s*=\s*(["\'])\s*javascript:.*?\1/i', 'href="#"', $clean) ?? $clean;

        return $clean;
    }
}
