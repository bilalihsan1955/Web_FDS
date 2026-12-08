/**
 * Atur animasi reveal bertahap untuk anak-anak [data-reveal-group]:
 * memberi data-aos (tipe) dan data-aos-delay (stagger, modulo, atau mode carousel).
 */
export function processRevealGroups() {
  document.querySelectorAll('[data-reveal-group]').forEach((group) => {
    const type = group.getAttribute('data-reveal-type') || 'fade-up';
    const step = parseInt(group.getAttribute('data-reveal-step') || '160', 10);
    const base = parseInt(group.getAttribute('data-reveal-base') || '0', 10);
    const modulo = parseInt(group.getAttribute('data-reveal-modulo') || '0', 10);
    const selector = group.getAttribute('data-reveal-selector');
    const isCarousel = group.getAttribute('data-reveal-carousel') === 'true';

    let items;
    if (selector) {
      items = Array.from(group.querySelectorAll(selector));
    } else {
      items = Array.from(group.children).filter(
        (el) => el.nodeType === 1 && !['SCRIPT', 'STYLE', 'TEMPLATE'].includes(el.tagName)
      );
    }

    items.forEach((item, index) => {
      if (isCarousel) {
        item.setAttribute('data-reveal-carousel-child', 'true');
      }
      if (!item.hasAttribute('data-aos')) {
        item.setAttribute('data-aos', type);
      }
      if (!item.hasAttribute('data-aos-delay')) {
        let delay;
        if (isCarousel) {
          delay = Math.min(index, 3) * step + base;
        } else {
          delay = modulo > 0 ? (index % modulo) * step + base : index * step + base;
        }
        if (delay > 0) {
          item.setAttribute('data-aos-delay', delay.toString());
        }
      }
    });
  });
}

/** Tandai kartu interaktif selesai reveal agar efek hover berikutnya langsung (tanpa delay). */
export function markCardSettled(el) {
  if (!el || !el.classList || !el.classList.contains('fds-service-card') || el.classList.contains('fds-aos-settled')) {
    return;
  }
  const delayMs = parseInt(el.getAttribute('data-aos-delay') || '0', 10);
  window.setTimeout(() => {
    el.classList.add('fds-aos-settled');
  }, Math.max(0, delayMs) + 460);
}
