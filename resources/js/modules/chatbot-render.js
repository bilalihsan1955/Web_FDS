/**
 * Tampilan pesan chatbot: markdown sederhana (paragraf, daftar "- " / "1. ", **tebal**) dan tombol aksi
 * (produk, Minta Penawaran, WhatsApp Sales). Semua teks dibuat lewat createElement/textContent,
 * tidak pernah innerHTML, dan hanya tautan ke situs ini atau wa.me yang dijadikan link.
 */
const LINK_RE = /(https?:\/\/[^\s)]+)/g;
const SVG_NS = 'http://www.w3.org/2000/svg';

const BUBBLE_USER = 'max-w-[85%] rounded-[1.25rem] rounded-br-md bg-[#0f808a] text-white px-4 py-2.5 text-[14px] leading-relaxed whitespace-pre-line';
const BUBBLE_BOT = 'max-w-[88%] rounded-[1.25rem] rounded-bl-md bg-white text-[#1d1d1f] border border-black/[0.06] shadow-[0_1px_2px_rgba(0,0,0,0.04)] px-4 py-3 text-[14px] leading-relaxed space-y-2';
const ACTION_BASE = 'group inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-[13px] font-medium transition-colors';
const ACTION_PRIMARY = `${ACTION_BASE} bg-[#0f808a] text-white hover:bg-[#0a555c]`;
const ACTION_SECONDARY = `${ACTION_BASE} bg-white text-[#0f808a] border border-[#0f808a]/25 hover:bg-[#0f808a]/[0.06]`;

const WHATSAPP_HOSTS = ['wa.me', 'api.whatsapp.com', 'web.whatsapp.com', 'whatsapp.com'];

/** Situs ini, WhatsApp, atau mailto (khusus tombol); selain itu tidak pernah dijadikan link. */
export function isSafeLink(url, allowMail = false) {
  try {
    const { hostname, protocol } = new URL(url);
    if (protocol === 'mailto:') return allowMail;
    return /^https?:$/.test(protocol) && (hostname === window.location.hostname || WHATSAPP_HOSTS.includes(hostname));
  } catch {
    return false;
  }
}

function openOutside(a, href) {
  const { hostname, protocol } = new URL(href);
  if (protocol.startsWith('http') && hostname !== window.location.hostname) {
    a.target = '_blank';
    a.rel = 'noopener';
  }
}

function renderText(el, text) {
  text.split(LINK_RE).forEach((part) => {
    const href = part.replace(/[.,;:]+$/, '');
    if (part.match(LINK_RE) && isSafeLink(href)) {
      const a = document.createElement('a');
      a.href = href;
      a.textContent = href.replace(/^https?:\/\//, '');
      a.className = 'underline decoration-[#0f808a]/40 underline-offset-2 hover:decoration-[#0f808a] break-all';
      openOutside(a, href);
      el.append(a, document.createTextNode(part.slice(href.length)));
    } else if (part) {
      el.appendChild(document.createTextNode(part));
    }
  });
}

function renderInline(el, text) {
  text.split(/(\*\*[^*\n]+\*\*)/g).forEach((part) => {
    if (/^\*\*[^*\n]+\*\*$/.test(part)) {
      const strong = document.createElement('strong');
      strong.className = 'font-semibold';
      renderText(strong, part.slice(2, -2));
      el.appendChild(strong);
    } else if (part) {
      renderText(el, part);
    }
  });
}

/** Baris kosong memisah paragraf; baris "- " / "1. " berurutan menjadi satu daftar. */
function renderRich(el, text) {
  let list = null;
  let para = null;
  text.split('\n').forEach((raw) => {
    const line = raw.trim();
    const bullet = line.match(/^[-•]\s+(.*)$/);
    const numbered = line.match(/^\d+[.)]\s+(.*)$/);
    if (bullet || numbered) {
      const tag = bullet ? 'UL' : 'OL';
      if (list?.tagName !== tag) {
        list = document.createElement(tag);
        list.className = `${bullet ? 'list-disc' : 'list-decimal'} pl-5 space-y-1 marker:text-[#0f808a]`;
        el.appendChild(list);
      }
      const li = document.createElement('li');
      renderInline(li, (bullet || numbered)[1]);
      list.appendChild(li);
      para = null;
      return;
    }
    list = null;
    if (!line) {
      para = null;
      return;
    }
    if (para) {
      para.appendChild(document.createElement('br'));
    } else {
      para = document.createElement('p');
      el.appendChild(para);
    }
    renderInline(para, line);
  });
}

/** Panah diagonal CTA situs (AGENTS Rule 14) dengan gerak kecil saat hover. */
function arrowIcon() {
  const svg = document.createElementNS(SVG_NS, 'svg');
  svg.setAttribute('viewBox', '0 0 24 24');
  svg.setAttribute('fill', 'none');
  svg.setAttribute('stroke', 'currentColor');
  svg.setAttribute('stroke-width', '2');
  svg.setAttribute('stroke-linecap', 'round');
  svg.setAttribute('aria-hidden', 'true');
  svg.setAttribute('class', 'w-3 h-3 transition-transform group-hover:translate-x-[2.5px] group-hover:-translate-y-[2.5px]');
  ['M6 6h12v12', 'M6 18 18 6'].forEach((d) => {
    const path = document.createElementNS(SVG_NS, 'path');
    path.setAttribute('d', d);
    svg.appendChild(path);
  });
  return svg;
}

function renderActions(row, actions) {
  const safe = (Array.isArray(actions) ? actions : []).filter((a) => a?.label && isSafeLink(a.url, true));
  if (!safe.length) return;
  const wrap = document.createElement('div');
  wrap.className = 'flex flex-wrap gap-2 mt-2 max-w-[88%]';
  safe.forEach((action) => {
    const a = document.createElement('a');
    a.href = action.url;
    a.className = action.kind === 'form' ? ACTION_PRIMARY : ACTION_SECONDARY;
    a.append(document.createTextNode(action.label), arrowIcon());
    openOutside(a, action.url);
    a.addEventListener('click', () => window.fdsTrackEvent?.('chatbot_action', { kind: action.kind || '', label: action.label }));
    wrap.appendChild(a);
  });
  row.appendChild(wrap);
}

/** Satu baris pesan; jawaban asisten bisa membawa tombol aksi di bawahnya. */
export function bubble(log, role, text, actions = []) {
  const row = document.createElement('div');
  const el = document.createElement('div');
  if (role === 'user') {
    row.className = 'flex justify-end';
    el.className = BUBBLE_USER;
    renderText(el, text);
    row.appendChild(el);
  } else {
    row.className = 'flex flex-col items-start';
    el.className = BUBBLE_BOT;
    renderRich(el, text);
    row.appendChild(el);
    renderActions(row, actions);
  }
  log.appendChild(row);
  log.scrollTop = log.scrollHeight;
  return row;
}
