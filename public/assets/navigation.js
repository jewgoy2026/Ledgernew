(() => {
    const nav = document.getElementById('nav-header');
    if (!nav) return;

    const promotion = document.querySelector('.shell-promotion');
    const offer = promotion.querySelector('.shell-offer');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function sizeAnnouncement() {
        // Measure the copy without the padding used to separate its moving repetitions.
        const padding = getComputedStyle(offer);
        const copyWidth = offer.getBoundingClientRect().width -
            parseFloat(padding.paddingLeft) - parseFloat(padding.paddingRight);
        promotion.toggleAttribute('data-marquee', !reducedMotion.matches && copyWidth > promotion.clientWidth);
    }
    const bannerObserver = new ResizeObserver(sizeAnnouncement);
    bannerObserver.observe(promotion);
    bannerObserver.observe(offer);
    reducedMotion.addEventListener('change', sizeAnnouncement);

    const desktop = window.matchMedia('(min-width: 80em)');
    const mobileTrigger = nav.querySelector('.shell-mobile-button');
    const menu = nav.querySelector('.shell-menu');
    const dropdowns = [...nav.querySelectorAll('.shell-drop')];
    const footerGroups = [...document.querySelectorAll('.shell-footer-list')];
    const search = document.getElementById('shell-search-dialog');
    const query = search.querySelector('input');
    const results = [...search.querySelectorAll('li')];
    const empty = document.getElementById('shell-empty');
    let leaveTimer;

    function closeDropdowns(except) {
        dropdowns.forEach(group => { if (group !== except) group.open = false; });
    }

    function toggleMobile(open) {
        nav.toggleAttribute('data-mobile-open', open);
        menu.inert = !desktop.matches && !open;
        mobileTrigger.setAttribute('aria-expanded', String(open));
        mobileTrigger.setAttribute('aria-label', open ? mobileTrigger.dataset.labelClose : mobileTrigger.dataset.labelOpen);
        mobileTrigger.querySelector('use').setAttribute('href', open ? '#shell-close-icon' : '#shell-menu-icon');
        if (!open) closeDropdowns();
    }

    function syncLayout() {
        toggleMobile(false);
        footerGroups.forEach(group => {
            group.open = desktop.matches;
            group.querySelector('summary').tabIndex = desktop.matches ? -1 : 0;
        });
    }

    mobileTrigger.addEventListener('click', () => toggleMobile(!nav.hasAttribute('data-mobile-open')));
    document.addEventListener('pointerdown', event => {
        if (event.target === nav || !nav.contains(event.target)) toggleMobile(false);
    });
    nav.addEventListener('focusout', event => {
        if (event.relatedTarget && !nav.contains(event.relatedTarget)) toggleMobile(false);
    });

    dropdowns.forEach(group => {
        group.addEventListener('toggle', () => { if (group.open) closeDropdowns(group); });
        if (!group.hasAttribute('data-shell-hover')) return;
        let openedByHover = false;
        group.querySelector('summary').addEventListener('click', event => {
            if (openedByHover && event.detail !== 0 && group.open) {
                event.preventDefault();
                openedByHover = false;
            }
        });
        group.addEventListener('pointerenter', event => {
            if (!desktop.matches || event.pointerType !== 'mouse') return;
            clearTimeout(leaveTimer);
            closeDropdowns(group);
            openedByHover = !group.open;
            group.open = true;
        });
        group.addEventListener('pointerleave', () => {
            if (desktop.matches) leaveTimer = setTimeout(() => { group.open = false; }, 170);
        });
        group.addEventListener('focusout', event => {
            if (event.relatedTarget && !group.contains(event.relatedTarget)) group.open = false;
        });
    });

    nav.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        const group = dropdowns.find(item => item.open);
        if (group) {
            group.open = false;
            group.querySelector('summary').focus();
        } else if (nav.hasAttribute('data-mobile-open')) {
            toggleMobile(false);
            mobileTrigger.focus();
        }
    });

    footerGroups.forEach(group => {
        group.querySelector('summary').addEventListener('click', event => {
            if (desktop.matches) event.preventDefault();
        });
    });

    const localeLinks = [...nav.querySelectorAll('[data-switch-locale]')];
    function preserveSection() {
        localeLinks.forEach(link => { link.hash = window.location.hash; });
    }
    preserveSection();
    window.addEventListener('hashchange', preserveSection);

    const language = document.documentElement.lang;
    const fold = value => value.toLocaleLowerCase(language).normalize('NFKD').replace(/\p{Mark}/gu, '');
    const searchable = results.map(item => fold(item.textContent + ' ' + item.dataset.searchDescription));

    function filterPages() {
        const words = fold(query.value.trim()).split(/\s+/);
        let count = 0;
        results.forEach((item, index) => {
            const matches = words.every(word => searchable[index].includes(word));
            item.hidden = !matches;
            if (matches) count++;
        });
        empty.hidden = count !== 0;
    }

    nav.querySelector('.shell-search-button').addEventListener('click', () => {
        toggleMobile(false);
        query.value = '';
        filterPages();
        search.showModal();
        query.focus();
    });
    query.addEventListener('input', filterPages);
    search.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            event.preventDefault();
            search.close();
        }
    });
    search.querySelector('[data-dialog-close]').addEventListener('click', () => search.close());
    search.addEventListener('click', event => {
        if (event.target !== search) return;
        const rect = search.getBoundingClientRect();
        if (event.clientX < rect.left || event.clientX > rect.right ||
            event.clientY < rect.top || event.clientY > rect.bottom) search.close();
    });

    desktop.addEventListener('change', syncLayout);
    syncLayout();
})();
