/* Garuda Mag — JS kecil tanpa jQuery.
   Hook mengikuti markup PHP: atribut data-gb-* dan kelas gb-.
   Semua fitur aman bila elemennya tidak ada di halaman. */
(function () {
  'use strict';

  var doc = document;
  var root = doc.documentElement;
  root.classList.add('gb-js');

  function q(sel, scope) { return (scope || doc).querySelector(sel); }
  function qa(sel, scope) {
    return Array.prototype.slice.call((scope || doc).querySelectorAll(sel));
  }
  function reducedMotion() {
    return !!(window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  }
  /* String antarmuka dari PHP (wp_localize_script garudaMagStrings),
     dengan fallback Inggris bila localize tidak tersedia. */
  var strings = window.garudaMagStrings || {};
  function str(key, fallback) {
    return typeof strings[key] === 'string' && strings[key] ? strings[key] : fallback;
  }

  /* ---------- Focus trap generik (search overlay/offcanvas/TOC) ----------
     Saat aktif: latar (anak <body> di luar kontainer, selain elemen
     pengecualian seperti scrim/overlay penutup) diberi inert, Tab
     memutar di dalam kontainer, dan fokus dikembalikan ke pemicu
     saat ditutup. */
  var FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]),' +
    ' select:not([disabled]), textarea:not([disabled]),' +
    ' [tabindex]:not([tabindex="-1"])';
  function focusablesIn(container) {
    return qa(FOCUSABLE, container).filter(function (el) {
      return !el.hidden && el.getAttribute('aria-hidden') !== 'true' &&
        (el.offsetParent !== null || el === doc.activeElement);
    });
  }
  function createFocusTrap(container, exclude) {
    var inerted = [];
    var returnFocus = null;
    var active = false;
    function onKeydown(ev) {
      if (!active || ev.key !== 'Tab') return;
      var items = focusablesIn(container);
      if (!items.length) { ev.preventDefault(); return; }
      var first = items[0];
      var last = items[items.length - 1];
      if (!container.contains(doc.activeElement)) {
        ev.preventDefault();
        (ev.shiftKey ? last : first).focus();
      } else if (ev.shiftKey && doc.activeElement === first) {
        ev.preventDefault(); last.focus();
      } else if (!ev.shiftKey && doc.activeElement === last) {
        ev.preventDefault(); first.focus();
      }
    }
    return {
      activate: function (trigger) {
        if (!container || active) return;
        active = true;
        returnFocus = trigger || doc.activeElement;
        inerted = [];
        Array.prototype.slice.call(doc.body.children).forEach(function (el) {
          if (el === container || el.contains(container)) return;
          if (exclude && exclude.indexOf(el) !== -1) return;
          if (/^(SCRIPT|STYLE|LINK)$/.test(el.tagName)) return;
          if (el.hasAttribute('inert')) return;
          el.setAttribute('inert', '');
          inerted.push(el);
        });
        doc.addEventListener('keydown', onKeydown, true);
      },
      deactivate: function (restoreFocus) {
        if (!active) return;
        active = false;
        doc.removeEventListener('keydown', onKeydown, true);
        inerted.forEach(function (el) { el.removeAttribute('inert'); });
        inerted = [];
        if (restoreFocus !== false && returnFocus && returnFocus.focus &&
            doc.contains(returnFocus)) {
          returnFocus.focus();
        }
        returnFocus = null;
      },
      isActive: function () { return active; }
    };
  }

  /* ---------- Mode gelap: kelas gb-dark di <html>, kunci gb-theme ----------
     Mode awal sudah ditetapkan skrip inline garuda-mag-dark-mode (localStorage atau
     prefers-color-scheme); di sini cukup sinkronkan tombol + toggle. */
  var themeToggles = qa('[data-gb-theme-toggle]');
  function syncThemeToggles() {
    var dark = root.classList.contains('gb-dark');
    themeToggles.forEach(function (btn) {
      btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
      /* Label mengikuti keadaan: data-label-dark = label untuk
         mengaktifkan mode gelap, data-label-light sebaliknya. */
      var label = btn.getAttribute(dark ? 'data-label-light' : 'data-label-dark');
      if (label) {
        btn.setAttribute('aria-label', label);
        var labelEl = q('[data-gb-theme-label], .gb-offcanvas__theme-label', btn);
        if (labelEl) labelEl.textContent = label;
      }
    });
  }
  themeToggles.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var dark = root.classList.toggle('gb-dark');
      try {
        window.localStorage.setItem('gb-theme', dark ? 'dark' : 'light');
      } catch (e) { /* penyimpanan tidak tersedia: abaikan */ }
      syncThemeToggles();
    });
  });
  syncThemeToggles();

  /* ---------- Panel offcanvas + scrim ---------- */
  var panel = q('.gb-offcanvas');
  var scrim = q('[data-gb-scrim]');
  var panelOpeners = qa('[data-gb-open-offcanvas]');
  /* Menu panel dirender server-side di dalam panel (2026-12-30);
     JS tidak lagi memindah daftar menu desktop ke panel. */
  var panelClosers = qa('[data-gb-close-offcanvas]');
  var lastFocus = null;
  var scrimTimer = null;
  var panelTrap = panel ? createFocusTrap(panel, scrim ? [scrim] : []) : null;

  function panelIsOpen() {
    return !!(panel && panel.classList.contains('gb-open'));
  }
  function setPanel(open) {
    if (!panel) return;
    if (open) {
      lastFocus = doc.activeElement;
      if (panelTrap) panelTrap.activate(lastFocus);
      if (scrim) {
        window.clearTimeout(scrimTimer);
        scrim.hidden = false;
        /* Frame berikutnya agar transisi fade berjalan tanpa forced reflow. */
        window.requestAnimationFrame(function () {
          scrim.classList.add('gb-open');
        });
      }
      panel.classList.add('gb-open');
      panel.removeAttribute('inert');
      doc.body.classList.add('gb-panel-open');
      var closeBtn = q('[data-gb-close-offcanvas]', panel);
      if (closeBtn) closeBtn.focus();
    } else {
      panel.classList.remove('gb-open');
      panel.setAttribute('inert', '');
      doc.body.classList.remove('gb-panel-open');
      if (scrim) {
        scrim.classList.remove('gb-open');
        scrimTimer = window.setTimeout(function () { scrim.hidden = true; }, 260);
      }
      if (panelTrap) panelTrap.deactivate(true);
      else if (lastFocus && lastFocus.focus && doc.contains(lastFocus)) {
        lastFocus.focus();
      }
    }
    panelOpeners.forEach(function (btn) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  panelOpeners.forEach(function (btn) {
    btn.addEventListener('click', function () { setPanel(!panelIsOpen()); });
  });
  panelClosers.forEach(function (btn) {
    btn.addEventListener('click', function () { setPanel(false); });
  });
  if (scrim) {
    scrim.addEventListener('click', function () { setPanel(false); });
  }
  if (panel) {
    if (!panelIsOpen()) panel.setAttribute('inert', '');
  }

  /* ---------- Submenu (chevron walker PHP, desktop + panel) ----------
     Span .gb-submenu-toggle--decor pada menu fallback bukan tombol,
     jadi hanya button yang dipasangi pendengar. */
  var submenuToggles = qa('button.gb-submenu-toggle');
  function closeSubmenus() {
    submenuToggles.forEach(function (btn) {
      var item = btn.parentElement;
      if (item) item.classList.remove('gb-open');
      btn.setAttribute('aria-expanded', 'false');
    });
  }
  submenuToggles.forEach(function (btn) {
    var item = btn.parentElement;
    if (!item) return;
    btn.setAttribute('aria-expanded',
      item.classList.contains('gb-open') ? 'true' : 'false');
    btn.addEventListener('click', function (ev) {
      ev.preventDefault();
      var open = item.classList.toggle('gb-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  /* ---------- Overlay pencarian ---------- */
  var searchOverlay = q('.gb-search-overlay');
  var searchOpeners = qa('[data-gb-open-search]');
  var searchClosers = qa('[data-gb-close-search]');
  var searchTimer = null;
  var searchTrap = searchOverlay ? createFocusTrap(searchOverlay, []) : null;

  function searchIsOpen() {
    return !!(searchOverlay && searchOverlay.classList.contains('gb-open'));
  }
  function setSearch(open) {
    if (!searchOverlay) return;
    if (open) {
      lastFocus = doc.activeElement;
      if (searchTrap) searchTrap.activate(lastFocus);
      window.clearTimeout(searchTimer);
      searchOverlay.hidden = false;
      window.requestAnimationFrame(function () {
        searchOverlay.classList.add('gb-open');
      });
      doc.body.classList.add('gb-search-open');
      var input = q('.gb-search-overlay__input', searchOverlay);
      if (input) {
        window.setTimeout(function () { input.focus(); }, 60);
      }
    } else {
      searchOverlay.classList.remove('gb-open');
      doc.body.classList.remove('gb-search-open');
      searchTimer = window.setTimeout(function () {
        searchOverlay.hidden = true;
      }, 260);
      if (searchTrap) searchTrap.deactivate(true);
      else if (lastFocus && lastFocus.focus && doc.contains(lastFocus)) {
        lastFocus.focus();
      }
    }
    searchOpeners.forEach(function (btn) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  searchOpeners.forEach(function (btn) {
    btn.addEventListener('click', function () { setSearch(!searchIsOpen()); });
  });
  searchClosers.forEach(function (btn) {
    btn.addEventListener('click', function () { setSearch(false); });
  });
  if (searchOverlay) {
    searchOverlay.addEventListener('click', function (ev) {
      if (ev.target === searchOverlay) setSearch(false);
    });
  }

  /* Escape menutup pencarian, panel, lalu submenu. */
  doc.addEventListener('keydown', function (ev) {
    if (ev.key !== 'Escape' && ev.key !== 'Esc') return;
    if (searchIsOpen()) setSearch(false);
    else if (panelIsOpen()) setPanel(false);
    else if (typeof tocIsOpen === 'function' && tocIsOpen()) setToc(false, true);
    else closeSubmenus();
  });

  /* ---------- Carousel per id trek (Top of the Week) ---------- */
  var carouselTracks = {};
  function carouselTrack(id) {
    if (!id) return null;
    if (!carouselTracks[id]) carouselTracks[id] = doc.getElementById(id);
    return carouselTracks[id];
  }
  var carouselArrows = {};
  function arrowsFor(track) {
    if (!carouselArrows[track.id]) {
      carouselArrows[track.id] = {
        prev: qa('[data-gb-carousel-prev]').filter(function (btn) {
          return btn.getAttribute('data-gb-carousel-prev') === track.id;
        }),
        next: qa('[data-gb-carousel-next]').filter(function (btn) {
          return btn.getAttribute('data-gb-carousel-next') === track.id;
        })
      };
    }
    return carouselArrows[track.id];
  }
  function syncCarouselArrows(track) {
    if (!track || !track.id) return;
    /* Baca layout sekali, lalu tulis: hindari forced reflow beruntun. */
    var max = track.scrollWidth - track.clientWidth - 4;
    var left = track.scrollLeft;
    var arrows = arrowsFor(track);
    arrows.prev.forEach(function (btn) { btn.disabled = left <= 4; });
    arrows.next.forEach(function (btn) { btn.disabled = left >= max; });
  }
  var carouselSyncQueued = false;
  function queueCarouselSync() {
    if (carouselSyncQueued) return;
    carouselSyncQueued = true;
    window.requestAnimationFrame(function () {
      carouselSyncQueued = false;
      qa('[data-gb-carousel-track]').forEach(syncCarouselArrows);
    });
  }
  function scrollCarousel(track, dir) {
    if (!track) return;
    var item = track.children && track.children[0];
    var step = item ? item.getBoundingClientRect().width + 24 : track.clientWidth;
    track.scrollBy({
      left: dir * step,
      behavior: reducedMotion() ? 'auto' : 'smooth'
    });
  }
  qa('[data-gb-carousel-prev], [data-gb-carousel-next]').forEach(function (btn) {
    var isPrev = btn.hasAttribute('data-gb-carousel-prev');
    var id = btn.getAttribute(isPrev ? 'data-gb-carousel-prev' : 'data-gb-carousel-next');
    var track = carouselTrack(id);
    if (!track) {
      btn.disabled = true;
      return;
    }
    btn.addEventListener('click', function () {
      scrollCarousel(track, isPrev ? -1 : 1);
    });
  });
  qa('[data-gb-carousel-track]').forEach(function (track) {
    track.addEventListener('scroll', queueCarouselSync, { passive: true });
  });
  /* Sinkron awal hanya saat trek mendekati viewport: membaca
     scrollWidth saat init/rAF memaksa reflow (temuan PageSpeed),
     sedangkan sesudah cat pertama layout sudah bersih. */
  if ('IntersectionObserver' in window) {
    var carouselObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          syncCarouselArrows(entry.target);
          carouselObserver.unobserve(entry.target);
        }
      });
    }, { rootMargin: '200px' });
    qa('[data-gb-carousel-track]').forEach(function (track) {
      carouselObserver.observe(track);
    });
  } else {
    queueCarouselSync();
  }
  window.addEventListener('resize', queueCarouselSync);

  /* ---------- Akordeon footer (HP saja) ---------- */
  var footerAccordions = qa('[data-gb-footer-accordion]');
  function syncFooterAccordions() {
    var mobile = window.matchMedia('(max-width: 640px)').matches;
    footerAccordions.forEach(function (btn) {
      var column = btn.closest ? btn.closest('.gb-footer__column') : null;
      var open = !!(column && column.classList.contains('gb-open'));
      /* Di desktop daftar selalu tampil, jadi aria-expanded true. */
      btn.setAttribute('aria-expanded', (!mobile || open) ? 'true' : 'false');
    });
  }
  footerAccordions.forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!window.matchMedia('(max-width: 640px)').matches) return;
      var column = btn.closest ? btn.closest('.gb-footer__column') : null;
      if (!column) return;
      column.classList.toggle('gb-open');
      syncFooterAccordions();
    });
  });
  window.addEventListener('resize', syncFooterAccordions);
  var footerMq = window.matchMedia('(max-width: 640px)');
  if (footerMq.addEventListener) footerMq.addEventListener('change', syncFooterAccordions);
  /* Keadaan awal: HP mengikuti kelas gb-open kolom, desktop selalu
     tampil sehingga aria-expanded true. */
  syncFooterAccordions();

  /* ---------- Marquee: tombol jeda/lanjut bila disediakan markup ---------- */
  qa('[data-gb-marquee-toggle]').forEach(function (btn) {
    var tracks = qa('.gb-marquee__track');
    if (!tracks.length) { btn.hidden = true; return; }
    var paused = false;
    function syncMarquee() {
      tracks.forEach(function (track) {
        track.style.animationPlayState = paused ? 'paused' : '';
      });
      btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
      var label = btn.getAttribute(paused ? 'data-label-play' : 'data-label-pause');
      if (label) btn.setAttribute('aria-label', label);
    }
    btn.addEventListener('click', function () { paused = !paused; syncMarquee(); });
    syncMarquee();
  });

  /* ---------- Scroll-top ---------- */
  var scrollTopBtn = q('[data-gb-scroll-top]');
  if (scrollTopBtn) {
    var ticking = false;
    function onScroll() {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(function () {
        var show = window.scrollY > 600;
        scrollTopBtn.hidden = !show;
        scrollTopBtn.classList.toggle('gb-visible', show);
        ticking = false;
      });
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    /* Tanpa panggilan awal: tombol tersembunyi bawaan markup, dan
       membaca scrollY saat init memaksa reflow (temuan PageSpeed). */
    scrollTopBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reducedMotion() ? 'auto' : 'smooth' });
    });
  }

  /* ---------- Formulir komentar: tersembunyi sampai tombol ditekan ---------- */
  var commentBtn = q('[data-gb-comment-toggle]');
  var respond = doc.getElementById('respond');
  if (commentBtn && respond) {
    var commentsSection = respond.closest ? respond.closest('.gb-comments') : null;
    if (commentsSection) commentsSection.classList.add('gb-comments--collapsible');
    function commentIsOpen() {
      return !!(commentsSection && commentsSection.classList.contains('gb-open'));
    }
    function setCommentForm(open, focusForm) {
      if (commentsSection) commentsSection.classList.toggle('gb-open', open);
      commentBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open && focusForm) {
        /* Gulir formulir ke pandangan dulu, baru fokus dengan
           preventScroll: fokus polos membuat tampilan lompat ke atas
           halaman dan formulir jauh di bawah tidak terlihat. */
        window.requestAnimationFrame(function () {
          respond.scrollIntoView({
            behavior: reducedMotion() ? 'auto' : 'smooth',
            block: 'start'
          });
          var field = q('textarea#comment, input#author, textarea, input[type="text"]', respond);
          if (field) {
            window.setTimeout(function () {
              if (commentIsOpen()) field.focus({ preventScroll: true });
            }, reducedMotion() ? 0 : 450);
          }
        });
      }
      if (!open && focusForm) {
        commentBtn.focus({ preventScroll: true });
      }
    }
    commentBtn.addEventListener('click', function () {
      setCommentForm(!commentIsOpen(), true);
    });
    /* Tautan #respond dari tempat lain (badge/meta/tautan luar) membuka
       formulir; tautan Balas pada komentar yang ada juga. */
    doc.addEventListener('click', function (ev) {
      var link = ev.target && ev.target.closest
        ? ev.target.closest('a[href$="#respond"], .comment-reply-link') : null;
      if (link) setCommentForm(true, false);
    });
    function openFromHash() {
      if (window.location.hash === '#respond' ||
          /^#comment-\d+$/.test(window.location.hash)) {
        setCommentForm(true, false);
      }
    }
    window.addEventListener('hashchange', openFromHash);
    openFromHash();
  }

  /* ---------- Daftar isi pola Garuda Lite ----------
     HP/tablet: tombol tab tepi kanan membuka panel meluncur dari
     kanan + overlay; klik tautan/overlay/tombol tutup/Escape menutup.
     Desktop: daftar di sidebar. Scrollspy menandai seksi aktif di
     kedua daftar. Panel tertutup inert agar tidak terfokus. */
  var tocBtn = q('[data-gb-toc-open]');
  var tocPanel = q('[data-gb-toc-panel]');
  var tocOverlay = q('[data-gb-toc-overlay]');
  var tocClose = q('[data-gb-toc-close]');
  /* Satu TOC di HTML: panel HP meng-clone daftar sidebar saat
     pertama dibuka (2026-12-30). */
  function ensureTocClone() {
    if (!tocPanel) return;
    var slot = q('[data-gb-toc-slot]', tocPanel);
    if (!slot || slot.firstElementChild) return;
    var sideList = q('.gb-toc-side .gb-toc-list');
    if (!sideList) return;
    var clone = sideList.cloneNode(true);
    slot.appendChild(clone);
    qa('[data-gb-toc-link]', clone).forEach(function (link) {
      link.addEventListener('click', function () { setToc(false, false); });
    });
  }
  var tocTrap = tocPanel
    ? createFocusTrap(tocPanel, tocOverlay ? [tocOverlay] : []) : null;
  function tocIsOpen() {
    return !!(tocPanel && tocPanel.classList.contains('gb-open'));
  }
  function setToc(open, returnFocus) {
    if (!tocPanel) return;
    if (open) ensureTocClone();
    tocPanel.classList.toggle('gb-open', open);
    if (open) tocPanel.removeAttribute('inert');
    else tocPanel.setAttribute('inert', '');
    if (tocOverlay) tocOverlay.classList.toggle('gb-open', open);
    doc.body.classList.toggle('gb-toc-open', open);
    if (tocBtn) tocBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      if (tocTrap) tocTrap.activate(tocBtn || doc.activeElement);
      if (tocClose) tocClose.focus();
    } else if (tocTrap) {
      tocTrap.deactivate(!!returnFocus);
    } else if (returnFocus && tocBtn) {
      tocBtn.focus();
    }
  }
  if (tocBtn && tocPanel) {
    tocPanel.setAttribute('inert', '');
    tocBtn.addEventListener('click', function () { setToc(!tocIsOpen(), false); });
    if (tocClose) tocClose.addEventListener('click', function () { setToc(false, true); });
    if (tocOverlay) tocOverlay.addEventListener('click', function () { setToc(false, true); });
    qa('[data-gb-toc-link]', tocPanel).forEach(function (link) {
      link.addEventListener('click', function () { setToc(false, false); });
    });
    /* Panel HP ditutup bila layar melebar ke desktop (daftar sidebar). */
    window.addEventListener('resize', function () {
      if (window.matchMedia('(min-width: 1025px)').matches && tocIsOpen()) setToc(false, false);
    });
  }
  /* Scrollspy: penanda aktif mengikuti heading yang sedang dibaca. */
  var tocLinks = qa('[data-gb-toc-link]');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    var tocById = {};
    tocLinks.forEach(function (link) {
      var id = (link.getAttribute('href') || '').slice(1);
      if (!tocById[id]) tocById[id] = [];
      tocById[id].push(link);
    });
    var tocSpy = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        tocLinks.forEach(function (link) { link.classList.remove('gb-active'); });
        (tocById[entry.target.id] || []).forEach(function (link) {
          link.classList.add('gb-active');
        });
      });
    }, { rootMargin: '-96px 0px -70% 0px' });
    Object.keys(tocById).forEach(function (id) {
      var head = doc.getElementById(id);
      if (head) tocSpy.observe(head);
    });
  }

  /* Panel yang dibuka di HP ditutup otomatis saat layar melebar
     melewati breakpoint header (1100px). */
  var wasMobile = window.matchMedia('(max-width: 1100px)').matches;
  window.addEventListener('resize', function () {
    var isMobile = window.matchMedia('(max-width: 1100px)').matches;
    if (wasMobile && !isMobile && panelIsOpen()) setPanel(false);
    wasMobile = isMobile;
  });

  /* ---------- Tombol Muat Artikel Lainnya (Latest Posts beranda) ----------
     Memuat artikel berikutnya di tempat lewat endpoint tema, tanpa
     mengulang artikel yang sudah tampil. Bila fetch gagal, tombol
     mengikuti tautan cadangannya (?gb_more=N) yang menampilkan
     artikel tambahan yang sama dari server. */
  var loadMoreBtn = q('[data-gb-load-more]');
  var latestGrid = q('[data-gb-latest-grid]');
  if (loadMoreBtn && latestGrid && window.fetch) {
    var loadMoreStatus = q('[data-gb-load-more-status]');
    var loadMoreExclude = (loadMoreBtn.getAttribute('data-exclude') || '')
      .split(',').filter(Boolean);
    var loadMoreBusy = false;
    var loadMoreLabel = loadMoreBtn.textContent;
    loadMoreBtn.addEventListener('click', function (event) {
      event.preventDefault();
      if (loadMoreBusy) return;
      loadMoreBusy = true;
      loadMoreBtn.setAttribute('aria-disabled', 'true');
      loadMoreBtn.textContent = str('loading', 'Loading…');
      if (loadMoreStatus) loadMoreStatus.hidden = true;
      var url = loadMoreBtn.getAttribute('data-endpoint') +
        '?exclude=' + encodeURIComponent(loadMoreExclude.join(',')) +
        '&count=' + encodeURIComponent(loadMoreBtn.getAttribute('data-count') || '9');
      fetch(url, { credentials: 'same-origin' })
        .then(function (res) {
          if (!res.ok) throw new Error('HTTP ' + res.status);
          return res.json();
        })
        .then(function (data) {
          if (data && data.html) {
            latestGrid.insertAdjacentHTML('beforeend', data.html);
          }
          if (data && data.ids) {
            data.ids.forEach(function (id) { loadMoreExclude.push(String(id)); });
          }
          loadMoreBusy = false;
          loadMoreBtn.removeAttribute('aria-disabled');
          loadMoreBtn.textContent = loadMoreLabel;
          if (!data || !data.has_more) {
            loadMoreBtn.hidden = true;
            if (loadMoreStatus) {
              loadMoreStatus.textContent = str('allLoaded', 'All articles have been loaded.');
              loadMoreStatus.hidden = false;
            }
          }
        })
        .catch(function () {
          /* Cadangan server: tautan ?gb_more=N tetap memuat artikel. */
          window.location.href = loadMoreBtn.getAttribute('href');
        });
    });
  }

  /* ---------- Tab (sidebar kanan dsb.) ----------
     Selektor generik [role=tab] di dalam [data-gb-tabs] atau
     [role=tablist]; panel dicari lewat aria-controls (id) bila
     markup menyediakannya, selain itu pasangan data-gb-tab /
     data-gb-panel. Roving tabindex + panah/Home/End, aktivasi
     otomatis saat fokus berpindah. */
  var tabBoxes = qa('[data-gb-tabs], [role="tablist"]');
  var seenTabBoxes = [];
  tabBoxes.forEach(function (box) {
    var scope = box.hasAttribute('data-gb-tabs') ? box
      : (box.closest && box.closest('[data-gb-tabs]')) || box.parentElement || box;
    if (seenTabBoxes.indexOf(scope) !== -1) return;
    seenTabBoxes.push(scope);
    var tabs = qa('[role="tab"]', scope);
    if (!tabs.length) tabs = qa('[data-gb-tab]', scope);
    if (!tabs.length) return;
    function panelFor(tab) {
      var controls = tab.getAttribute('aria-controls');
      if (controls) {
        var byId = doc.getElementById(controls);
        if (byId) return byId;
      }
      var key = tab.getAttribute('data-gb-tab');
      return key ? q('[data-gb-panel="' + key + '"]', scope) : null;
    }
    function activate(tab, focus) {
      tabs.forEach(function (t) {
        var selected = t === tab;
        t.classList.toggle('is-active', selected);
        t.setAttribute('aria-selected', selected ? 'true' : 'false');
        t.setAttribute('tabindex', selected ? '0' : '-1');
        var panelEl = panelFor(t);
        if (panelEl) panelEl.hidden = !selected;
      });
      if (focus) tab.focus();
    }
    var initial = null;
    tabs.forEach(function (tab) {
      if (!initial && (tab.getAttribute('aria-selected') === 'true' ||
          tab.classList.contains('is-active'))) initial = tab;
    });
    activate(initial || tabs[0], false);
    tabs.forEach(function (tab, index) {
      tab.addEventListener('click', function () { activate(tab, false); });
      tab.addEventListener('keydown', function (ev) {
        var target = null;
        if (ev.key === 'ArrowRight' || ev.key === 'ArrowDown') {
          target = tabs[(index + 1) % tabs.length];
        } else if (ev.key === 'ArrowLeft' || ev.key === 'ArrowUp') {
          target = tabs[(index - 1 + tabs.length) % tabs.length];
        } else if (ev.key === 'Home') {
          target = tabs[0];
        } else if (ev.key === 'End') {
          target = tabs[tabs.length - 1];
        }
        if (target) { ev.preventDefault(); activate(target, true); }
      });
    });
  });
})();
/* tabel-wrap-js-2026-12-17: tabel polos (tanpa figure wp-block-table)
   dibungkus .table-wrap agar geser kiri-kanan di HP seperti tabel blok. */
(function(){document.querySelectorAll('.gb-article__content>table').forEach(function(t){
  var w=document.createElement('div');w.className='table-wrap';
  t.parentNode.insertBefore(w,t);w.appendChild(t);});})();
