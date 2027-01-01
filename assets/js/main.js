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

  /* ---------- Mode gelap: kelas gb-dark di <html>, kunci gb-theme ----------
     Mode awal sudah ditetapkan skrip inline wp_head (localStorage atau
     prefers-color-scheme); di sini cukup sinkronkan tombol + toggle. */
  var themeToggles = qa('[data-gb-theme-toggle]');
  function syncThemeToggles() {
    var dark = root.classList.contains('gb-dark');
    themeToggles.forEach(function (btn) {
      btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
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

  function panelIsOpen() {
    return !!(panel && panel.classList.contains('gb-open'));
  }
  function setPanel(open) {
    if (!panel) return;
    if (open) {
      lastFocus = doc.activeElement;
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
      if (lastFocus && lastFocus.focus && doc.contains(lastFocus)) {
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

  function searchIsOpen() {
    return !!(searchOverlay && searchOverlay.classList.contains('gb-open'));
  }
  function setSearch(open) {
    if (!searchOverlay) return;
    if (open) {
      lastFocus = doc.activeElement;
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
      if (lastFocus && lastFocus.focus && doc.contains(lastFocus)) {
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
  syncFooterAccordions();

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

  /* ---------- Salin tautan artikel ---------- */
  qa('[data-gb-copy-link]').forEach(function (btn) {
    var originalLabel = btn.getAttribute('aria-label') || '';
    var feedbackTimer = null;
    function feedback() {
      btn.classList.add('gb-copied');
      btn.setAttribute('aria-label', 'Tautan tersalin');
      window.clearTimeout(feedbackTimer);
      feedbackTimer = window.setTimeout(function () {
        btn.classList.remove('gb-copied');
        if (originalLabel) btn.setAttribute('aria-label', originalLabel);
      }, 2000);
    }
    function fallbackCopy(url) {
      var area = doc.createElement('textarea');
      area.value = url;
      area.setAttribute('readonly', '');
      area.style.position = 'fixed';
      area.style.opacity = '0';
      doc.body.appendChild(area);
      area.select();
      try { doc.execCommand('copy'); } catch (e) { /* abaikan */ }
      doc.body.removeChild(area);
      feedback();
    }
    btn.addEventListener('click', function () {
      var url = btn.getAttribute('data-gb-copy-link') || window.location.href;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(feedback, function () {
          fallbackCopy(url);
        });
      } else {
        fallbackCopy(url);
      }
    });
  });

  /* ---------- Formulir komentar: tersembunyi sampai tombol ditekan ---------- */
  var commentBtn = q('[data-gb-comment-toggle]');
  var respond = doc.getElementById('respond');
  if (commentBtn && respond) {
    var commentsSection = respond.closest ? respond.closest('.gb-comments') : null;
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

  /* Bio penulis: cadangan bila ekstraksi server tidak menemukan markup
     plugin — pindahkan node dari isi ke wadah di bawah tombol komentar. */
  var authorSlot = q('.gb-article-bottom__author');
  if (authorSlot && !authorSlot.firstElementChild) {
    var authorBox = q('.gb-article__content .saboxplugin-wrap');
    if (authorBox) authorSlot.appendChild(authorBox);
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
    if (open && tocClose) tocClose.focus();
    if (!open && returnFocus && tocBtn) tocBtn.focus();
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
      loadMoreBtn.textContent = 'Memuat…';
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
              loadMoreStatus.textContent = 'Semua artikel sudah dimuat.';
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

  /* Tab sidebar kanan LATEST/VIDEOS/GALLERIES. */
  document.querySelectorAll('[data-gb-tabs]').forEach(function (box) {
    var tabs = box.querySelectorAll('[data-gb-tab]');
    var panels = box.querySelectorAll('[data-gb-panel]');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (t) {
          t.classList.toggle('is-active', t === tab);
          t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
        });
        panels.forEach(function (p) {
          p.hidden = p.getAttribute('data-gb-panel') !== tab.getAttribute('data-gb-tab');
        });
      });
    });
  });
})();
/* tabel-wrap-js-2026-12-17: tabel polos (tanpa figure wp-block-table)
   dibungkus .table-wrap agar geser kiri-kanan di HP seperti tabel blok. */
(function(){document.querySelectorAll('.gb-article__content>table').forEach(function(t){
  var w=document.createElement('div');w.className='table-wrap';
  t.parentNode.insertBefore(w,t);w.appendChild(t);});})();
