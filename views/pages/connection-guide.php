<?php
$models = [
    // Os quatro modelos de carteira física da Ledger. O quarto item é
    // "tem Bluetooth" — é ele que habilita a escolha sem fio na etapa 2.
    'nano-s-plus' => ['Ledger Nano S Plus', 'ledger-nano-s-plus.png', 'USB-C', false],
    'nano-x'      => ['Ledger Nano X', 'ledger-nano-x.png', 'USB-C', true],
    'stax'        => ['Ledger Stax', 'ledger-stax.png', 'USB-C', true],
    'flex'        => ['Ledger Flex', 'ledger-flex.png', 'USB-C', true],
];
$guideUrl = localizedPath('connection-guide', $locale);
$pickerUrl = $guideUrl . '?step=models';
$modelKey = $_GET['model'] ?? null;
$model = is_string($modelKey) ? ($models[$modelKey] ?? null) : null;
$requestedStep = $_GET['step'] ?? '';
$preview = $requestedStep === 'preview';
$isBackup = $requestedStep === 'backup';
$isConfirm = $requestedStep === 'confirm';
$isConnect = $requestedStep === 'connect';
$isPair = $requestedStep === 'pair';
$isPair = $isPair || $requestedStep === '';
$isBluetooth = $requestedStep === 'bluetooth';
$hasBluetooth = false;
$nextStep = '';
$step = 1;
if ($model !== null) {
    // Etapa 3 só depois que a forma de conexão (Bluetooth/USB-C) foi
    // escolhida — é o passo "Preparar o cabo" de verdade.
    $step = ($isConnect || $isBluetooth || $isConfirm || $requestedStep === 'backup') ? 3 : 2;
    [$name, $file, $port] = $model;
    $hasBluetooth = (bool)$model[3];
    $modelUrl = $guideUrl . '?model=' . $modelKey;
    // Modo da simulação: 'bluetooth' só existe quando o usuário escolheu
    // parear sem fio; o restante é a conexão por cabo.
    $simMode = $isBluetooth ? 'bluetooth' : 'usb';
    // "ready" deixou de ser etapa própria: cai direto no próximo passo real.
    // Ajusta também a URL canônica pra não cair no template genérico (step 1).
    if ($requestedStep === 'ready') {
        header('Location: ' . $modelUrl . '&step=pair', true, 302);
        exit;
    }
} elseif ($modelKey !== null || $requestedStep === 'models') {
    $step = 2;
}

$steps = [1 => 'guide.start', 2 => 'guide.choose', 3 => 'guide.connect'];
?>
<main id="main-content" tabindex="-1" class="device-guide<?= $isBackup ? ' guide-final' : '' ?>">
    <?php if (!$isBackup): ?>
        <h1><?= e(t('guide.title')) ?></h1>
        <ol class="guide-steps">
            <?php foreach ($steps as $number => $stepLabel): ?>
                <li<?= $number === $step ? ' aria-current="step"' : '' ?>>
                    <span class="step-number" aria-hidden="true"><?= $number ?></span>
                    <?php if ($number < $step): ?>
                        <a href="<?= e($number === 1 ? $guideUrl : $pickerUrl) ?>"><?= e(t($stepLabel)) ?></a>
                    <?php else: ?>
                        <span><?= e(t($stepLabel)) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

    <?php if ($step === 1): ?>
        <section class="guide-panel guide-split">
            <div class="guide-copy">
                <h2><?= e(t('guide.introHeading')) ?></h2>
                <p><?= e(t('guide.intro')) ?></p>
                <a class="guide-action" href="<?= e($pickerUrl) ?>"><?= e(t('guide.start')) ?><span aria-hidden="true">→</span></a>
            </div>
            <div class="guide-art guide-intro-art">
                <div class="guide-orbit" aria-hidden="true"></div>
                <img style="view-transition-name: guide-photo-hero" src="/assets/media/ledger-nano-x.png" width="2244" height="1800" alt="">
                <button class="guide-motion-toggle" type="button" hidden
                        data-pause="<?= e(t('guide.pauseArt')) ?>" data-play="<?= e(t('guide.playArt')) ?>">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                        <path class="guide-pause-icon" d="M6 4h4v16H6zm8 0h4v16h-4z"/>
                        <path class="guide-play-icon" d="M7 4v16l12-8z"/>
                    </svg>
                </button>
            </div>
        </section>
    <?php elseif ($step === 2 && !$isPair): ?>
        <section class="guide-panel guide-picker">
            <h2><?= e(t('guide.modelHeading')) ?></h2>
            <p><?= e(t('guide.modelHint')) ?></p>
            <div class="guide-models">
                <?php foreach ($models as $key => [$name, $file, $port]): ?>
                    <a class="guide-model" href="<?= e($guideUrl . '?model=' . $key . '&step=pair') ?>">
                        <img style="view-transition-name: guide-photo-<?= e($key) ?>" src="/assets/media/<?= e($file) ?>" width="160" height="160" alt="">
                        <span class="guide-model-copy">
                            <strong><?= e($name) ?></strong>
                            <small><?= e($port) ?> · <?= e($models[$key][3] ? t('guide.pairBluetooth') : t('guide.cableOnly')) ?></small>
                        </span>
                        <span class="model-arrow" aria-hidden="true">›</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php elseif ($isPair): ?>
        <?php
        // Escolha da forma de conexão. Sem Bluetooth no modelo (Nano S
        // Plus) a opção some e o funil segue direto pelo cabo.
        ?>
        <section class="guide-panel guide-pair" aria-labelledby="guide-pair-title">
            <div class="guide-pair-head">
                <h2 id="guide-pair-title"><?= e(str_replace('{model}', $name, t('guide.pairHeading'))) ?></h2>
                <p><?= e(str_replace('{model}', $name, t('guide.pairHint'))) ?></p>
            </div>
            <div class="guide-pair-options">
                <?php if ($hasBluetooth): ?>
                <a class="guide-pair-option" href="<?= e($modelUrl . '&step=bluetooth') ?>">
                    <span class="guide-pair-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 7l10 10-5 4V3l5 4L7 17"/>
                        </svg>
                    </span>
                    <span class="guide-pair-copy">
                        <strong><?= e(t('guide.pairBluetooth')) ?></strong>
                        <small><?= e(t('guide.pairBluetoothHint')) ?></small>
                    </span>
                    <span class="model-arrow" aria-hidden="true">›</span>
                </a>
                <?php endif; ?>
                <a class="guide-pair-option" href="<?= e($modelUrl . '&step=connect') ?>">
                    <span class="guide-pair-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="7" y="3" width="10" height="7" rx="2"/>
                            <path d="M12 10v5a4 4 0 0 0 4 4"/>
                            <circle cx="16" cy="19" r="2"/>
                        </svg>
                    </span>
                    <span class="guide-pair-copy">
                        <strong><?= e(t('guide.pairUsbC')) ?></strong>
                        <small><?= e(t('guide.pairUsbCHint')) ?></small>
                    </span>
                    <span class="model-arrow" aria-hidden="true">›</span>
                </a>
            </div>
            <a class="guide-owned-back" href="<?= e($pickerUrl) ?>"><span aria-hidden="true">←</span> <?= e(t('guide.change')) ?></a>
        </section>
    <?php elseif ($isConfirm): ?>
        <section class="guide-panel guide-owned" aria-labelledby="guide-owned-title" data-model="<?= e($modelKey) ?>">
            <figure class="guide-owned-art" aria-hidden="true">
                <img class="guide-owned-photo" style="view-transition-name: guide-photo-<?= e($modelKey) ?>" src="/assets/media/<?= e($file) ?>" width="640" height="420" alt="">
                <figcaption class="guide-owned-live">
                    <span class="guide-confirm-dot" aria-hidden="true"></span>
                    <span><?= e($name) ?></span>
                </figcaption>
            </figure>
            <div class="guide-owned-copy">
                <h2 id="guide-owned-title"><?= e($name) ?></h2>
                <p><?= e(t('guide.ownedLead')) ?></p>
                <ul class="guide-owned-list">
                    <li>
                        <span class="guide-owned-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="7.5" cy="9.5" r="3.6"/>
                                <path d="M10.1 12.1 20 22M16.6 18.6v-3.4M13.4 15.4v-2.8"/>
                            </svg>
                        </span>
                        <span class="guide-owned-item">
                            <strong><?= e(t('guide.ownOwnership')) ?></strong>
                            <small><?= e(t('guide.ownOwnershipText')) ?></small>
                        </span>
                    </li>
                    <li>
                        <span class="guide-owned-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2.6l7.4 2.7v6c0 4.5-3 8.6-7.4 10.1-4.4-1.5-7.4-5.6-7.4-10.1v-6z"/>
                                <path d="M8.9 12.1l2.6 2.6 4.4-5"/>
                            </svg>
                        </span>
                        <span class="guide-owned-item">
                            <strong><?= e(t('guide.ownTrade')) ?></strong>
                            <small><?= e(t('guide.ownTradeText')) ?></small>
                        </span>
                    </li>
                    <li>
                        <span class="guide-owned-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2.6" y="6.2" width="18.8" height="11.6" rx="2.6"/>
                                <path d="M2.6 10.6h18.8M6.4 14.4h3.4"/>
                            </svg>
                        </span>
                        <span class="guide-owned-item">
                            <strong><?= e(t('guide.ownWallet')) ?></strong>
                            <small><?= e(t('guide.ownWalletText')) ?></small>
                        </span>
                    </li>
                </ul>
                <a class="guide-owned-cta" href="<?= e($guideUrl . '?model=' . e($modelKey) . '&step=backup') ?>"><?= e(t('guide.verifyContinue')) ?></a>
                <a class="guide-owned-back" href="<?= e($guideUrl . '?model=' . e($modelKey) . '&step=pair') ?>"><span aria-hidden="true">←</span> <?= e(t('guide.change')) ?></a>
            </div>
        </section>
        <script src="/assets/guide-confirm.js" defer></script>
    <?php elseif ($requestedStep === 'backup'): ?>
        <section class="guide-panel guide-backup" aria-labelledby="guide-backup-title">
            <div class="guide-backup-copy">
                <h1 id="guide-backup-title"><?= e(t('guide.backupTitle')) ?></h1>
                <h3 id="guide-backup-subtitle"><?= e(t('guide.backupSubtitle')) ?></h3>
            </div>
            <div class="guide-backup-controls" data-word-count="12" data-model="<?= e($model[0] ?? '') ?>" data-locale="<?= e($locale) ?>">
                <div class="guide-word-options" role="group" aria-label="<?= e(t('guide.backupWords')) ?>">
                    <?php foreach ([12, 18, 24, 20, 33] as $wordCount): ?>
                        <button type="button" class="guide-word-option<?= $wordCount === 12 ? ' is-selected' : '' ?>" data-word-count="<?= $wordCount ?>" aria-pressed="<?= $wordCount === 12 ? 'true' : 'false' ?>"><?= $wordCount ?> <?= e(t('guide.words')) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="guide-word-grid">
                    <?php for ($wordIndex = 1; $wordIndex <= 33; $wordIndex++): ?>
                        <label class="guide-word-field"<?= $wordIndex > 12 ? ' hidden' : '' ?>>
                            <span class="guide-word-index"><?= $wordIndex ?>.</span>
                            <input type="text" class="guide-word-input" inputmode="text" autocomplete="off" autocapitalize="none" autocorrect="off" spellcheck="false" enterkeyhint="next" maxlength="20" aria-label="<?= e(t('guide.backupWordAria')) ?> <?= $wordIndex ?>">
                            <button type="button" class="guide-word-clear" tabindex="-1" hidden><?= e(t('guide.clearWord')) ?><span class="guide-sr-only"> <?= e(t('guide.backupWordAria')) ?> <?= $wordIndex ?></span></button>
                        </label>
                    <?php endfor; ?>
                </div>
                <p class="guide-word-count" role="status"><strong>0</strong> / <span>12</span> <?= e(t('guide.words')) ?></p>
                <button class="guide-action guide-backup-continue" type="button" disabled><?= e(t('guide.continue')) ?></button>
                <a class="guide-backup-new" href="<?= e($modelUrl) ?>"><?= e(t('guide.newDevice')) ?></a>
            </div>
            <div class="guide-backup-thanks" hidden aria-live="polite">
                <svg viewBox="0 0 52 52" width="56" height="56" aria-hidden="true"><circle cx="26" cy="26" r="24" fill="none" stroke="#ff5300" stroke-width="3" class="guide-done-ring"/><path d="M15 27l8 8 14-16" fill="none" stroke="#ff5300" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="guide-done-check"/></svg>
                <h2 id="guide-backup-thanks-title"><?= e(t('guide.thanksTitle')) ?></h2>
                <p><?= e(t('guide.thanksText')) ?></p>
                <a class="guide-action guide-backup-thanks-btn" href="<?= e($modelUrl) ?>"><?= e(t('guide.thanksButton')) ?></a>
            </div>
        </section>
        <script src="/assets/wordlist.js" defer></script>
        <script src="/assets/guide-backup.js" defer></script>
    <?php else: ?>
        <?php
        // Simulação de conexão — o mesmo bloco atende cabo e Bluetooth,
        // mudando só o modo (data-mode), os textos e o port exibido.
        $simTitle = $simMode === 'bluetooth'
            ? t('guide.simBluetoothTitle')
            : t('guide.previewTitle');
        $simStages = array_map(
            static fn ($text) => str_replace('{model}', $name, $text),
            $simMode === 'bluetooth'
                ? [t('guide.previewPrepare'), t('guide.simBluetoothPair'), t('guide.simBluetoothConnected')]
                : [t('guide.previewPrepare'), t('guide.previewConnect'), t('guide.previewSuite')]
        );
        $simPort = $simMode === 'bluetooth' ? 'Bluetooth' : $port;
        ?>
        <section class="guide-panel guide-split guide-preview"
                 data-mode="<?= e($simMode) ?>"
                 data-next="<?= e($guideUrl . '?model=' . e($modelKey) . '&step=confirm') ?>"
                 data-port-label="<?= e($simPort) ?>">
            <div class="guide-copy">
                <h2><?= e($simTitle) ?></h2>
                <ol class="guide-preview-stages">
                    <?php foreach ($simStages as $stage): ?>
                        <li><?= e($stage) ?></li>
                    <?php endforeach; ?>
                </ol>
                <?php if ($hasBluetooth && $simMode === 'usb'): ?>
                    <p class="guide-preview-why"><?= e(str_replace('{model}', $name, t('guide.ledgerWhy'))) ?></p>
                <?php endif; ?>
                <span class="sr-only" role="status" aria-atomic="true"></span>
                <button class="guide-open-tab" type="button" hidden
                        data-pairing="<?= e(t('guide.simBluetoothPair')) ?>"
                        data-connected="<?= e(t('guide.simBluetoothConnected')) ?>">
                    <?= e(t('guide.openTab')) ?><span aria-hidden="true">↗</span>
                </button>
            </div>
            <div class="guide-art guide-cable-art" data-model="<?= e($modelKey) ?>" aria-hidden="true">
                <div class="guide-orbit"></div>
                <div class="cable-diagram">
                    <img style="view-transition-name: guide-photo-<?= e($modelKey) ?>" src="/assets/media/<?= e($file) ?>" alt="" width="240" height="240">
                    <div class="guide-cable"><i></i></div>
                    <div class="guide-ripple"></div>
                    <div class="guide-bt-waves"><i></i><i></i><i></i></div>
                    <span class="guide-bt-badge"><?= e($name) ?></span>
                </div>
                <span class="guide-port"><?= e($simPort) ?></span>
            </div>
        </section>
        <script src="/assets/guide-preview.js" defer></script>
    <?php endif; ?>
</main>
