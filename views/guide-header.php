<header class="guide-bar">
    <a href="<?= e(localizedPath('home', $locale)) ?>" aria-label="<?= e(t('shell.nav.home')) ?>">
        <svg class="guide-wordmark" aria-hidden="true" focusable="false"><use href="#shell-wordmark"/></svg>
    </a>
    <details class="guide-languages">
        <summary aria-label="<?= e(t('shell.nav.language') . ' · ' . $locales[$locale]['label']) ?>">
            <?= e($locales[$locale]['label']) ?>
        </summary>
        <nav aria-label="<?= e(t('shell.nav.language')) ?>">
            <?php foreach ($locales as $code => $language): ?>
                <a href="<?= e(languageHref($code)) ?>" data-switch-locale lang="<?= e($language['lang']) ?>" hreflang="<?= e($language['lang']) ?>"<?= $code === $locale ? ' aria-current="true"' : '' ?>><?= e($language['label']) ?></a>
            <?php endforeach; ?>
        </nav>
    </details>
</header>
