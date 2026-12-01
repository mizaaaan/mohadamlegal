<?php
declare(strict_types=1);

/**
 * Bilingual support (English / Arabic).
 * English lives at "/", Arabic at "/ar/...".
 */

const LANGS = ['en', 'ar'];

function lang(): string
{
    return $GLOBALS['lang'] ?? 'en';
}

function set_lang(string $lang): void
{
    $GLOBALS['lang'] = in_array($lang, LANGS, true) ? $lang : 'en';
}

function is_rtl(): bool
{
    return lang() === 'ar';
}

function dir_attr(): string
{
    return is_rtl() ? 'rtl' : 'ltr';
}

/** Translate a UI string. Falls back to English, then to the key itself. */
function t(string $key, array $replace = [])
{
    static $dict = [];
    foreach ([lang(), 'en'] as $l) {
        if (!isset($dict[$l])) {
            $dict[$l] = require APP . '/lang/' . $l . '.php';
        }
        if (array_key_exists($key, $dict[$l])) {
            $value = $dict[$l][$key];
            if (is_string($value) && $replace) {
                foreach ($replace as $k => $v) {
                    $value = str_replace('{' . $k . '}', (string) $v, $value);
                }
            }
            return $value;
        }
    }
    return $key;
}

/** Localised public URL: lurl('about') -> /about or /ar/about */
function lurl(string $path = '', ?string $lang = null): string
{
    $lang = $lang ?? lang();
    $path = '/' . ltrim($path, '/');
    if ($lang === 'en') {
        return $path;
    }
    return '/' . $lang . ($path === '/' ? '' : $path);
}

function full_lurl(string $path = '', ?string $lang = null): string
{
    return rtrim((string) config('base_url', ''), '/') . lurl($path, $lang);
}

/** URL of the current page in another language (keeps the query string) */
function switch_lang_url(string $target): string
{
    $path = $GLOBALS['current_path'] ?? '/';
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    return lurl($path, $target) . ($qs !== '' ? '?' . $qs : '');
}

/** Pick the Arabic column of a DB row when viewing in Arabic, falling back to English */
function tr(array $row, string $field): string
{
    if (lang() === 'ar' && !empty($row[$field . '_ar'])) {
        return (string) $row[$field . '_ar'];
    }
    return (string) ($row[$field] ?? '');
}

/** True when the Arabic page shows an English fallback for this row */
function is_fallback(array $row, string $field): bool
{
    return lang() === 'ar' && empty($row[$field . '_ar']) && !empty($row[$field]);
}

/** Localised site setting: uses "<key>_ar" in Arabic when available */
function sl(string $key, string $default = ''): string
{
    if (lang() === 'ar') {
        $ar = setting($key . '_ar');
        if ($ar !== '') {
            return $ar;
        }
    }
    return setting($key, $default);
}

/** Localised date */
function ldate(?string $date, string $style = 'long'): string
{
    if (!$date || !($ts = strtotime($date))) {
        return '';
    }
    if (lang() !== 'ar') {
        return date($style === 'short' ? 'j M Y' : 'j F Y', $ts);
    }
    $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    return date('j', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

/** Translate known gallery album / article category names */
function term(?string $name): string
{
    $name = (string) $name;
    if ($name === '' || lang() === 'en') {
        return $name;
    }
    $terms = t('terms');
    return is_array($terms) && isset($terms[$name]) ? $terms[$name] : $name;
}
