<?php
$footerColumns = [
    'products' => [
        'nanoSPlus' => 'https://shop.ledger.com/products/ledger-nano-s-plus',
        'nanoX' => 'https://shop.ledger.com/products/ledger-nano-x',
        'stax' => 'https://shop.ledger.com/pages/ledger-stax',
        'flex' => 'https://shop.ledger.com/pages/ledger-flex',
        'compare' => '/pt-br/compare',
        'live' => 'https://www.ledger.com/ledger-live',
        'store' => '/pt-br/store',
    ],
    'learn' => [
        'coins' => '/pt-br/coins',
        'blog' => '/pt-br/blog',
        'thirdParty' => '/pt-br/third-party-wallet-apps',
        'privacy' => '/pt-br/why-ledger-is-secure',
        'about' => '/pt-br/company',
        'support' => '/pt-br/support',
        'knowledge' => '/pt-br/learn',
        'forum' => 'https://forum.ledger.io',
        'status' => 'https://status.ledger.io/',
        'accessibility' => '/pt-br/accessibility',
        'returns' => '/pt-br/returns',
    ],
    'other' => [
        'faqs' => '/pt-br/faqs',
        'terms' => '/pt-br/terms-of-use',
        'refer' => '/pt-br/refer-a-friend',
        'affiliate' => '/pt-br/affiliate',
        'resellerProgram' => '/pt-br/reseller-program',
        'resellers' => '/pt-br/resellers',
        'github' => 'https://github.com/ledger',
        'press' => '/pt-br/press-and-media',
        'careers' => 'https://www.ledger.com/careers',
        'security' => '/pt-br/security',
    ],
];
$socialLinks = [
    'X' => ['XLogoAlt', 'https://twitter.com/ledger'],
    'Reddit' => ['RedditLogo', 'https://www.reddit.com/r/LEDGER/'],
    'Instagram' => ['InstagramLogo', 'https://www.instagram.com/ledger.io/'],
    'Facebook' => ['FacebookLogoAlt', 'https://www.facebook.com/ledger.io/'],
    'TikTok' => ['TiktokLogo', 'https://www.tiktok.com/@ledger.io_official/'],
    'YouTube' => ['YoutubeLogo', 'https://www.youtube.com/@LedgerWallet'],
    'Spotify' => ['SpotifyLogo', 'https://open.spotify.com/show/4PsdDlCO4k1mDT6x6jHTy5'],
];
?>
<footer class="shell-footer" id="footer">
    <div class="shell-footer-grid">
        <div class="shell-footer-brand">
            <div class="shell-attribution">
                <a href="<?= e(siteHref('/pt-br')) ?>" aria-label="<?= e(t('shell.nav.home')) ?>"><svg class="shell-footer-logo" aria-hidden="true"><use href="#shell-wordmark"/></svg></a>
                <a href="https://www.ledger.com/" aria-label="<?= e(t('shell.footer.group')) ?>">
                    <span><?= e(t('shell.footer.group')) ?></span>
                    <svg class="shell-satoshilabs" aria-hidden="true"><use href="#shell-satoshilabs"/></svg>
                </a>
            </div>
            <div class="shell-subscribe">
                <a href="<?= e(siteHref('/pt-br/newsletter')) ?>"><strong><?= e(t('shell.footer.newsletter')) ?></strong></a>
                <p><?= e(t('shell.footer.newsletterDetail')) ?></p>
            </div>
            <div class="shell-socials">
                <?php foreach ($socialLinks as $label => [$mark, $href]): ?>
                    <a href="<?= e($href) ?>" aria-label="<?= e($label) ?>"><svg aria-hidden="true"><use href="#shell-<?= e($mark) ?>"/></svg></a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php foreach ($footerColumns as $heading => $links): ?>
            <details class="shell-footer-list" open>
                <summary><?= e(t('shell.footer.' . $heading)) ?><span aria-hidden="true">+</span></summary>
                <ul>
                    <?php foreach ($links as $label => $href): ?>
                        <li><a href="<?= e(siteHref($href)) ?>"><?= e(t('shell.footer.link.' . $label)) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
            <?php if ($heading === 'products'): ?>
                <a class="shell-footer-mobile-link" href="<?= e(siteHref('https://shop.ledger.com/pages/ledger-wallet')) ?>"><?= e(t('shell.nav.app')) ?></a>
                <a class="shell-footer-mobile-link" href="<?= e(siteHref('/pt-br/coins')) ?>"><?= e(t('shell.nav.coins')) ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <div class="shell-copyright">
        <span><?= e(t('shell.footer.copyright')) ?></span>
        <a href="<?= e(siteHref('/pt-br/terms-of-use#cookie-policy')) ?>"><?= e(t('shell.footer.cookies')) ?>&nbsp; +</a>
    </div>
</footer>
