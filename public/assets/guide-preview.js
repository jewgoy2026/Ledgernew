// ================================================================
// 🎬 guide-preview.js — a simulação de conexão.
//
// Dois modos, mesmos mecanismos:
//   • usb       → o cabo entra no aparelho (o desenho já faz isso via CSS)
//   • bluetooth → pareamento sem fio; após ~5s o selo mostra o modelo da
//                 carteira e "Bluetooth conectado", e a página segue pro
//                 fluxo normal
//
// O passo do cabo roda 1.5x mais rápido que a versão anterior
// (era [12s, 36s, 12s] → agora [8s, 24s, 8s]).
// ================================================================
(() => {
  const preview = document.querySelector('.guide-preview');
  if (!preview) return;

  const mode = preview.dataset.mode || 'usb';
  const isBluetooth = mode === 'bluetooth';
  const stages = [...preview.querySelectorAll('.guide-preview-stages li')];
  const status = preview.querySelector('[role="status"]');
  const nextUrl = preview.dataset.next;
  const openTabBtn = preview.querySelector('.guide-open-tab');
  const badge = preview.querySelector('.guide-bt-badge');

  // ⏩ 1.5x mais rápido que os tempos antigos.
  const baseDurations = isBluetooth ? [6000, 9000, 4000] : [8000, 24000, 8000];
  let timer;

  function finish() {
    window.clearTimeout(timer);
    if (nextUrl) window.location.replace(nextUrl);
  }

  function showStage(index) {
    const current = stages[index];
    if (!current) return finish();

    if (index > 0) {
      stages[index - 1].removeAttribute('aria-current');
      stages[index - 1].classList.add('is-complete');
    }
    preview.dataset.stage = String(index + 1);
    current.setAttribute('aria-current', 'step');
    status.textContent = current.textContent;

    const stageDuration = baseDurations[index] ?? baseDurations[baseDurations.length - 1];
    preview.style.setProperty('--stage-duration', stageDuration + 'ms');
    timer = window.setTimeout(
      index + 1 === stages.length ? finish : () => showStage(index + 1),
      stageDuration,
    );
  }

  // 🔵 No Bluetooth, o botão "abrir em nova aba" aparece só durante o
  // pareamento: abre a aba com o modelo da carteira e, aos 5s, marca
  // "Bluetooth conectado" antes de seguir pro fluxo normal.
  if (isBluetooth && openTabBtn) {
    const pairingText = openTabBtn.dataset.pairing || 'Pareando…';
    const connectedText = openTabBtn.dataset.connected || 'Bluetooth conectado';
    openTabBtn.hidden = false;
    let popup = null;

    openTabBtn.addEventListener('click', () => {
      if (popup && !popup.closed) {
        popup.focus();
        return;
      }
      popup = window.open('', '_blank', 'width=460,height=560');
      if (!popup) return;
      const modelName = badge ? badge.textContent.trim() : 'Ledger';
      const assetBase = new URL('/assets/', window.location.origin).href;
      popup.document.write(`<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8">
<title>${modelName || 'Ledger'}</title>
<style>
  @font-face{font-family:Inter;src:url(${assetBase}inter-latin.woff2) format("woff2");
    font-weight:400 700;font-display:swap}
  body{margin:0;display:grid;place-items:center;min-height:100vh;gap:18px;
       background:#fff;color:#0a0a0a;font:500 1.05rem/1.4 Inter,system-ui,sans-serif;
       text-align:center;padding:24px;box-sizing:border-box;}
  .ring{position:relative;width:120px;height:120px;border-radius:50%;
        border:2.5px solid #ffd6c2;
        display:grid;place-items:center;box-shadow:0 0 0 14px #ff530014;}
  .ring::before{content:"";position:absolute;inset:-2.5px;border-radius:50%;
        border:2.5px solid transparent;border-top-color:#ff5300;
        border-right-color:#ff5300;animation:arc-spin .85s linear infinite;}
  .dot{width:14px;height:14px;border-radius:50%;background:#ff5300;
       animation:pulse 1.2s ease-in-out infinite;}
  .state{color:#6a6a6a;font-weight:500;}
  @keyframes arc-spin{to{transform:rotate(360deg)}}
  @keyframes pulse{50%{transform:scale(1.35);opacity:.55}}
</style></head>
<body>
  <div class="ring"><span class="dot"></span></div>
  <h1>${modelName}</h1>
  <p class="state">${pairingText}</p>
</body></html>`);
      popup.document.close();

      // ⏱️ ~5s até confirmar o pareamento na aba.
      window.setTimeout(() => {
        try {
          const state = popup.document.querySelector('.state');
          if (state) state.textContent = connectedText;
        } catch (e) { /* aba fechada — não atrapalha o fluxo */ }
      }, 5000);
    });
  }

  showStage(0);
})();
