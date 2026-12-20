<?php
declare(strict_types=1);

$routes = [];
foreach (localeCatalog('metadata') as $template => $metadata) {
    $routes[localizedPath($template, $locale)] = ['template' => $template] + $metadata;
}
$routes[localizedPath('connection-guide', $locale)] = [
    'template' => 'connection-guide',
    'title' => t('guide.title') . ' | Ledger',
    'heading' => t('guide.title'),
    'description' => t('guide.intro'),
    'canonicalOrigin' => '',
];
return $routes;
