(() => {
  const main = document.querySelector('main');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const tablet = matchMedia('(min-width: 768px)');
  const laptop = matchMedia('(min-width: 1280px)');
  const section = main.querySelector('[data-narrative]');
  const stage = section.querySelector('.sticky');
  const heading = stage.querySelector('h2');
  const titleColumn = heading.parentElement;
  const copyColumn = titleColumn.nextElementSibling;
  const words = [...heading.children];
  const headline = main.querySelector('[data-benefits] h2');
  const lines = headline.querySelectorAll('[data-slide-from]');
  const track = main.querySelector('[data-benefits-track]');
  const still = main.querySelector('[data-benefits-still]');
  const film = track.querySelector('video');
  const fallbackImage = film.nextElementSibling;
  const captions = [...track.querySelectorAll('h3')].map(h => h.parentElement.parentElement);
  const hero = main.querySelector('[data-testid="homepage-hero"]');
  const accessBar = main.querySelector('[data-origin="homepage-sticky-cta"]');
  const footer = document.getElementById('footer');
  let furthest = 0;
  let previousProgress;
  let previousLayout;
  let collapsed = false;
  let headlineComplete = false;
  let frameId = 0;

  function fraction(value, from, to) {
    return Math.max(0, Math.min(1, (value - from) / (to - from)));
  }

  function paintNarrative() {
    const box = section.getBoundingClientRect();
    if (!collapsed && !reduced.matches && box.bottom <= 0) {
      // Release the sticky scene once it has passed without moving the article below it.
      const scrollBefore = scrollY;
      const heightBefore = document.documentElement.scrollHeight;
      collapsed = true;
      furthest = 0.85;
      section.setAttribute('data-complete', '');
      const removed = heightBefore - document.documentElement.scrollHeight;
      if (removed > 0) window.scrollTo({top: scrollBefore - removed, behavior: 'instant'});
    }
    if (!reduced.matches) {
      furthest = Math.max(furthest, Math.min(0.85, (innerHeight - box.top) / box.height));
    }
    const progress = reduced.matches ? 0.85 : furthest;
    const layout = reduced.matches ? 'static' : laptop.matches ? 'desktop' : tablet.matches ? 'tablet' : 'phone';
    if (progress === previousProgress && layout === previousLayout) return;
    previousProgress = progress;
    previousLayout = layout;
    const dark = fraction(progress, 0, 0.28);
    // The production transition blends the light and dark surfaces in linear light.
    const channels = [244, 245, 247].map((from, index) => {
      const to = [29, 31, 35][index];
      return Math.round(Math.sqrt((1 - dark) * from * from + dark * to * to));
    });
    stage.style.backgroundColor = 'rgb(' + channels.join(' ') + ')';
    words.forEach((word, index) => {
      const start = 0.18 + 0.32 * index / words.length;
      const opacity = fraction(progress, start, start + 0.32 / words.length);
      word.style.opacity = String(index === words.length - 1 ? opacity * opacity : opacity);
    });
    const titleShift = fraction(progress, 0.50, 0.58);
    const entryX = laptop.matches ? 33.33 : 30;
    titleColumn.style.transform = tablet.matches
      ? 'translateX(' + entryX * (1 - titleShift) + '%)'
      : 'translateY(' + (reduced.matches ? 0 : -40 * titleShift) + '%)';
    const copyReveal = fraction(progress, 0.54, 0.72);
    const distance = 30 * (1 - copyReveal);
    copyColumn.style.transform = tablet.matches ? 'translateX(' + distance + '%)' : 'translateY(' + distance + '%)';
    copyColumn.style.opacity = String(copyReveal);
  }

  function paintHeadline() {
    if (headlineComplete && !reduced.matches) return;
    const box = headline.getBoundingClientRect();
    const progress = reduced.matches ? 1 : fraction(innerHeight - box.top, 0, innerHeight / 2 + box.height);
    lines.forEach(line => {
      const direction = line.dataset.slideFrom === 'left' ? -1 : 1;
      line.style.transform = 'translateX(' + direction * (1 - progress) * 100 + 'vw)';
      line.style.opacity = String(progress);
    });
    if (progress === 1 && !reduced.matches) headlineComplete = true;
  }

  // Leave time for the device to enter the frame before revealing each caption.
  const captionStarts = [0.02, 0.22, 0.44, 0.66, 0.88];
  function paintBenefits() {
    if (track.hidden) return;
    const rect = track.getBoundingClientRect();
    if (rect.bottom < 0 || rect.top > innerHeight) return;
    const raw = fraction(-rect.top, 0, rect.height - innerHeight);
    const progress = fraction(raw, laptop.matches ? 0.03 : 0.12, 1);
    if (Number.isFinite(film.duration) && !film.seeking) {
      const target = Math.min(film.duration - 0.001, film.duration * progress);
      if (Math.abs(film.currentTime - target) > 0.03) film.currentTime = target;
    }
    captions.forEach((caption, index) => {
      const start = captionStarts[index % 4];
      const end = captionStarts[index % 4 + 1];
      const opacity = Math.min(fraction(progress, start, start + 0.08), 1 - fraction(progress, end - 0.08, end));
      caption.style.opacity = String(opacity);
    });
  }

  function paint() {
    frameId = 0;
    paintNarrative();
    paintHeadline();
    paintBenefits();
    const showAccessBar = hero.getBoundingClientRect().bottom < 0 && footer.getBoundingClientRect().top > innerHeight;
    accessBar.classList.toggle('content-cta-visible', showAccessBar);
    accessBar.inert = !showAccessBar;
  }
  function schedulePaint() {
    if (!frameId) frameId = requestAnimationFrame(paint);
  }
  function setMode() {
    const showStill = reduced.matches || navigator.connection?.saveData || Boolean(film.error);
    track.hidden = Boolean(showStill);
    still.hidden = !showStill;
    section.toggleAttribute('data-animated', !reduced.matches);
    paint();
  }

  function initParallax() {
    const coins = [...main.querySelectorAll('.scroll-parallax-y')];
    const observer = new IntersectionObserver(entries => {
      for (const entry of entries) {
        if (!entry.isIntersecting && entry.boundingClientRect.bottom <= 0) {
          entry.target.classList.add('scroll-animation-frozen');
          observer.unobserve(entry.target);
        }
      }
    });
    coins.forEach(coin => observer.observe(coin));
  }

  function initClosingLink() {
    const block = main.querySelector('[data-take-control-stage]');
    const link = block.querySelector('a');
    const rows = block.querySelectorAll('p');
    const offsets = [2.54, 2.38, 2.18, 2, 1.46, 0.74];
    rows.forEach((row, index) => row.style.setProperty('--fold-distance', offsets[index] + 'em'));
    let colorTimer, activeTimer;
    function finish() {
      clearTimeout(colorTimer);
      clearTimeout(activeTimer);
      block.dataset.takeControlStage = 'active';
    }
    const observer = new IntersectionObserver(entries => {
      if (!entries.some(entry => entry.isIntersecting)) return;
      observer.disconnect();
      if (reduced.matches || block.dataset.takeControlStage === 'active') return finish();
      block.dataset.takeControlStage = 'merged';
      colorTimer = setTimeout(() => { block.dataset.takeControlStage = 'colored'; }, 1200);
      activeTimer = setTimeout(finish, 2400);
    });
    observer.observe(block.querySelector('.h-px'));
    link.addEventListener('focus', finish);
    if (reduced.matches) finish();
    reduced.addEventListener('change', () => { if (reduced.matches) finish(); });
  }

  film.muted = true;
  if (!reduced.matches && hero.getBoundingClientRect().bottom > 0) {
    hero.setAttribute('data-before-entrance', '');
    requestAnimationFrame(() => requestAnimationFrame(() => hero.removeAttribute('data-before-entrance')));
  }
  film.addEventListener('loadeddata', () => {
    fallbackImage.classList.remove('opacity-100');
    fallbackImage.classList.add('opacity-0');
    schedulePaint();
  });
  film.addEventListener('error', setMode);
  film.addEventListener('seeked', schedulePaint);
  reduced.addEventListener('change', setMode);
  navigator.connection?.addEventListener('change', setMode);
  window.addEventListener('scroll', schedulePaint, {passive: true});
  window.addEventListener('resize', schedulePaint);
  window.addEventListener('pageshow', schedulePaint);
  initParallax();
  initClosingLink();
  setMode();
})();
