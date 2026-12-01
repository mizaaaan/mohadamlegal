<?php
declare(strict_types=1);

/**
 * Allow-list HTML sanitizer for article bodies written in the dashboard editor.
 * Removes scripts, event handlers, inline styles and unsafe URLs.
 */
function sanitize_html(string $html): string
{
    $html = trim($html);
    if ($html === '') {
        return '';
    }

    $allowed = [
        'p' => ['class'], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [],
        'h2' => ['id'], 'h3' => ['id'], 'h4' => ['id'],
        'blockquote' => [], 'pre' => ['class', 'spellcheck'], 'code' => [],
        'ul' => [], 'ol' => [], 'li' => ['data-list', 'class'],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height', 'loading'],
        'figure' => [], 'figcaption' => [], 'hr' => [], 'span' => ['class'],
        'sub' => [], 'sup' => [],
    ];
    $allowedClasses = '/^(ql-align-(center|right|justify)|ql-indent-[1-8]|ql-syntax|ql-ui)$/';

    $doc = new DOMDocument('1.0', 'UTF-8');
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();

    $root = $doc->getElementById('__root');
    if (!$root) {
        return '';
    }

    $walk = function (DOMNode $node) use (&$walk, $allowed, $allowedClasses, $doc) {
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);
            if ($child instanceof DOMComment) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($child->tagName);

            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'svg', 'math'], true)) {
                $node->removeChild($child);
                continue;
            }

            if (!isset($allowed[$tag])) {
                // Unwrap unknown tags but keep their text
                $walk($child);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            // Strip attributes not in the allow-list
            for ($a = $child->attributes->length - 1; $a >= 0; $a--) {
                $attr = $child->attributes->item($a);
                $name = strtolower($attr->nodeName);
                if (!in_array($name, $allowed[$tag], true)) {
                    $child->removeAttribute($attr->nodeName);
                    continue;
                }
                $value = trim($attr->nodeValue ?? '');
                if (in_array($name, ['href', 'src'], true) && !is_safe_url($value, $name === 'src')) {
                    $child->removeAttribute($attr->nodeName);
                }
                if ($name === 'class') {
                    $classes = array_filter(preg_split('/\s+/', $value) ?: [], fn ($c) => preg_match($allowedClasses, $c));
                    $classes ? $child->setAttribute('class', implode(' ', $classes)) : $child->removeAttribute('class');
                }
            }

            if ($tag === 'a' && $child->hasAttribute('href')) {
                $href = $child->getAttribute('href');
                if (preg_match('~^https?://~i', $href) && !str_contains($href, (string) parse_url((string) config('base_url'), PHP_URL_HOST))) {
                    $child->setAttribute('target', '_blank');
                    $child->setAttribute('rel', 'noopener noreferrer');
                }
            }
            if ($tag === 'img') {
                if (!$child->hasAttribute('src')) {
                    $node->removeChild($child);
                    continue;
                }
                $child->setAttribute('loading', 'lazy');
            }

            $walk($child);
        }
    };
    $walk($root);

    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim($out);
}

function is_safe_url(string $url, bool $isImage = false): bool
{
    if ($url === '') {
        return false;
    }
    if ($url[0] === '/' && ($url[1] ?? '') !== '/') {
        return true; // site-relative
    }
    if ($url[0] === '#') {
        return !$isImage;
    }
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    if ($isImage) {
        return $scheme === 'https' || $scheme === 'http';
    }
    return in_array($scheme, ['http', 'https', 'mailto', 'tel'], true);
}
