(function () {
  'use strict';
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));

  let spaBusy = false;
  let sliderTimer = null;

  function setDrawer(open) {
    const d = $('#mobileDrawer');
    const b = $('#mobileBackdrop');
    const t = $('#mobileToggle');
    if (!d) return;
    d.classList.toggle('open', !!open);
    b?.classList.toggle('open', !!open);
    document.body.classList.toggle('menu-open', !!open);
    t?.setAttribute('aria-expanded', open ? 'true' : 'false');
    d.setAttribute('aria-hidden', open ? 'false' : 'true');
  }

  function closeSearch() {
    $('#searchPanel')?.classList.remove('open');
    if (!$('#mobileDrawer')?.classList.contains('open')) {
      document.body.classList.remove('menu-open');
    }
  }

  function openSearch() {
    const panel = $('#searchPanel');
    const input = $('#siteSearch');
    panel?.classList.add('open');
    document.body.classList.add('menu-open');
    setTimeout(() => input?.focus(), 50);
  }

  function bindChrome() {
    const mt = $('#mobileToggle');
    const mc = $('#mobileClose');
    const mb = $('#mobileBackdrop');
    if (mt && !mt.dataset.bound) {
      mt.dataset.bound = '1';
      mt.addEventListener('click', () => setDrawer(true));
    }
    if (mc && !mc.dataset.bound) {
      mc.dataset.bound = '1';
      mc.addEventListener('click', () => setDrawer(false));
    }
    if (mb && !mb.dataset.bound) {
      mb.dataset.bound = '1';
      mb.addEventListener('click', () => setDrawer(false));
    }
    const st = $('#searchToggle');
    const sc = $('#searchClose');
    const panel = $('#searchPanel');
    if (st && !st.dataset.bound) {
      st.dataset.bound = '1';
      st.addEventListener('click', e => {
        e.preventDefault();
        panel?.classList.contains('open') ? closeSearch() : openSearch();
      });
    }
    if (sc && !sc.dataset.bound) {
      sc.dataset.bound = '1';
      sc.addEventListener('click', e => { e.preventDefault(); closeSearch(); });
    }
    if (panel && !panel.dataset.bound) {
      panel.dataset.bound = '1';
      panel.addEventListener('click', e => { if (e.target === panel) closeSearch(); });
    }
  }

  function slider() {
    if (sliderTimer) {
      clearInterval(sliderTimer);
      sliderTimer = null;
    }
    const slides = $$('.home-hero-slide, .sb-hero-slide');
    const dots = $$('.home-hero-dot, .sb-hero-dot');
    if (!slides.length) return;
    let i = slides.findIndex(s => s.classList.contains('active'));
    if (i < 0) i = 0;
    const show = n => {
      i = (n + slides.length) % slides.length;
      slides.forEach((s, k) => s.classList.toggle('active', k === i));
      dots.forEach((d, k) => d.classList.toggle('active', k === i));
    };
    const prev = $('.home-hero-prev, .sb-hero-prev');
    const next = $('.home-hero-next, .sb-hero-next');
    if (prev) prev.onclick = () => show(i - 1);
    if (next) next.onclick = () => show(i + 1);
    dots.forEach((d, k) => { d.onclick = () => show(k); });
    if (slides.length > 1) {
      sliderTimer = setInterval(() => show(i + 1), 6000);
    }
  }

  function progress() {
    const bar = $('#siteProgress');
    if (!bar || bar.dataset.bound) return;
    bar.dataset.bound = '1';
    const onScroll = () => {
      const h = document.documentElement;
      const max = h.scrollHeight - h.clientHeight;
      bar.style.width = (max > 0 ? (h.scrollTop / max) * 100 : 0) + '%';
    };
    addEventListener('scroll', onScroll, { passive: true });
  }

  function isInternal(url) {
    try {
      const u = new URL(url, location.origin);
      if (u.origin !== location.origin) return false;
      if (u.pathname.startsWith('/admin')) return false;
      if (/\.(pdf|zip|png|jpe?g|webp|gif|svg|css|js|xml|txt|ico)$/i.test(u.pathname)) return false;
      if (u.protocol === 'mailto:' || u.protocol === 'tel:') return false;
      return true;
    } catch (_) {
      return false;
    }
  }

  function markLinks(scope) {
    const root = scope || document;
    root.querySelectorAll('a[href]').forEach(a => {
      const href = a.getAttribute('href') || '';
      if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
      if (a.target === '_blank' || a.hasAttribute('download')) return;
      if (!isInternal(a.href)) {
        a.removeAttribute('data-spa2');
        return;
      }
      a.setAttribute('data-spa', '');
    });
  }

  function updateHead(doc, url) {
    const nt = doc.querySelector('title');
    if (nt) document.title = nt.textContent || document.title;
    const nd = doc.querySelector('meta[name="description"]');
    const cd = document.querySelector('meta[name="description"]');
    if (nd && cd) cd.setAttribute('content', nd.getAttribute('content') || '');
    const nc = doc.querySelector('link[rel="canonical"]');
    let cc = document.querySelector('link[rel="canonical"]');
    if (nc) {
      if (!cc) {
        cc = document.createElement('link');
        cc.rel = 'canonical';
        document.head.appendChild(cc);
      }
      cc.setAttribute('href', nc.getAttribute('href') || url);
    }
    // hreflang
    doc.querySelectorAll('link[rel="alternate"][hreflang]').forEach(n => {
      const hl = n.getAttribute('hreflang');
      let el = document.querySelector('link[rel="alternate"][hreflang="' + hl + '"]');
      if (!el) {
        el = document.createElement('link');
        el.rel = 'alternate';
        el.hreflang = hl;
        document.head.appendChild(el);
      }
      el.setAttribute('href', n.getAttribute('href') || '');
    });
    // html lang
    const htmlLang = doc.documentElement.getAttribute('lang');
    if (htmlLang) document.documentElement.setAttribute('lang', htmlLang);
  }

  function updateActiveNav(url) {
    let path;
    try { path = new URL(url, location.origin).pathname; } catch (_) { return; }
    $$('.sbx-nav-link, .sbx-drawer-nav a').forEach(a => {
      try {
        const ap = new URL(a.href, location.origin).pathname;
        const active = ap === path || (path.length > 1 && ap.length > 1 && path.startsWith(ap));
        a.classList.toggle('is-active', active);
      } catch (_) {}
    });
  }

  async function spaGo(url, push) {
    if (spaBusy) return;
    const abs = new URL(url, location.origin).href;
    if (!isInternal(abs)) {
      location.href = abs;
      return;
    }
    const root = $('#pageContent');
    if (!root) {
      location.href = abs;
      return;
    }
    spaBusy = true;
    document.documentElement.classList.add('spa-loading');
    try {
      const res = await fetch(abs, {
        credentials: 'same-origin',
        headers: {
          'Accept': 'text/html',
          'X-Requested-With': 'SPA'
        }
      });
      if (!res.ok) throw new Error('status ' + res.status);
      const html = await res.text();
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const next = doc.querySelector('#pageContent');
      if (!next) throw new Error('no #pageContent');
      root.innerHTML = next.innerHTML;
      updateHead(doc, abs);
      updateActiveNav(abs);
      // Update footer language dropdown after SPA navigation
      const newLangDd = doc.querySelector('.sbx-footer-lang-dropdown');
      const curLangDd = document.querySelector('.sbx-footer-lang-dropdown');
      if (newLangDd && curLangDd) {
        curLangDd.innerHTML = newLangDd.innerHTML;
        curLangDd.open = false;
      }
      // Fallback for old pill style if still present
      const footLang = doc.querySelector('.sbx-footer .sbx-pill i.fa-globe')?.parentElement;
      const curFootLang = document.querySelector('.sbx-footer .sbx-pill i.fa-globe')?.parentElement;
      if (footLang && curFootLang && footLang.getAttribute('href')) {
        curFootLang.setAttribute('href', footLang.getAttribute('href'));
        curFootLang.innerHTML = footLang.innerHTML;
      }
      markLinks(root);
      markLinks(document.querySelector('.sbx-footer'));
      slider();
      initCatScroll();
      if (push) history.pushState({ spa: 1 }, '', abs);
      // Hash targets (#subelerimiz, #menu-cat-..) after SPA load
      try {
        const u = new URL(abs, location.origin);
        if (u.hash && u.hash.length > 1) {
          const id = decodeURIComponent(u.hash.slice(1));
          const el = document.getElementById(id) || document.querySelector('[name="' + id + '"]');
          if (el) {
            requestAnimationFrame(() => {
              el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
          } else {
            window.scrollTo(0, 0);
          }
        } else {
          window.scrollTo(0, 0);
        }
      } catch (_) {
        window.scrollTo(0, 0);
      }
      setDrawer(false);
      closeSearch();
      document.dispatchEvent(new CustomEvent('spa:navigated', { detail: { url: abs } }));
    } catch (err) {
      console.warn('SPA navigate failed, full load', err);
      location.href = abs;
    } finally {
      document.documentElement.classList.remove('spa-loading');
      spaBusy = false;
    }
  }

  function openGalleryLightbox(src, alt, meta) {
    let modal = document.getElementById('galleryLightbox');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'galleryLightbox';
      modal.className = 'gallery-lightbox';
      modal.innerHTML =
        '<button type="button" class="gallery-lightbox-close" aria-label="Kapat">&times;</button>' +
        '<div class="gallery-lightbox-stage">' +
          '<img class="gallery-lightbox-image" alt="">' +
          '<div class="gallery-lightbox-caption">' +
            '<div class="gallery-lightbox-title"></div>' +
            '<div class="gallery-lightbox-desc"></div>' +
            '<div class="gallery-lightbox-date"></div>' +
          '</div>' +
        '</div>' +
        '<div class="gallery-lightbox-backdrop"></div>';
      document.body.appendChild(modal);
      modal.addEventListener('click', ev => {
        if (ev.target === modal || ev.target.classList.contains('gallery-lightbox-backdrop') || ev.target.closest('.gallery-lightbox-close')) {
          modal.classList.remove('open'); document.body.classList.remove('lightbox-open');
        }
      });
    }
    const img = modal.querySelector('.gallery-lightbox-image');
    img.src = src;
    img.alt = alt || '';
    const titleEl = modal.querySelector('.gallery-lightbox-title');
    const descEl = modal.querySelector('.gallery-lightbox-desc');
    const dateEl = modal.querySelector('.gallery-lightbox-date');
    const title = (meta && meta.title) || alt || '';
    const desc = (meta && meta.description) || '';
    const date = (meta && meta.date) || '';
    titleEl.textContent = title;
    descEl.textContent = desc;
    dateEl.textContent = date;
    titleEl.style.display = title ? '' : 'none';
    descEl.style.display = desc ? '' : 'none';
    dateEl.style.display = date ? '' : 'none';
    const caption = modal.querySelector('.gallery-lightbox-caption');
    caption.style.display = (title || desc || date) ? '' : 'none';
    modal.classList.add('open'); document.body.classList.add('lightbox-open');
  }

  function onLinkClick(e) {
    if (e.defaultPrevented) return;
    if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    const a = e.target.closest('a[href]');
    if (!a) return;
    if (a.target === '_blank' || a.hasAttribute('download')) return;
    const href = a.getAttribute('href') || '';
    if (!href || href.startsWith('javascript:')) return;

    // Gallery lightbox: keep the image inside the current page.
    if (a.hasAttribute('data-gallery-lightbox')) {
      e.preventDefault(); e.stopPropagation();
      openGalleryLightbox(a.href, a.querySelector('img')?.alt || '', {
        title: a.getAttribute('data-gallery-title') || '',
        description: a.getAttribute('data-gallery-description') || '',
        date: a.getAttribute('data-gallery-date') || ''
      });
      return;
    }

    // Pure hash links (#subelerimiz, #id) — scroll on current page
    if (href.startsWith('#')) {
      const id = decodeURIComponent(href.slice(1));
      if (!id) return;
      e.preventDefault(); e.stopPropagation();
      const target = document.getElementById(id) || document.querySelector('[name="' + id + '"]');
      if (a.hasAttribute('data-category-anchor')) {
        document.querySelectorAll('.menu-category-tile').forEach(tile =>
          tile.classList.toggle('active', tile === a));
      }
      history.replaceState(history.state, '', '#' + id);
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      setDrawer(false);
      return;
    }
    if (!isInternal(a.href)) return;
    // Language switch must do a full page load so PHP session + output buffer apply correctly
    try {
      const u = new URL(a.href, location.origin);
      if (u.searchParams.has('lang') || a.classList.contains('sbx-footer-lang-item') || a.closest('.sbx-footer-lang-dropdown')) {
        return; // allow normal navigation
      }
    } catch (_) {}
    // Same path + hash only (e.g. /iletisim#subelerimiz while already on /iletisim)
    try {
      const u = new URL(a.href, location.origin);
      if (u.pathname === location.pathname && u.search === location.search && u.hash) {
        e.preventDefault(); e.stopPropagation();
        const id = decodeURIComponent(u.hash.slice(1));
        const target = document.getElementById(id) || document.querySelector('[name="' + id + '"]');
        history.replaceState(history.state, '', u.hash);
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        setDrawer(false);
        return;
      }
    } catch (_) {}
    e.preventDefault();
    e.stopPropagation();
    a.setAttribute('data-spa2', '');
    if (a.closest('#mobileDrawer')) setDrawer(false);
    spaGo(a.href, true);
  }

  function onFormSubmit(e) {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    if ((form.getAttribute('method') || 'get').toLowerCase() !== 'get') return;
    if (form.target === '_blank') return;
    if (form.hasAttribute('data-no-spa') || form.closest('[data-no-spa]')) return;
    const action = form.getAttribute('action') || location.pathname;
    if (!isInternal(action)) return;
    e.preventDefault();
    e.stopPropagation();
    const url = new URL(action, location.origin);
    const fd = new FormData(form);
    const params = new URLSearchParams();
    fd.forEach((v, k) => {
      if (typeof v === 'string') params.set(k, v);
    });
    url.search = params.toString();
    closeSearch();
    setDrawer(false);
    spaGo(url.toString(), true);
  }

  /** Selects with onchange=submit (native form.submit skips 'submit' event) → SPA */
  function onFilterChange(e) {
    const el = e.target;
    if (!(el instanceof HTMLSelectElement) && !(el instanceof HTMLInputElement)) return;
    const form = el.form || el.closest('form');
    if (!form) return;
    if ((form.getAttribute('method') || 'get').toLowerCase() !== 'get') return;
    if (form.target === '_blank') return;
    if (form.hasAttribute('data-no-spa')) return;
    const action = form.getAttribute('action') || location.pathname;
    if (!isInternal(action)) return;
    // Prefer requestSubmit so submit listener runs; fallback to spaGo
    if (typeof form.requestSubmit === 'function') {
      e.preventDefault();
      form.requestSubmit();
      return;
    }
    const url = new URL(action, location.origin);
    const fd = new FormData(form);
    const params = new URLSearchParams();
    fd.forEach((v, k) => { if (typeof v === 'string') params.set(k, v); });
    url.search = params.toString();
    spaGo(url.toString(), true);
  }


  function initCatScroll() {
    document.querySelectorAll('.cat-scroll-wrap').forEach(wrap => {
      if (wrap.dataset.catScrollBound === '1') return;
      const scroller = wrap.querySelector('.menu-category-nav, .circle-row');
      const prev = wrap.querySelector('.cat-scroll-prev');
      const next = wrap.querySelector('.cat-scroll-next');
      if (!scroller || !prev || !next) return;

      const step = () => Math.max(180, Math.floor(scroller.clientWidth * 0.7));

      function updateButtons() {
        const max = scroller.scrollWidth - scroller.clientWidth;
        const left = scroller.scrollLeft;
        prev.disabled = left <= 2;
        next.disabled = left >= max - 2;
        prev.classList.toggle('is-disabled', prev.disabled);
        next.classList.toggle('is-disabled', next.disabled);
        // hide buttons entirely if no overflow
        const need = max > 8;
        prev.style.visibility = need ? 'visible' : 'hidden';
        next.style.visibility = need ? 'visible' : 'hidden';
      }

      prev.addEventListener('click', () => {
        scroller.scrollBy({ left: -step(), behavior: 'smooth' });
      });
      next.addEventListener('click', () => {
        scroller.scrollBy({ left: step(), behavior: 'smooth' });
      });
      scroller.addEventListener('scroll', updateButtons, { passive: true });
      window.addEventListener('resize', updateButtons, { passive: true });
      // initial
      updateButtons();
      // after images load
      scroller.querySelectorAll('img').forEach(img => {
        if (!img.complete) img.addEventListener('load', updateButtons, { once: true });
      });
      wrap.dataset.catScrollBound = '1';
    });
  }

  function init() {
    bindChrome();
    progress();
    markLinks(document);
    slider();
    initCatScroll();
    // capture phase so we win over other handlers
    document.addEventListener('click', onLinkClick, true);
    document.addEventListener('submit', onFormSubmit, true);
    document.addEventListener('change', function(e){
      const t = e.target;
      if (!t) return;
      if (t.matches('select, input[type="search"], input[type="text"]') && t.form && (t.form.getAttribute('method')||'get').toLowerCase()==='get') {
        // only auto-SPA on select change (search still needs submit button / enter)
        if (t.tagName === 'SELECT') onFilterChange(e);
      }
    }, true);
    window.addEventListener('popstate', () => {
      spaGo(location.href, false);
    });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        document.getElementById('galleryLightbox')?.classList.remove('open');
        document.body.classList.remove('lightbox-open');
        setDrawer(false);
        closeSearch();
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();


/* Promo ribbon dismiss (SPA-safe) */
(function(){
  var KEY = 'mila_dismissed_ribbons';
  function readDismissed(){
    try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch(e){ return []; }
  }
  function writeDismissed(arr){
    try { localStorage.setItem(KEY, JSON.stringify(arr)); } catch(e){}
  }
  function apply(){
    var dismissed = readDismissed();
    document.querySelectorAll('.promo-ribbon[data-ribbon-id]').forEach(function(el){
      var id = String(el.getAttribute('data-ribbon-id') || '');
      if (id && dismissed.indexOf(id) !== -1) {
        el.classList.add('is-hidden');
      } else {
        el.classList.remove('is-hidden');
      }
    });
  }
  function bind(){
    document.querySelectorAll('[data-ribbon-close]').forEach(function(btn){
      if (btn.__ribbonBound) return;
      btn.__ribbonBound = true;
      btn.addEventListener('click', function(e){
        e.preventDefault();
        var id = String(btn.getAttribute('data-ribbon-close') || '');
        var wrap = btn.closest('.promo-ribbon');
        if (wrap) wrap.classList.add('is-hidden');
        if (!id) return;
        var arr = readDismissed();
        if (arr.indexOf(id) === -1) { arr.push(id); writeDismissed(arr); }
      });
    });
  }
  function init(){ apply(); bind(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
  document.addEventListener('spa:navigated', init);
})();

