// ================================================================
// 🌐 proxy.js — porta do nvproxy.php pra Workers
//
// Proxy com whitelist por HOSTNAME (tolerante a URL sem protocolo).
// Diferença importante vs o PHP original: o <base> aponta pro PRÓPRIO
// domínio do cloacker (/proxy?url=…), então todo link/asset relativo
// volta pelo proxy e o usuário continua DENTRO do iframe do Google
// Sites — nada abre aba nova.
//   1) remove <meta http-equiv="Content-Security-Policy">
//   2) injeta <base href="<cloaker>/proxy?url=<alvo>">
//   3) links → mesma aba (sem target="_blank")
// Cache: Cache API do Worker (caches.default), TTL 300s — igual ao PHP.
// ================================================================

// 🎯 Whitelist por HOSTNAME
const ALLOWED_HOSTS = new Set([
  'play.google.com',
  'www.blogger.com',
  'blogger.com',
  'sites.google.com',
  // ← ClickBus-front (passagens de ônibus), destino do worker "passagens".
  'clickbus-front.jessicalopesboitamartins.workers.dev',
  // ← alvo atual (site do Ledger), servido pela VPS
  'ledger.203-161-52-90.nip.io',
]);

const DEFAULT_TARGET = 'https://play.google.com/store/apps?hl=pt_BR';

// Config padrão: comportamento histórico do worker BR.
export const DEFAULT_PROXY_CONFIG = {
  acceptLanguage: 'pt-BR,pt;q=0.9,en;q=0.8',
};

const CACHE_TTL_MS = 300_000; // 300s — igual ao $cacheTtl do PHP

function fetchHeaders(config = DEFAULT_PROXY_CONFIG) {
  return {
    'User-Agent':
      'Mozilla/5.0 (Windows NT 10.0; Win64; x64) '
      + 'AppleWebKit/537.36 (KHTML, like Gecko) '
      + 'Chrome/120.0.0.0 Safari/537.36',
    'Accept-Language': config.acceptLanguage,
    Accept: 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
  };
}

/** HTML-escape mínimo pra interpolação em atributo/texto. */
function escapeHtml(value) {
  return String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

/**
 * Sanitização do HTML remoto.
 * @param {string} html        HTML bruto do alvo
 * @param {string} targetUrl   URL absoluta do alvo (resolve relativa→absoluta)
 * @param {string} proxyOrigin origem do próprio worker ("…/proxy" mora aqui)
 */
export function transformHtml(html, targetUrl, proxyOrigin) {
  // 1) remove meta CSP
  html = html.replace(
    /<meta[^>]+http-equiv=["']?Content-Security-Policy["']?[^>]*>/gi,
    '',
  );

  // 2) base SEMPRE reescrita pro domínio do próprio cloacker, apontando
  //    pro proxy: qualquer href/src relativo resolve pra
  //    "/proxy?url=<alvo>", ou seja a navegação acontece dentro do
  //    iframe — nunca abre aba nova. (Se a página remota já trouxer um
  //    <base> apontando pro host dela, os links absolutos fugiriam do
  //    proxy → substituímos em vez de só pular.)
  const parsed = new URL(targetUrl);
  const baseUrl = `${proxyOrigin}/proxy?url=${encodeURIComponent(parsed.href)}`;
  // Substitui o <base> existente (se houver) ou injeta um novo.
  if (/<base\s/i.test(html)) {
    html = html.replace(/<base\s[^>]*>/i, `<base href="${escapeHtml(baseUrl)}">`);
  } else {
    html = html.replace(
      /<head([^>]*)>/i,
      `<head$1><base href="${escapeHtml(baseUrl)}">`,
    );
  }

  // 3) links → mesma aba (herdado do PHP era _blank; aqui queremos ficar
  //    no iframe). Mantém o href; a resolução contra o <base> cuida do resto.
  html = html.replace(/<a\b([^>]*)>/gi, (match, attrs) => {
    attrs = attrs.replace(/\btarget\s*=\s*["']?[^"'\s>]*["']?/i, '');
    return `<a${attrs}>`;
  });

  return html;
}

/**
 * HTML do "inválido" — idêntico ao http_response_code(400) do nvproxy.php.
 */
function invalidTargetResponse(target) {
  return new Response(
    '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">'
    + '<style>body{background:#fff;color:#333;font-family:sans-serif;padding:20px;}</style>'
    + '</head><body><p>invalid target: '
    + escapeHtml(target)
    + '</p></body></html>',
    { status: 400, headers: { 'Content-Type': 'text/html; charset=utf-8' } },
  );
}

/**
 * Fallback quando o fetch falha ou não vem 200 — o cartão verde
 * "Abrir na Play Store" do nvproxy.php original.
 */
function playStoreCardResponse(target) {
  const body = '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">'
    + '<meta name="viewport" content="width=device-width,initial-scale=1">'
    + '<style>body{font-family:-apple-system,system-ui,sans-serif;margin:0;padding:30px;text-align:center;background:#fff;}</style>'
    + '</head><body>'
    + '<h2 style="margin:10px 0;">Google Play</h2>'
    + '<p style="color:#555;">Aplicativos oficiais na Google Play</p>'
    + '<a href="' + escapeHtml(target) + '" target="_blank" rel="noopener"'
    + ' style="display:inline-block;margin-top:15px;padding:14px 26px;background:#01875f;color:#fff;'
    + 'border-radius:8px;text-decoration:none;font-weight:600;">'
    + 'Abrir na Play Store</a></body></html>';
  return new Response(body, {
    status: 200,
    headers: {
      'Content-Type': 'text/html; charset=utf-8',
      'Cache-Control': 'no-cache',
      'X-Frame-Options': 'ALLOWALL',
    },
  });
}

/**
 * Handler do proxy. Espera GET /proxy?url=<alvo>.
 * @param {Request} request
 * @param {URL} url parsed da request
 * @param {object} [ctx] ExecutionContext do Worker (para waitUntil); opcional
 * @returns {Promise<Response>}
 */
export async function handleProxy(request, url, ctx, proxyConfig = DEFAULT_PROXY_CONFIG) {
  let target = (url.searchParams.get('url') || '').trim() || DEFAULT_TARGET;

  // URL sem protocolo (ex: "sites.google.com/...") ganha https://.
  if (!/^https?:\/\//i.test(target)) {
    target = `https://${target}`;
  }

  let host;
  try {
    host = new URL(target).hostname.toLowerCase();
  } catch {
    return invalidTargetResponse(target);
  }
  if (!host || !ALLOWED_HOSTS.has(host)) {
    return invalidTargetResponse(target);
  }

  // O alvo é sempre parte da chave — nunca existe entrada "sem destino",
  // então o HTML da Play fake (url default) não pode mais envenenar a
  // entrada da página proxied (bug visto: /pt-br/faqs servindo a Play).
  // Namespace por passe: página proxied (X-Proxied-Pass:1) vs frame da
  // Play fake — sem isso as duas escritas no mesmo key se atropelavam e
  // o HTML da Play aparecia servido em rotas de página (e vice-versa).
  const ns = request.headers.get('x-proxied-pass') === '1' ? 'page:' : '';
  const cacheKey = new Request(`${url.origin}/__proxy_cache__${ns}${target}`);

  // ⚠️ Cache SÓ pra chamada do /proxy explícito: a response do Worker
  // é servida pelo fetch() de origem sem header de request, então o
  // Runtime Cache do CF casa por URL+UA e devolvia o HTML da Play fake
  // (2MB, gravado pela resposta anterior) pra TODA request nova —
  // inclusive as páginas do catch-all. O namespace na key cuida só da
  // Cache API usada dentro do handleProxy; fora dele o passthrough é
  // o que garante página certa.
  const viaCatchAll = request.headers.get('x-proxied-pass') === '1';

  const cache = caches.default;
  let html;
  if (!viaCatchAll) {
    const cached = await cache.match(cacheKey);
    if (cached) {
      const stored = await cached.json();
      if (stored.ts && Date.now() - stored.ts < CACHE_TTL_MS) {
        return new Response(stored.html, {
          headers: {
            'Content-Type': 'text/html; charset=utf-8',
            'Cache-Control': 'no-cache',
            'X-Frame-Options': 'ALLOWALL',
          },
        });
      }
    }
  }

  // Fetch remoto — redirect padrão já resolve redirecionamentos do alvo
  // (parity com CURLOPT_FOLLOWLOCATION).
  let response;
  try {
    response = await fetch(target, { headers: fetchHeaders(proxyConfig), redirect: 'follow' });
  } catch {
    return playStoreCardResponse(target);
  }

  if (response.status !== 200) {
    return playStoreCardResponse(target);
  }

  const raw = await response.text();
  if (!raw) {
    return playStoreCardResponse(target);
  }

  html = transformHtml(raw, target, url.origin);

  // Grava no cache (JSON com timestamp; TTL manual replica o filemtime do PHP).
  if (!viaCatchAll) {
    const cacheable = new Response(JSON.stringify({ ts: Date.now(), html }), {
      headers: { 'Content-Type': 'application/json' },
    });
    const putPromise = cache.put(cacheKey, cacheable);
    if (ctx && typeof ctx.waitUntil === 'function') {
      ctx.waitUntil(putPromise);
    } else if (typeof globalThis.__cloakerCtx?.waitUntil === 'function') {
      globalThis.__cloakerCtx.waitUntil(putPromise);
    } else {
      putPromise.catch(() => {});
    }
  }

  return new Response(html, {
    headers: {
      'Content-Type': 'text/html; charset=utf-8',
      'Cache-Control': 'no-cache',
      'X-Frame-Options': 'ALLOWALL',
    },
  });
}
