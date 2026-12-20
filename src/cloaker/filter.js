// ================================================================
// 🎯 filter.js — porta do "is_blocked_traffic()" do blog.php
//
// Recebe o Request e devolve a decisão { approved, url }.
//
// Regras herdadas do blog.php original:
//   • User-Agent vazio OU bate com a regex de bots  → bloqueado
//   • País (geo) diferente de BR                     → bloqueado
//
// A diferença é que, em vez de chamar ip-api.com, usamos o
// `request.cf.country` que o próprio Cloudflare já injeta na
// requisição (zero latência externa). Sem cf, assumimos BR
// (aprovado), igual ao comportamento tolerante do PHP quando
// o ip-api falhasse/timeout.
// ================================================================

// Config padrão: comportamento histórico do worker BR (blog-crypto).
// Cada entrada fininha (index-de/ch/sg) injeta a config do SEU país.
export const DEFAULT_FILTER_CONFIG = {
  siteBase: 'https://ledger-site.havaianabrasiloficial.workers.dev',
  countryCode: 'BR',
  pathPrefix: 'pt-br',
};

/**
 * Locale do destino conforme o país do visitante.
 * O cloacker é o portão do funil: é aqui (e não no worker do site) que a
 * escolha de idioma precisa acontecer, porque a página BLACK chega via
 * /proxy?url=<destino> e o alvo é uma URL fixa. Visitante BR → pt-br;
 * qualquer outro → mantém a raiz EN (o próprio site já decide por geo).
 * @param {Request} request
 * @returns {string} destino completo
 */
export function approvedDestinationFor(request, config = DEFAULT_FILTER_CONFIG) {
  const country = (request.cf && request.cf.country)
    ? String(request.cf.country)
    : config.countryCode;
  if (country !== config.countryCode) return config.siteBase + '/';
  // pathPrefix vazio = destino sem locale na URL (ex.: clickbus-front,
  // que é só pt-BR). Nesse caso o destino é a própria raiz.
  if (!config.pathPrefix) return config.siteBase + '/';
  return `${config.siteBase}/${config.pathPrefix}/`;
}

// Regex de bots/crawlers idêntica à do blog.php.
const BOT_UA_RE =
  /(googlebot|adsbot|mediapartners|facebook|externalhit|headless|phantom|selenium|crawler)/i;

// Extrai o primeiro IP da cadeia de proxies (parity com o $ip do PHP).
// Usado só como referência/log; a geolocalização real vem do request.cf.
function clientIp(request) {
  const xff = request.headers.get('cf-connecting-ip')
    || request.headers.get('x-forwarded-for')
    || '';
  if (!xff) return '';
  const first = xff.split(',')[0];
  return first.trim();
}

/**
 * Decide se o tráfego atual passa no filtro.
 * O `url` já sai com o locale correcto pro país do visitante (BR → pt-br),
 * porque a página BLACK é carregada via /proxy?url=<destino> — é aqui que a
 * escolha de idioma precisa acontecer, não dentro do site.
 * @param {Request} request
 * @returns {{ approved: boolean, url: string }}
 */
export function decideTraffic(request, config = DEFAULT_FILTER_CONFIG) {
  const ua = (request.headers.get('user-agent') || '').toLowerCase();
  const destination = approvedDestinationFor(request, config);

  // 1) UA vazio ou de bot → reprova (o PHP fazia o mesmo).
  if (ua === '' || BOT_UA_RE.test(ua)) {
    return { approved: false, url: destination };
  }

  // 2) Geolocalização via Cloudflare. Sem cf, tratados como o país do
  //    próprio worker (aprovado) — mesma tolerância do PHP original.
  const country = (request.cf && request.cf.country)
    ? String(request.cf.country)
    : config.countryCode;

  if (country !== config.countryCode) {
    return { approved: false, url: destination };
  }

  return { approved: true, url: destination };
}
