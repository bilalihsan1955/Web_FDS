/**
 * Navbar global: toggle menu seluler dan mega menu Produk/Layanan (hover, klik, keyboard, Escape).
 * Dipindah dari script inline di layouts/app.blade.php; tetap berjalan saat DOMContentLoaded.
 */
document.addEventListener('DOMContentLoaded', () => {
  // ── Mobile Menu Toggle ──────────────────────────────────
  const btn = document.getElementById('mobile-menu-toggle');
  const menu = document.getElementById('mobile-menu');
  const bar1 = document.getElementById('bar1');
  const bar2 = document.getElementById('bar2');
  const bar3 = document.getElementById('bar3');
  let open = false;

  if (btn && menu) {
    btn.setAttribute('aria-expanded', 'false');
    btn.addEventListener('click', () => {
      open = !open;
      menu.classList.toggle('hidden', !open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
      if (open) {
        bar1.style.transform = 'translateY(6px) rotate(45deg)';
        bar2.style.opacity = '0';
        bar3.style.transform = 'translateY(-6px) rotate(-45deg)';
      } else {
        bar1.style.transform = '';
        bar2.style.opacity = '';
        bar3.style.transform = '';
      }
    });

    document.querySelectorAll('.mobile-nav-link').forEach(link => {
      link.addEventListener('click', () => {
        open = false;
        menu.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        bar1.style.transform = '';
        bar2.style.opacity = '';
        bar3.style.transform = '';
      });
    });
  }

  // ── Unified Flicker-Free & Keyboard-Accessible Mega Menu Controller ─
  const siteHeader = document.getElementById('site-header');
  const drawer     = document.getElementById('mega-menu-drawer');
  const overlay    = document.getElementById('layanan-overlay');

  const produkTrigger   = document.getElementById('produk-trigger');
  const produkToggleBtn = document.getElementById('produk-toggle-btn');
  const produkChevron   = document.getElementById('produk-chevron');
  const paneProduk      = document.getElementById('mega-pane-produk');

  const layananTrigger   = document.getElementById('layanan-trigger');
  const layananToggleBtn = document.getElementById('layanan-toggle-btn');
  const layananChevron   = document.getElementById('layanan-chevron');
  const paneLayanan      = document.getElementById('mega-pane-layanan');

  let currentMenu = null;
  let closeTimer  = null;

  function syncAriaExpanded(activeType) {
    if (produkToggleBtn) {
      produkToggleBtn.setAttribute('aria-expanded', activeType === 'produk' ? 'true' : 'false');
    }
    if (layananToggleBtn) {
      layananToggleBtn.setAttribute('aria-expanded', activeType === 'layanan' ? 'true' : 'false');
    }
  }

  function openMegaMenu(type) {
    cancelClose();

    const isAlreadyOpen = (currentMenu !== null);

    if (type === 'produk') {
      if (produkChevron) produkChevron.style.transform = 'rotate(180deg)';
      if (layananChevron) layananChevron.style.transform = 'rotate(0deg)';

      if (paneLayanan) {
        paneLayanan.classList.add('hidden');
        paneLayanan.style.opacity = '0';
      }
      if (paneProduk) {
        paneProduk.classList.remove('hidden');
        requestAnimationFrame(() => {
          paneProduk.style.opacity = '1';
        });
      }
    } else if (type === 'layanan') {
      if (layananChevron) layananChevron.style.transform = 'rotate(180deg)';
      if (produkChevron) produkChevron.style.transform = 'rotate(0deg)';

      if (paneProduk) {
        paneProduk.classList.add('hidden');
        paneProduk.style.opacity = '0';
      }
      if (paneLayanan) {
        paneLayanan.classList.remove('hidden');
        requestAnimationFrame(() => {
          paneLayanan.style.opacity = '1';
        });
      }
    }

    currentMenu = type;
    syncAriaExpanded(type);

    if (!isAlreadyOpen && drawer) {
      drawer.inert = false;
      drawer.style.opacity = '1';
      drawer.style.transform = 'translateY(0)';
      drawer.style.pointerEvents = 'auto';
      if (siteHeader) siteHeader.style.borderBottomColor = 'transparent';
      if (overlay) {
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'auto';
      }
    }
  }

  function toggleMegaMenu(type) {
    if (currentMenu === type) {
      closeMegaMenu();
    } else {
      openMegaMenu(type);
    }
  }

  function scheduleClose(delay = 200) {
    if (closeTimer) clearTimeout(closeTimer);
    closeTimer = setTimeout(() => {
      closeMegaMenu();
    }, delay);
  }

  function cancelClose() {
    if (closeTimer) {
      clearTimeout(closeTimer);
      closeTimer = null;
    }
  }

  function closeMegaMenu() {
    cancelClose();
    if (drawer) {
      drawer.inert = true;
      drawer.style.opacity = '0';
      drawer.style.transform = 'translateY(-6px)';
      drawer.style.pointerEvents = 'none';
    }
    if (produkChevron) produkChevron.style.transform = 'rotate(0deg)';
    if (layananChevron) layananChevron.style.transform = 'rotate(0deg)';
    if (siteHeader) siteHeader.style.borderBottomColor = '';
    if (overlay) {
      overlay.style.opacity = '0';
      overlay.style.pointerEvents = 'none';
    }
    currentMenu = null;
    syncAriaExpanded(null);
  }

  if (produkTrigger) {
    produkTrigger.addEventListener('mouseenter', () => openMegaMenu('produk'));
  }
  if (produkToggleBtn) {
    produkToggleBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      toggleMegaMenu('produk');
    });
  }
  if (layananTrigger) {
    layananTrigger.addEventListener('mouseenter', () => openMegaMenu('layanan'));
  }
  if (layananToggleBtn) {
    layananToggleBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      toggleMegaMenu('layanan');
    });
  }

  if (drawer) {
    drawer.addEventListener('mouseenter', cancelClose);
    drawer.addEventListener('mouseleave', () => scheduleClose(200));
    drawer.querySelectorAll('a[href]').forEach(link => {
      link.addEventListener('click', () => closeMegaMenu());
    });
  }

  if (siteHeader) {
    siteHeader.addEventListener('mouseenter', cancelClose);
    siteHeader.addEventListener('mouseleave', () => scheduleClose(200));
  }

  if (overlay) {
    overlay.addEventListener('mouseenter', () => closeMegaMenu());
    overlay.addEventListener('click', () => closeMegaMenu());
  }

  document.querySelectorAll('.nav-direct-link').forEach(link => {
    link.addEventListener('mouseenter', () => closeMegaMenu());
    link.addEventListener('focus', () => closeMegaMenu());
  });

  document.addEventListener('click', (e) => {
    if (currentMenu && siteHeader && !siteHeader.contains(e.target)) {
      closeMegaMenu();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && currentMenu) {
      const prev = currentMenu;
      closeMegaMenu();
      if (prev === 'produk' && produkToggleBtn) produkToggleBtn.focus();
      if (prev === 'layanan' && layananToggleBtn) layananToggleBtn.focus();
    }
  });
});
