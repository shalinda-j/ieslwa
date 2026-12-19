<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

final class RichTextSanitizer
{
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
        'th' => ['colspan', 'rowspan'],
        'td' => ['colspan', 'rowspan'],
        '*' => ['class'],
    ];

    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code',
        'a', 'img', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'hr', 'span', 'div', 'figure', 'figcaption', 'sup', 'sub',
    ];

    private const DROP_WITH_CONTENTS = [
        'script', 'style', 'template', 'iframe', 'object', 'embed', 'svg',
        'math', 'form', 'input', 'button', 'textarea', 'select', 'option',
        'meta', 'link', 'base', 'noscript',
    ];

    public static function clean(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        if (! class_exists(DOMDocument::class)) {
            return htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="rich-text-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        $root = $document->getElementById('rich-text-root');
        if (! $root) {
            return htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        self::sanitizeChildren($root);

        $clean = '';
        foreach ($root->childNodes as $child) {
            $clean .= $document->saveHTML($child);
        }

        return $clean;
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);
            if (in_array($tag, self::DROP_WITH_CONTENTS, true)) {
                $node->parentNode?->removeChild($node);

                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                self::sanitizeChildren($node);
                self::unwrap($node);

                continue;
            }

            self::sanitizeAttributes($node, $tag);
            self::sanitizeChildren($node);
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowed = array_merge(
            self::ALLOWED_ATTRIBUTES['*'],
            self::ALLOWED_ATTRIBUTES[$tag] ?? []
        );

        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = strtolower($attribute->name);
            if (! in_array($name, $allowed, true)) {
                $element->removeAttribute($attribute->name);
            }
        }

        if ($element->hasAttribute('class')) {
            $classes = preg_replace('/[^A-Za-z0-9_:\/\- ]/', '', $element->getAttribute('class'));
            $element->setAttribute('class', trim((string) $classes));
        }

        if ($tag === 'a') {
            if (! self::isSafeUrl($element->getAttribute('href'), ['http', 'https', 'mailto', 'tel'])) {
                $element->removeAttribute('href');
            }

            $target = $element->getAttribute('target');
            if (! in_array($target, ['', '_self', '_blank'], true)) {
                $element->removeAttribute('target');
            }

            if ($target === '_blank') {
                $element->setAttribute('rel', 'noopener noreferrer');
            } elseif ($element->hasAttribute('rel')) {
                $element->removeAttribute('rel');
            }
        }

        if ($tag === 'img') {
            if (! self::isSafeUrl($element->getAttribute('src'), ['http', 'https'])) {
                $element->removeAttribute('src');
            }
            if (! in_array($element->getAttribute('loading'), ['', 'lazy', 'eager'], true)) {
                $element->removeAttribute('loading');
            }
        }

        foreach (['width', 'height', 'colspan', 'rowspan'] as $numeric) {
            if ($element->hasAttribute($numeric) && ! preg_match('/^[1-9][0-9]{0,3}$/', $element->getAttribute($numeric))) {
                $element->removeAttribute($numeric);
            }
        }
    }

    private static function isSafeUrl(string $url, array $allowedSchemes): bool
    {
        $decoded = html_entity_decode(trim($url), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = preg_replace('/[\x00-\x20\x7F]+/u', '', $decoded) ?? '';

        if ($normalized === '') {
            return false;
        }

        if (str_starts_with($normalized, '#') || str_starts_with($normalized, '?')) {
            return true;
        }

        if (str_starts_with($normalized, '/') && ! str_starts_with($normalized, '//')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($normalized, PHP_URL_SCHEME));

        return in_array($scheme, $allowedSchemes, true);
    }

    private static function unwrap(DOMElement $element): void
    {
        $parent = $element->parentNode;
        if (! $parent) {
            return;
        }

        while ($element->firstChild) {
            $parent->insertBefore($element->firstChild, $element);
        }
        $parent->removeChild($element);
    }
}
