/**
 * Carousel horizontal full-bleed di beranda (Solusi Industri & Newsroom).
 *
 * Padding track diselaraskan dengan tepi container 1400px di atasnya, dan tombol panah
 * dinonaktifkan di ujung track. Fungsi scroll diekspos ke window karena dipanggil dari
 * atribut onclick tombol panah. Menggantikan dua script inline yang isinya identik.
 */
const CAROUSELS = [
  {
    header: 'solusi-header-container',
    track: 'solusi-carousel-track',
    card: '.solusi-carousel-card',
    prev: 'solusi-prev-btn',
    next: 'solusi-next-btn',
    fallbackStep: 384,
    scrollFn: 'scrollSolusiCarousel',
  },
  {
    header: 'news-header-container',
    track: 'news-carousel-track',
    card: '.news-carousel-card',
    prev: 'news-prev-btn',
    next: 'news-next-btn',
    fallbackStep: 360,
    scrollFn: 'scrollNewsCarousel',
  },
];

function registerEdgeCarousel(cfg) {
  const align = () => {
    const headerContainer = document.getElementById(cfg.header);
    const track = document.getElementById(cfg.track);
    if (!headerContainer || !track) return;

    const rect = headerContainer.getBoundingClientRect();
    const cs = window.getComputedStyle(headerContainer);
    const padLeft = parseFloat(cs.paddingLeft) || 24;
    const padRight = parseFloat(cs.paddingRight) || 24;

    const exactLeft = Math.max(24, Math.round(rect.left + padLeft));
    const exactRight = Math.max(24, Math.round(window.innerWidth - rect.right + padRight));

    track.style.paddingLeft = exactLeft + 'px';
    track.style.paddingRight = exactRight + 'px';
    track.style.scrollPaddingLeft = exactLeft + 'px';
    track.style.scrollPaddingRight = exactRight + 'px';
  };

  const scroll = (direction) => {
    const track = document.getElementById(cfg.track);
    if (!track) return;
    const card = track.querySelector(cfg.card);
    const scrollAmount = card ? (card.offsetWidth + 24) : cfg.fallbackStep;
    track.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
  };

  const updateControls = () => {
    const track = document.getElementById(cfg.track);
    const prevBtn = document.getElementById(cfg.prev);
    const nextBtn = document.getElementById(cfg.next);
    if (!track) return;

    const canScroll = track.scrollWidth > (track.clientWidth + 5);
    if (!canScroll) {
      if (prevBtn) prevBtn.disabled = true;
      if (nextBtn) nextBtn.disabled = true;
      return;
    }

    const isAtStart = track.scrollLeft <= 8;
    const isAtEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 12;

    if (prevBtn) prevBtn.disabled = isAtStart;
    if (nextBtn) nextBtn.disabled = isAtEnd;
  };

  window[cfg.scrollFn] = scroll;

  document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById(cfg.track);
    if (!track) return;

    window.addEventListener('resize', () => {
      align();
      updateControls();
    });

    align();
    track.addEventListener('scroll', updateControls, { passive: true });
    setTimeout(() => {
      align();
      updateControls();
    }, 100);
  });
}

CAROUSELS.forEach(registerEdgeCarousel);
