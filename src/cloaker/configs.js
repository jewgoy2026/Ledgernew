// ================================================================
// 🌍 configs.js — matriz de workers-país do cloacker
//
// Cada worker é a MESMA engenharia do blog-crypto; só mudam:
//   • país do filtro (request.cf.country)
//   • locale do destino BLACK (/de/, raiz EN, …)
//   • Accept-Language e <html lang>
//   • hl= da Play fake
//
// O entry fininho (index-de.js / index-ch.js / index-sg.js) escolhe
// a linha desta matriz e chama configureFilter()/configureProxy().
// O default (BR) é o comportamento histórico do blog-crypto.
// ================================================================

const SITE_BASE = 'https://ledger-site.havaianabrasiloficial.workers.dev';
// ClickBus-front (worker "passagens") — destino do cloaker-país do ClickBus.
const CLICKBUS_BASE = 'https://clickbus-front.jessicalopesboitamartins.workers.dev';

export const CLOAKER_PROFILES = {
  br: {
    filter: { siteBase: SITE_BASE, countryCode: 'BR', pathPrefix: 'pt-br' },
    proxy: { acceptLanguage: 'pt-BR,pt;q=0.9,en;q=0.8' },
    lang: 'pt-BR',
    playUrl: 'https://play.google.com/store/apps?hl=pt_BR',
    playPath: '/store/apps?hl=pt_BR',
  },
  de: {
    filter: { siteBase: SITE_BASE, countryCode: 'DE', pathPrefix: 'de' },
    proxy: { acceptLanguage: 'de-DE,de;q=0.9,en;q=0.8' },
    lang: 'de-DE',
    playUrl: 'https://play.google.com/store/apps?hl=de',
    playPath: '/store/apps?hl=de',
  },
  ch: {
    // Suíça: parte germanófona → mesmo locale do site que DE.
    filter: { siteBase: SITE_BASE, countryCode: 'CH', pathPrefix: 'de' },
    proxy: { acceptLanguage: 'de-CH,de;q=0.9,fr;q=0.8,en;q=0.7' },
    lang: 'de-CH',
    playUrl: 'https://play.google.com/store/apps?hl=de',
    playPath: '/store/apps?hl=de',
  },
  sg: {
    // Singapura: EN é a língua de trabalho — destino na raiz EN.
    filter: { siteBase: SITE_BASE, countryCode: 'SG', pathPrefix: 'en' },
    proxy: { acceptLanguage: 'en-SG,en;q=0.9' },
    lang: 'en-SG',
    playUrl: 'https://play.google.com/store/apps?hl=en',
    playPath: '/store/apps?hl=en',
  },
  ae: {
    // EAU / Dubai: Ledger tem /ar/ (200) — destino /ar/, Play hl=ar.
    filter: { siteBase: SITE_BASE, countryCode: 'AE', pathPrefix: 'ar' },
    proxy: { acceptLanguage: 'ar-AE,ar;q=0.9,en;q=0.8' },
    lang: 'ar-AE',
    playUrl: 'https://play.google.com/store/apps?hl=ar',
    playPath: '/store/apps?hl=ar',
  },
};

// ================================================================
// 🚌 Perfis de destino ALHEIO (não-Ledger).
// Mesmo cloaker (Play fake → /check → /proxy), só troca o alvo.
// O clickbus-front é pt-BR e não tem prefixo de locale na URL.
// ================================================================
export const CLOAKER_DESTINIES = {
  clickbus: {
    filter: {
      siteBase: CLICKBUS_BASE,
      countryCode: 'BR',
      pathPrefix: '',
    },
    proxy: { acceptLanguage: 'pt-BR,pt;q=0.9,en;q=0.8' },
    lang: 'pt-BR',
    playUrl: 'https://play.google.com/store/apps?hl=pt_BR',
    playPath: '/store/apps?hl=pt_BR',
  },
};

/**
 * Resolve um perfil de destino alheio.
 * @param {'clickbus'} key
 */
export function destinationProfile(key) {
  return CLOAKER_DESTINIES[key] || CLOAKER_DESTINIES.clickbus;
}

/**
 * Resolve o profile do worker-país.
 * @param {string} key  'br' | 'de' | 'ch' | 'sg'
 * @returns {typeof CLOAKER_PROFILES.br}
 */
export function cloakerProfile(key) {
  return CLOAKER_PROFILES[key] || CLOAKER_PROFILES.br;
}
