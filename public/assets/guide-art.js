(() => {
  const scene = document.querySelector('.guide-intro-art');
  if (!scene) return;

  const toggle = scene.querySelector('.guide-motion-toggle');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let paused = false;

  function update() {
    scene.toggleAttribute('data-animated', !reducedMotion.matches);
    scene.toggleAttribute('data-paused', paused);
    toggle.hidden = reducedMotion.matches;
    const action = paused ? toggle.dataset.play : toggle.dataset.pause;
    toggle.setAttribute('aria-label', action);
    toggle.title = action;
  }

  toggle.addEventListener('click', () => {
    paused = !paused;
    update();
  });
  reducedMotion.addEventListener('change', update);
  update();
})();
