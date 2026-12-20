<?php
declare(strict_types=1);

const OFFICIAL_SITE = 'https://ledger.io';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function localeCatalog(string $domain, ?string $language = null): array
{
    global $locale;
    static $catalogs = [];
    $language ??= $locale;
    return $catalogs[$language][$domain] ??= json_decode(
        file_get_contents(__DIR__ . "/locales/$domain/$language.json"),
        true,
        flags: JSON_THROW_ON_ERROR
    );
}

function t(string $key): string
{
    [$domain, $message] = explode('.', $key, 2);
    return localeCatalog($domain)[$message]
        ?? localeCatalog($domain, 'en')[$message]
        ?? throw new LogicException("Missing translation: $key");
}

function localizedPath(string $template, string $targetLocale): string
{
    $prefix = $targetLocale === 'en' ? '' : '/' . $targetLocale;
    return $template === 'home' ? ($prefix ?: '/') : $prefix . '/' . $template;
}

function languageHref(string $targetLocale): string
{
    global $page;
    $query = $_SERVER['QUERY_STRING'] ?? '';
    return localizedPath($page['template'] ?? 'home', $targetLocale) . ($query === '' ? '' : '?' . $query);
}

/** Localize institutional links and keep service links on the official origin. */
function siteHref(string $href): string
{
    global $locale, $locales, $routes;
    if ($href === OFFICIAL_SITE) {
        $href = '/';
    } elseif (str_starts_with($href, OFFICIAL_SITE . '/')) {
        $href = substr($href, strlen(OFFICIAL_SITE));
    }
    if (str_starts_with($href, '//')) {
        return 'https:' . $href;
    }
    if (!str_starts_with($href, '/')) {
        return $href;
    }
    $end = strcspn($href, '?#');
    $path = rtrim(substr($href, 0, $end), '/');
    $suffix = substr($href, $end);
    [$first, $rest] = array_pad(explode('/', substr($path, 1), 2), 2, '');
    $hasLocale = isset($locales[$first]);
    $slug = $hasLocale ? $rest : ltrim($path, '/');
    $localized = $slug === '' ? localizedPath('home', $locale) : ($locale === 'en' ? '' : '/' . $locale) . '/' . $slug;
    if (isset($routes[$localized])) {
        return $localized . $suffix;
    }
    // Locale-neutral documents and service URLs retain their published address.
    return OFFICIAL_SITE . ($hasLocale ? $localized . $suffix : $href);
}

function asset(string $url): string
{
    static $manifest;
    $manifest ??= json_decode(file_get_contents(__DIR__ . '/assets.json'), true, flags: JSON_THROW_ON_ERROR);
    if (str_starts_with($url, '/assets/')) {
        return $url;
    }
    $url = str_starts_with($url, '/') ? OFFICIAL_SITE . $url : $url;
    return $manifest[$url] ?? $url;
}
