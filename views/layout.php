<?php $isGuidePage = ($page['template'] ?? '') === 'connection-guide'; ?>
<!doctype html>
<html lang="<?= e($locales[$locale]['lang']) ?>" class="<?= $isGuidePage ? 'guide-screen' : 'u8aKQG_variable bbzROW_variable _3RosJW_variable _8KOj_W_variable' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/assets/media/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/media/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/media/favicon-16x16.png">
    <link rel="apple-touch-icon" href="/assets/media/apple-touch-icon.png">
    <title><?= e($page['title'] ?? t('ui.notFound')) ?></title>
    <?php if ($page !== null): ?>
        <meta name="description" content="<?= e($page['description']) ?>">
        <link rel="canonical" href="<?= e(($page['canonicalOrigin'] ?? OFFICIAL_SITE) . $path) ?>">
        <?php foreach ($locales as $code => $language): ?>
            <link rel="alternate" hreflang="<?= e($language['lang']) ?>" href="<?= e(($page['canonicalOrigin'] ?? OFFICIAL_SITE) . localizedPath($page['template'], $code)) ?>">
        <?php endforeach; ?>
        <link rel="alternate" hreflang="x-default" href="<?= e(($page['canonicalOrigin'] ?? OFFICIAL_SITE) . localizedPath($page['template'], 'en')) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/css/149gdonb0_q9e.css">
    <link rel="stylesheet" href="/assets/css/3flvztk58pdjc.css">
    <link rel="stylesheet" href="/assets/navigation.css">
    <link rel="stylesheet" href="/assets/content.css">
    <?php if ($isGuidePage): ?>
        <meta name="theme-color" content="#ffffff">
        <!-- Tipografia da Ledger: HMAlphaMono (display, uppercase) + Inter (corpo). -->
        <link rel="preload" href="/assets/media/HMAlphaMono-Medium.otf" as="font" type="font/otf" crossorigin>
        <style>
            @font-face {
                font-family: HMAlphaMono;
                src: url("/assets/media/HMAlphaMono-Medium.otf") format("opentype");
                font-weight: 400;
                font-style: normal;
                font-display: swap;
            }
            @font-face {
                font-family: Inter;
                src: url("/assets/media/inter-latin.woff2") format("woff2");
                font-weight: 400 700;
                font-style: normal;
                font-display: swap;
            }
        </style>
        <link rel="stylesheet" href="/assets/connection-guide.css">
        <script src="/assets/guide-art.js" defer></script>
    <?php else: ?>
        <script src="/assets/navigation.js" defer></script>
        <script src="/assets/content.js" defer></script>
    <?php endif; ?>
    <?php if (($page['template'] ?? '') === 'home'): ?>
        <link rel="stylesheet" href="/assets/home-motion.css">
        <script src="/assets/home-motion.js" defer></script>
    <?php endif; ?>
</head>
<body data-unmute="<?= e(t('ui.unmute')) ?>" data-mute="<?= e(t('ui.mute')) ?>">
<div data-shopping-assistant-shift="true">
    <?php require __DIR__ . '/wordmark.php'; ?>
    <?php require __DIR__ . ($isGuidePage ? '/guide-header.php' : '/header.php'); ?>
    <?php if ($page !== null): ?>
        <?php require __DIR__ . '/pages/' . $page['template'] . '.php'; ?>
    <?php else: ?>
        <main id="main-content" tabindex="-1" class="mx-auto max-w-laptop px-6 py-16">
            <h1 class="text-4xl font-bold"><?= e(t('ui.notFound')) ?></h1>
            <p class="mt-4"><a href="<?= e(localizedPath('home', $locale)) ?>" class="underline"><?= e(t('ui.backHome')) ?></a></p>
        </main>
    <?php endif; ?>
    <?php if (!$isGuidePage) require __DIR__ . '/footer.php'; ?>
</div>
</body>
</html>
