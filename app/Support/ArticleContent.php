<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Article body handling: rich text from the admin editor is sanitised to a
 * small allow-list of tags; older articles stored as plain text are turned
 * into paragraphs.
 */
class ArticleContent
{
    private const ALLOWED_TAGS = [
        'p' => [],
        'br' => [],
        'h2' => [],
        'h3' => [],
        'h4' => [],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'u' => [],
        's' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'blockquote' => [],
        'hr' => [],
        'a' => ['href', 'title'],
        'img' => ['src', 'alt', 'title'],
    ];

    /**
     * Clean editor HTML before saving it.
     */
    public static function sanitize(?string $html): string
    {
        return trim(self::sanitizer()->sanitize((string) $html));
    }

    /**
     * Safe HTML for the public article page.
     */
    public static function render(?string $content): string
    {
        $content = (string) $content;

        return self::isHtml($content) ? self::sanitize($content) : self::paragraphs($content);
    }

    /**
     * HTML to load into the editor (legacy plain text becomes paragraphs).
     */
    public static function forEditor(?string $content): string
    {
        return self::render($content);
    }

    /**
     * Plain-text excerpt length helpers can rely on.
     */
    public static function plainText(?string $content): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(self::render($content)))));
    }

    /**
     * Editor output always contains real tags; legacy plain text may contain
     * stray angle brackets (e.g. "<الثانية>") that must stay text.
     */
    public static function isHtml(string $content): bool
    {
        return (bool) preg_match('/<\/?(p|br|h[1-6]|ul|ol|li|strong|em|b|i|u|s|a|img|blockquote|hr|div|span)\b[^>]*>/i', $content);
    }

    private static function paragraphs(string $text): string
    {
        $blocks = preg_split('/\R{2,}/u', trim($text)) ?: [];

        return collect($blocks)
            ->filter(fn (string $block) => trim($block) !== '')
            ->map(fn (string $block) => '<p>'.nl2br(e(trim($block)), false).'</p>')
            ->implode("\n");
    }

    private static function sanitizer(): HtmlSanitizer
    {
        static $sanitizer = null;

        if ($sanitizer === null) {
            $config = (new HtmlSanitizerConfig)
                ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
                ->allowRelativeLinks()
                ->allowMediaSchemes(['http', 'https'])
                ->allowRelativeMedias()
                ->forceAttribute('a', 'rel', 'noopener noreferrer')
                ->withMaxInputLength(200_000);

            foreach (self::ALLOWED_TAGS as $tag => $attributes) {
                $config = $config->allowElement($tag, $attributes);
            }

            $sanitizer = new HtmlSanitizer($config);
        }

        return $sanitizer;
    }
}
