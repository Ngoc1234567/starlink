document.documentElement.classList.add('js');

const navigation = document.querySelector('.site-navigation');
const mobileToggle = document.querySelector('.mobile-toggle');
const search = document.querySelector('.header-search');
const submenuButtons = [];
const hoverMenu = window.matchMedia('(min-width: 961px) and (hover: hover)');

function setMobile(open) {
    navigation?.classList.toggle('is-open', open);
    mobileToggle?.setAttribute('aria-expanded', String(open));
}

function setSubmenu(button, open) {
    button.setAttribute('aria-expanded', String(open));
    button.parentElement.classList.toggle('sub-open', open);
}

mobileToggle?.addEventListener('click', () => {
    const open = mobileToggle.getAttribute('aria-expanded') !== 'true';
    setMobile(open);
    if (!open && search) search.open = false;
});

navigation?.querySelectorAll('.menu-item-has-children').forEach((item, index) => {
    const submenu = item.querySelector(':scope > .sub-menu');
    const link = item.querySelector(':scope > a');
    if (!submenu || !link) return;
    submenu.id = 'dvsl-submenu-' + index;
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'sub-toggle';
    button.setAttribute('aria-label', 'Các nhóm gói của ' + link.textContent.trim());
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-controls', submenu.id);
    button.innerHTML = '<svg aria-hidden="true" viewBox="0 0 24 24" class="icon" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>';
    submenu.before(button);
    submenuButtons.push(button);
    button.addEventListener('click', () => {
        const open = button.getAttribute('aria-expanded') !== 'true';
        submenuButtons.forEach(other => setSubmenu(other, other === button && open));
    });
    item.addEventListener('pointerenter', event => {
        if (hoverMenu.matches && event.pointerType === 'mouse') {
            submenuButtons.forEach(other => setSubmenu(other, other === button));
        }
    });
    item.addEventListener('pointerleave', event => {
        if (hoverMenu.matches && event.pointerType === 'mouse' && !item.contains(document.activeElement)) {
            setSubmenu(button, false);
        }
    });
    link.addEventListener('keydown', event => {
        if (event.key !== 'ArrowDown' || !hoverMenu.matches) return;
        event.preventDefault();
        submenuButtons.forEach(other => setSubmenu(other, other === button));
        submenu.querySelector('a')?.focus();
    });
});

search?.addEventListener('toggle', () => {
    if (search.open) search.querySelector('input')?.focus();
});

document.addEventListener('click', event => {
    if (search?.open && !search.contains(event.target)) search.open = false;
    submenuButtons.forEach(button => {
        if (!button.parentElement.contains(event.target)) setSubmenu(button, false);
    });

    const link = event.target.closest('[data-focus-form]');
    const target = link ? document.querySelector('#tu-van input[type=tel]') : null;
    if (target && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
        event.preventDefault();
        if (location.hash !== link.hash) history.pushState(null, '', link.hash);
        document.getElementById('tu-van').scrollIntoView();
        target.focus({preventScroll: true});
    }
});

document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (search?.open) {
        search.open = false;
        search.querySelector('summary')?.focus();
        return;
    }
    const openSubmenu = submenuButtons.find(button => button.getAttribute('aria-expanded') === 'true');
    if (openSubmenu) {
        setSubmenu(openSubmenu, false);
        openSubmenu.focus();
        return;
    }
    if (mobileToggle?.getAttribute('aria-expanded') === 'true') {
        setMobile(false);
        mobileToggle.focus();
    }
});

document.addEventListener('submit', event => {
    if (event.target.matches('.wpcf7-form.submitting')) {
        event.preventDefault();
        event.stopImmediatePropagation();
    }
}, true);

document.addEventListener('wpcf7submit', event => {
    const support = event.target.nextElementSibling;
    if (support?.matches('.form-support')) {
        support.hidden = !['mail_failed', 'spam', 'aborted'].includes(event.detail.status);
    }
});

const heroCarousel = document.querySelector('[data-hero-carousel]');
if (heroCarousel) {
    const slides = Array.from(heroCarousel.querySelectorAll('.hero-slide'));
    const dots = Array.from(heroCarousel.querySelectorAll('.hero-carousel-dot'));
    const controls = heroCarousel.querySelector('.hero-carousel-controls');
    const status = heroCarousel.querySelector('[role="status"]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let current = 0;
    let timer;

    function scheduleSlide() {
        window.clearTimeout(timer);
        if (!document.hidden && !controls.querySelector(':focus-visible')) {
            timer = window.setTimeout(() => showSlide(current + 1), 5000);
        }
    }

    function showSlide(index, announce = false) {
        const next = (index + slides.length) % slides.length;
        if (next !== current) {
            slides[current].hidden = true;
            dots[current].removeAttribute('aria-current');
            current = next;
            slides[current].hidden = false;
            dots[current].setAttribute('aria-current', 'true');
            if (!reducedMotion.matches) {
                slides[current].animate([{ opacity: 0.6 }, { opacity: 1 }], { duration: 240 });
            }
        }
        if (announce) status.textContent = slides[current].getAttribute('aria-label');
        scheduleSlide();
    }

    dots.forEach((dot, index) => dot.addEventListener('click', () => showSlide(index, true)));
    heroCarousel.querySelector('.hero-carousel-prev').addEventListener('click', () => showSlide(current - 1, true));
    heroCarousel.querySelector('.hero-carousel-next').addEventListener('click', () => showSlide(current + 1, true));
    controls.addEventListener('focusin', scheduleSlide);
    controls.addEventListener('focusout', () => window.queueMicrotask(scheduleSlide));
    document.addEventListener('visibilitychange', scheduleSlide);
    controls.hidden = false;
    scheduleSlide();
}

const pageContent = document.querySelector('#noi-dung');
if (pageContent && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const revealObserver = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.add('is-content-revealed');
            revealObserver.unobserve(entry.target);
        }
    }, { rootMargin: '0px 0px -24px', threshold: 0.1 });

    const revealTargets = [
        '.hero-copy > *', '.page-lead > .wrap > :is(h1,p)', '.not-found > h1', '.section-heading',
        '.provider-featured-intro', '.provider-group-heading', '.provider-promotion',
        '.provider-tile', '.plan-card', '.image-card', '.coverage-tile', '.area-tile', '.reason',
        '.article-header', '.article-cta', '.featured-article', '.featured-list > article',
        '.quick-panel', '.form-card > h2', '.contact-aside',
    ];
    pageContent.querySelectorAll(revealTargets.join(', ')).forEach(element => revealObserver.observe(element));
}
