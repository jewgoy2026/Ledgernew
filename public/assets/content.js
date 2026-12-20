(() => {
  const main = document.querySelector('main');
  if (!main) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const scrollMode = () => reducedMotion.matches ? 'instant' : 'smooth';

  function initAccordions() {
    const entries = new Map();
    main.querySelectorAll('[data-testid="accordion-link"]').forEach((button, index) => {
      const row = button.parentElement;
      const panel = document.getElementById(button.getAttribute('aria-controls')) ||
        row.querySelector('.ui-transition-expand');
      if (!panel) return;
      if (!panel.id) panel.id = 'answer-' + index;
      button.setAttribute('aria-controls', panel.id);
      function setOpen(open) {
        button.setAttribute('aria-expanded', String(open));
        panel.inert = !open;
        panel.classList.toggle('grid-rows-[0fr]', !open);
        panel.classList.toggle('grid-rows-[1fr]', open);
        panel.classList.toggle('opacity-0', !open);
        panel.classList.toggle('opacity-100', open);
        panel.classList.toggle('pointer-events-none', !open);
        const icon = row.querySelector('[data-testid="@icon/CaretDown"],[data-testid="@icon/CaretRight"]');
        if (icon) icon.style.rotate = open ? (icon.dataset.testid.endsWith('Down') ? '180deg' : '-90deg') : '0deg';
        if (icon) icon.classList.remove('rotate-0', 'rotate-90', 'rotate-180');
      }
      entries.set(button, setOpen);
      setOpen(button.getAttribute('aria-expanded') === 'true');
      button.addEventListener('click', () => {
        const opening = button.getAttribute('aria-expanded') !== 'true';
        if (opening) {
          for (const [other, close] of entries) {
            if (other !== button && other.parentElement.parentElement === row.parentElement) close(false);
          }
        }
        setOpen(opening);
      });
    });
  }

  function initCarousels() {
    const viewports = main.querySelectorAll('.embla__viewport');
    for (const viewport of viewports) {
      const track = viewport.querySelector('.embla__container');
      if (!track || !track.children.length) continue;
      let scope = viewport.closest('.embla');
      while (scope.parentElement !== main && scope.parentElement.querySelectorAll('.embla__viewport').length === 1) {
        scope = scope.parentElement;
      }
      const arrows = scope.querySelectorAll('button[data-slide-direction]');
      const update = () => {
        const end = viewport.scrollWidth - viewport.clientWidth;
        for (const button of arrows) {
          const previous = button.dataset.slideDirection === 'previous';
          button.disabled = previous ? viewport.scrollLeft < 2 : viewport.scrollLeft >= end - 2;
          button.setAttribute('aria-disabled', String(button.disabled));
        }
      };
      for (const button of arrows) {
        button.addEventListener('click', () => {
          const previous = button.dataset.slideDirection === 'previous';
          const current = viewport.scrollLeft;
          const start = track.firstElementChild.getBoundingClientRect().left;
          const positions = Array.from(track.children, slide => slide.getBoundingClientRect().left - start);
          const position = previous
            ? positions.reverse().find(value => value < current - 3) ?? 0
            : positions.find(value => value > current + 3) ?? viewport.scrollWidth;
          viewport.scrollTo({left: position, behavior: scrollMode()});
        });
      }
      viewport.addEventListener('scroll', update, {passive: true});
      new ResizeObserver(update).observe(viewport);
      update();
    }
  }

  function initHistory() {
    const section = main.querySelector('[data-origin="homepage-about-us"]');
    const first = section?.querySelector('button[data-history-slide]');
    if (!first) return;
    const track = first.parentElement.parentElement.parentElement;
    const viewport = track.parentElement;
    const copy = viewport.nextElementSibling;
    const descriptions = Array.from(copy.children);
    const cards = Array.from(track.children);
    const count = descriptions.length;
    const template = track.querySelector('.pointer-events-none.absolute.bottom-4');
    if (!template || !count || cards.length < count * 3) return;

    // Keep the surrounding copies so the strip can glide across either end.
    const middle = Math.floor(cards.length / count / 2) * count;
    let active = middle;
    let previous;
    let sizes;
    let contentWidth;
    viewport.dataset.history = '';
    const buttons = cards.map(card => card.querySelector('button'));
    const captions = cards.map((card, index) => {
      const caption = template.cloneNode(false);
      caption.removeAttribute('style');
      caption.classList.add('history-caption');
      const inner = template.firstElementChild.cloneNode(true);
      const description = descriptions[index % count];
      Array.from(inner.children).forEach((node, i) => {
        node.textContent = description.children[i].textContent;
      });
      inner.removeAttribute('style');
      caption.append(inner);
      card.querySelector('.pointer-events-none.absolute.bottom-4')?.remove();
      card.firstElementChild.append(caption);
      return caption;
    });

    function layout(animate) {
      const moving = animate && !reducedMotion.matches;
      viewport.toggleAttribute('data-history-moving', moving);
      let offset = 0;
      cards.forEach((card, i) => {
        const distance = i - active;
        const slot = (distance % sizes.length + sizes.length) % sizes.length;
        const visible = distance >= 0 && distance < sizes.length;
        const selected = i === active;
        if (i < active) offset += sizes[slot];
        card.style.flexBasis = sizes[slot] + '%';
        card.classList.toggle('z-10', selected);
        card.classList.toggle('z-0', !selected);
        card.firstElementChild.classList.toggle('rounded-r-none', distance === sizes.length - 1);
        card.setAttribute('aria-hidden', String(!visible));
        buttons[i].tabIndex = visible ? 0 : -1;
        buttons[i].setAttribute('aria-pressed', String(selected));
        if (selected) buttons[i].setAttribute('aria-current', 'true');
        else buttons[i].removeAttribute('aria-current');
        captions[i].classList.toggle('history-selected', selected);
        captions[i].classList.toggle('history-departing', moving && i === previous);
      });
      track.style.transform = 'translate3d(' + -Math.round(contentWidth * offset / 100) + 'px, 0, 0)';
    }

    function measure() {
      const tablet = window.matchMedia('(min-width: 48rem)').matches;
      sizes = window.matchMedia('(min-width: 80rem)').matches ? [70, 20, 10] : [90, 10];
      contentWidth = track.clientWidth - parseFloat(getComputedStyle(track).paddingLeft);
      const activeWidth = contentWidth * sizes[0] / 100;
      const captionWidth = Math.min(720, (activeWidth - (tablet ? 48 : 24)) * (tablet ? .82 : .92));
      viewport.style.setProperty('--history-caption-width', captionWidth + 'px');
      descriptions.forEach(node => { node.style.width = captionWidth + 'px'; });
      const height = Math.max(...descriptions.map(node => node.offsetHeight));
      viewport.style.setProperty('--history-copy-height', height + 'px');
      layout(false);
    }

    function move(delta, focus = false) {
      if (!delta) return;
      if (active < count || active >= cards.length - count) {
        active = middle + active % count;
        layout(false);
        track.getBoundingClientRect(); // Commit the identical middle copy before the next transition.
      }
      previous = active;
      active += delta;
      if (focus) buttons[active].focus({preventScroll: true});
      layout(true);
    }

    buttons.forEach((button, index) => {
      button.addEventListener('click', () => move(index - active, true));
    });
    section.querySelector('[data-slide-direction="previous"]')?.addEventListener('click', () => move(-1));
    section.querySelector('[data-slide-direction="next"]')?.addEventListener('click', () => move(1));
    viewport.addEventListener('keydown', event => {
      const delta = {ArrowLeft: -1, ArrowRight: 1, Home: -(active % count), End: count - 1 - active % count}[event.key];
      if (delta === undefined) return;
      event.preventDefault();
      move(delta, true);
    });

    let start;
    viewport.addEventListener('touchstart', event => {
      start = event.touches.length === 1 ? event.touches[0] : null;
    }, {passive: true});
    viewport.addEventListener('touchcancel', () => { start = null; });
    viewport.addEventListener('touchend', event => {
      if (!start) return;
      const dx = event.changedTouches[0].clientX - start.clientX;
      const dy = event.changedTouches[0].clientY - start.clientY;
      start = null;
      if (Math.abs(dx) <= Math.max(40, Math.abs(dy))) return;
      if (event.cancelable) event.preventDefault();
      move(dx < 0 ? 1 : -1);
    }, {passive: false});

    measure();
    new ResizeObserver(measure).observe(viewport);
    document.fonts.ready.then(measure);
    reducedMotion.addEventListener('change', measure);
  }

  function initFeatures() {
    for (const button of main.querySelectorAll('[data-feature-card]')) {
      const expanded = button.querySelector('template[data-feature-expanded]');
      if (!expanded) continue;
      const front = button.firstElementChild;
      const back = expanded.content.firstElementChild.cloneNode(true);
      button.setAttribute('aria-expanded', 'false');
      button.addEventListener('click', () => {
        const open = button.getAttribute('aria-expanded') !== 'true';
        (open ? front : back).replaceWith(open ? back : front);
        button.setAttribute('aria-expanded', String(open));
        button.setAttribute('aria-label', open ? button.dataset.openLabel : button.dataset.closedLabel);
      });
    }
    const dialog = main.querySelector('dialog');
    const trigger = main.querySelector('[data-open-features]');
    if (dialog && trigger) {
      dialog.removeAttribute('open');
      trigger.addEventListener('click', () => dialog.showModal());
      dialog.querySelector('[data-testid="modal-close"]')?.addEventListener('click', () => dialog.close());
      dialog.addEventListener('click', e => {
        if (e.target === dialog) dialog.close();
      });
    }
    const list = main.querySelector('[data-disclosures]');
    const more = main.querySelector('[data-load-disclosures]');
    if (list && more) {
      const rows = [...list.children];
      let shown = 0;
      const show = count => {
        shown = Math.min(count, rows.length);
        rows.forEach((row, index) => { row.hidden = index >= shown; });
        more.hidden = shown === rows.length;
      };
      more.addEventListener('click', () => {
        const firstNew = rows[shown]?.querySelector('a');
        show(shown + 12);
        firstNew?.focus({preventScroll: true});
      });
      show(6);
    }
  }

  function initVideos() {
    const hero = main.querySelector('video[data-hero-video]');
    if (hero) {
      const mobile = window.matchMedia('(max-width: 767px)');
      hero.addEventListener('loadeddata', () => hero.setAttribute('data-frame-ready', ''));
      hero.addEventListener('error', () => hero.removeAttribute('data-frame-ready'));
      const change = () => {
        const url = mobile.matches ? hero.dataset.mobile : hero.dataset.desktop;
        if (url && url !== hero.getAttribute('src') && !reducedMotion.matches) {
          hero.removeAttribute('data-frame-ready');
          hero.src = url;
        }
      };
      mobile.addEventListener('change', change);
      reducedMotion.addEventListener('change', change);
      change();
    }
    const automatic = Array.from(main.querySelectorAll('video[autoplay],video[data-hero-video]'));
    const visible = new Set();
    const update = video => {
      if (!visible.has(video) || document.hidden || reducedMotion.matches) video.pause();
      else video.play().catch(() => {});
    };
    const observer = new IntersectionObserver(entries => {
      for (const entry of entries) {
        if (entry.isIntersecting) visible.add(entry.target);
        else visible.delete(entry.target);
        update(entry.target);
      }
    });
    for (const video of automatic) {
      video.autoplay = false;
      video.muted = true;
      observer.observe(video);
    }
    const refresh = () => automatic.forEach(update);
    document.addEventListener('visibilitychange', refresh);
    reducedMotion.addEventListener('change', refresh);
    for (const video of main.querySelectorAll('video')) {
      if (video.closest('[data-benefits]')) continue;
      const player = video.parentElement;
      const play = player.querySelector('button[data-play-video]');
      if (play) {
        play.addEventListener('click', () => {
          video.controls = true;
          video.play().catch(() => { play.hidden = false; });
        });
        video.addEventListener('play', () => { play.hidden = true; });
        video.addEventListener('ended', () => { play.hidden = false; });
      }
      const speaker = player.querySelector('[data-testid="@icon/SpeakerSimpleXFilled"]')?.parentElement;
      if (speaker && speaker.tagName === 'DIV') {
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = speaker.className;
        toggle.append(...speaker.childNodes);
        const mutedIcon = toggle.querySelector('svg');
        const audibleIcon = mutedIcon.cloneNode(false);
        audibleIcon.removeAttribute('data-testid');
        const paths = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        paths.setAttribute('d', 'M9 4 5 7H2v6h3l4 3z M12 7a4 4 0 0 1 0 6 M14 4a8 8 0 0 1 0 12');
        paths.setAttribute('fill', 'none');
        paths.setAttribute('stroke', 'currentColor');
        paths.setAttribute('stroke-width', '1.6');
        paths.setAttribute('stroke-linejoin', 'round');
        paths.setAttribute('stroke-linecap', 'round');
        audibleIcon.append(paths);
        toggle.append(audibleIcon);
        speaker.replaceWith(toggle);
        const updateSound = () => {
          toggle.setAttribute('aria-label', video.muted ? document.body.dataset.unmute : document.body.dataset.mute);
          toggle.setAttribute('aria-pressed', String(!video.muted));
          mutedIcon.style.display = video.muted ? '' : 'none';
          audibleIcon.style.display = video.muted ? 'none' : '';
        };
        toggle.addEventListener('click', () => {
          video.muted = !video.muted;
          if (!video.muted) video.play().catch(() => {});
          updateSound();
        });
        updateSound();
      }
    }
  }

  initAccordions();
  initCarousels();
  initHistory();
  initFeatures();
  initVideos();
})();
