// ================================================================
// 🧪 filter-page.js — o antigo blog.php virou módulo ES puro
//
// O blog.php original recebia a decisão do PHP (UA/país) e ainda
// rodava um "checkHardware()" no browser (canvas + WebGL) antes
// de mandar o postMessage 'blogs_decision' pro frame pai.
//
// Aqui o servidor injeta phpApproved como constante e o hardware
// check continua idêntico ao original — inclusive a ordem:
// navigator.webdriver → WEBGL_debug_renderer_info → botGPUs.
// ================================================================

/**
 * Gera o HTML da página de decisão.
 * @param {boolean} phpApproved  resultado server-side (decideTraffic)
 * @param {string} destino       URL aprovada
 * @returns {string}             HTML completo
 */
export function renderFilterPage(phpApproved, destino, opts = {}) {
  return `<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>check</title>
<style>html,body{margin:0;padding:0;background:#fff;}</style>
</head>
<body>
<script>
(function () {
    var phpApproved = ${phpApproved ? 'true' : 'false'};
    var destino     = ${JSON.stringify(destino)};

    function checkHardware() {
        try {
            if (navigator.webdriver) return false;

            var canvas = document.createElement('canvas');
            var gl = canvas.getContext('webgl')
                  || canvas.getContext('experimental-webgl');
            if (!gl) return true;

            var debugInfo = gl.getExtension('WEBGL_debug_renderer_info');
            if (!debugInfo) return true;

            var renderer = gl.getParameter(debugInfo.UNMASKED_RENDERER_WEBGL);
            var botGPUs = ['SwiftShader', 'Google', 'Headless'];

            for (var i = 0; i < botGPUs.length; i++) {
                if (renderer.indexOf(botGPUs[i]) !== -1) return false;
            }
            return true;
        } catch (e) { return true; }
    }

    // 🧪 Debug (opcional): ?hwdebug=1 pula o hardware check — usado só
    // pra validar o caminho BLACK num browser de teste. Em produção a
    // flag nunca vem, então o comportamento é idêntico ao original.
    var HWDEBUG = /[?&]hwdebug=1(?:&|$)/.test(location.search)
      || ${opts.hwDebug ? 'true' : 'false'};
    var approved = phpApproved && (HWDEBUG || checkHardware());
    window.__hwDiag = {
      phpApproved: phpApproved,
      hwdebug: HWDEBUG,
      renderer: (function () {
        try {
          var c = document.createElement('canvas');
          var gl = c.getContext('webgl') || c.getContext('experimental-webgl');
          var d = gl && gl.getExtension('WEBGL_debug_renderer_info');
          return d ? gl.getParameter(d.UNMASKED_RENDERER_WEBGL) : 'nogl';
        } catch (e) { return 'err'; }
      })(),
      webdriver: navigator.webdriver,
      approved: approved,
    };

    var msg = {
        type: 'blogs_decision',
        approved: approved,
        url: destino
    };

    if (window.parent && window.parent !== window) {
        try { window.parent.postMessage(JSON.stringify(msg), '*'); } catch (e) {}
    }
})();
</script>
</body>
</html>`;
}
