<?php

declare(strict_types=1);

/** The scroll animation addresses each word independently. */
function marketingWords(string $headline): string
{
    $words = preg_split('/\s+/u', trim($headline), flags: PREG_SPLIT_NO_EMPTY);
    return implode(' ', array_map(static fn(string $word): string => '<span>' . e($word) . '</span>', $words));
}

/** Trustpilot's score and review link change places in some translations. */
function marketingReviewSummary(): string
{
    $template = e(t('marketing.reviews.summary'));
    return strtr($template, [
        '[score]' => '<span class="font-medium">',
        '[/score]' => '</span>',
        '[reviews]' => '<a class="rounded ui-focus font-medium underline underline-offset-2" href="https://trustpilot.com/review/ledger.io" rel="noopener noreferrer" target="_blank">',
        '[/reviews]' => '</a>',
        '{score}' => '4.6',
        '{count}' => '2090',
    ]);
}

/** The translated phrase controls line breaks, underlining and link position. */
function marketingPhrase(string $key): string
{
    $underline = '<svg class="absolute bottom-0 left-0 w-full stroke-light-green-400" fill="none" viewBox="0 0 291 7" xmlns="http://www.w3.org/2000/svg"><path d="M1 6C55.7246 2.59423 216.266 -1.34436 290 2.74256" stroke-linecap="round" stroke-width="1.5"></path></svg>';
    return strtr(e(t($key)), [
        '[br]' => '<br>',
        '[line]' => '<div>',
        '[/line]' => '</div>',
        '[mark]' => '<span class="relative inline-block pb-1">',
        '[/mark]' => $underline . '</span>',
        '[terms]' => '<a class="rounded ui-focus text-light-cool-grey-600 underline hover:text-light-cool-grey-800" href="' . e(siteHref('/pt-br/terms-of-use')) . '">',
        '[/terms]' => '</a>',
    ]);
}
