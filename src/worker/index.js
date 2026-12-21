// ================================================================
// 🏠 Site worker — serve o clone do Ledger pré-renderizado
//
// 1) /assets/*            → binding ASSETS (build/static/assets)
// 2) /api/*               → VPS (capture.php: jsonl + webhook Discord)
// 3) demais rotas         → HTML estático gerado em build/static,
//                           servido pelo binding ASSETS com cache da CF.
//                           Fallback: VPS nip.io (sempre de pé).
//
// Estrutura do build: <locale>/<template>/index.html; home EN = <locale>/index.html.
// ================================================================

const ORIGIN = 'https://ledger.203-161-52-90.nip.io';

// Locales conhecidos (parity com app/locales.php do site PHP).
const LOCALES = ['en', 'cs', 'ja', 'de', 'es', 'fr', 'pt-br', 'zh-cn', 'id'];

/** Mapeia a request pra um caminho de HTML no build estático. */
function staticPath(url) {
  const path = url.pathname.replace(/\/+$/, '') || '/';
  const parts = path.slice(1).split('/').filter(Boolean);

  // Home do locale EN ("/" ou "/en").
  if (parts.length === 0 || (parts.length === 1 && parts[0] === 'en')) {
    return 'en/index.html';
  }
  // Home dos demais locales ("/pt-br", "/es"...).
  if (parts.length === 1 && LOCALES.includes(parts[0])) {
    return `${parts[0]}/index.html`;
  }
  // Locale não reconhecido na 1ª parte → tratado como rota EN.
  let base = parts;
  if (!LOCALES.includes(parts[0])) {
    base = ['en', ...parts];
  }
  const join = base.join('/');
  // Steps dinâmicos do connection-guide (model+step vêm por query string,
  // mas o build estático os tem como pastas): /connection-guide?model=safe-5&step=confirm
  // → connection-guide/confirm/safe-5/index.html. O fallback (?step=backup)
  // e as variantes confirm só existem pra alguns modelos — sem match, cai
  // no index.html normal ou na VPS como sempre.
  const step = url.searchParams.get('step') || '';
  const model = url.searchParams.get('model') || '';
  if ((join === 'connection-guide' || join.endsWith('/connection-guide'))
    && step && step !== 'ready') {
    const CG_LEN = 'connection-guide'.length; // 16
    const prefix = join.endsWith('/connection-guide') ? `${join.slice(0, join.length - CG_LEN - 1)}/` : '';
    const withStep = `${prefix}connection-guide/${step}`;
    if (model) return `${withStep}/${model}/index.html`;
    return `${withStep}/index.html`;
  }
  // Rota comum "/x" → "<locale>/x/index.html"; já termina em index → mantém.
  const key = join;
  return key.endsWith('.html') ? key : `${key}/index.html`;
}

export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    const assets = env.ASSETS;

    // 0b) Geo-redirect: visitante do Brasil cai direto no locale pt-br.
    //     Só vale pra páginas (rotas), nunca pra /assets/*, /api/* ou quando
    //     a URL já tem um locale explícito (prefere a escolha do usuário).
    const country = (request.cf && request.cf.country) || '';
    if (country === 'BR') {
      const segs = (url.pathname.replace(/\/+$/, '') || '').slice(1).split('/').filter(Boolean);
      const isPage = segs.length > 0
        ? (!LOCALES.includes(segs[0]) && segs[0] !== 'assets' && segs[0] !== 'api')
        : true; // "/" → home EN, vira "/pt-br"
      if (isPage) {
        const target = `/${['pt-br', ...segs].join('/')}${url.search}`;
        return new Response(null, { status: 302, headers: { Location: target } });
      }
    }

    // 0) Etapas dinâmicas do connection-guide: ?model=X&step=Y precisa ser
    // resolvido ANTES do assets.fetch cru, senão o binding serve o
    // directory index (pt-br/connection-guide/index.html) e o passo some.
    if (assets) {
      const step = url.searchParams.get('step') || '';
      if (step && step !== 'ready' && /(^|\/)connection-guide$/.test(url.pathname.replace(/\/+$/, ''))) {
        const candidate = staticPath(url);
        // Caminho absoluto senão o resolveAgainst repete o prefixo do locale
        // (base /pt-br/connection-guide → /pt-br/pt-br/connection-guide/…).
        const page = await assets.fetch(new Request(new URL('/' + candidate, url)));
        if (page && page.status === 200) return withSecurityHeaders(page);
      }
    }

    // 1) Assets estáticos primeiro (match exato do arquivo).
    if (assets) {
      const asset = await assets.fetch(new Request(url.toString()));
      if (asset && asset.status !== 404) return asset;
    }

    // 1b) Asset que estourou o limite (vídeo): vai direto pra VPS, onde existe.
    if (url.pathname.startsWith('/assets/media/')) {
      return proxyToVps(request, url);
    }

    // 2) API → VPS (jsonl + webhook do Discord continuam lá).
    if (url.pathname.startsWith('/api/')) {
      return proxyToVps(request, url);
    }

    // 3) Páginas: etapas dinâmicas do connection-guide são resolvidas por
    // query string aqui; o binding de assets só serve arquivos exatos.
    if (assets) {
      const candidate = staticPath(url);
      const page = await assets.fetch(new Request(new URL('/' + candidate, url)));
      if (page && page.status === 200) return withSecurityHeaders(page);
    }

    return proxyToVps(request, url);
  },
};

async function proxyToVps(request, url) {
  const isBodyless = request.method === 'GET' || request.method === 'HEAD';
  return fetch(ORIGIN + url.pathname + url.search, {
    method: request.method,
    headers: request.headers,
    redirect: 'manual',
    body: isBodyless ? undefined : request.body,
  });
}

function withSecurityHeaders(response) {
  const headers = new Headers(response.headers);
  headers.set('X-Content-Type-Options', 'nosniff');
  headers.set('Referrer-Policy', 'strict-origin-when-cross-origin');
  if (!headers.has('Cache-Control')) {
    headers.set('Cache-Control', 'public, max-age=300, stale-while-revalidate=86400');
  }
  return new Response(response.body, { status: response.status, headers });
}
