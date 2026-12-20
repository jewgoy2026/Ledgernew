(() => {
  const panel = document.querySelector('.guide-owned');
  if (!panel) return;
  const cta = panel.querySelector('.guide-owned-cta');

  // O aparelho já chega conectado: marca o passo como verificado e deixa o
  // único CTA ("Verify and Continue") seguir direto pra coleta das palavras.
  panel.dataset.connected = 'true';

  let done = false;
  cta?.addEventListener('click', event => {
    if (done) {
      event.preventDefault();
      return;
    }
    done = true;
    panel.classList.add('is-verified');
  });
})();
