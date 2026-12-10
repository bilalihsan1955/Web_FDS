/**
 * Widget chatbot AI (markup: resources/views/partials/chatbot.blade.php, API: POST /wp-json/fds/v1/chat).
 * Dimuat lazy oleh app.js hanya bila elemen [data-fds-chatbot] dirender (chatbot aktif di WP Admin).
 * Riwayat disimpan di sessionStorage; teks jawaban selalu dirender sebagai teks (bukan HTML).
 */
const STORAGE_KEY = 'fds_chatbot_v1';
const PASS_KEY = 'fds_chatbot_pass';
const MAX_TURNS = 12;
const LINK_RE = /(https?:\/\/[^\s)]+)/g;
// Saat server menjawab "sedang ramai" (503 busy), coba lagi setelah jeda ini (total ±55 detik).
const RETRY_DELAYS = [3000, 5000, 8000, 10000, 12000, 15000];
const TURNSTILE_SRC = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';

const wait = (ms) => new Promise((resolve) => { window.setTimeout(resolve, ms); });

function readPass() {
  try {
    return window.sessionStorage.getItem(PASS_KEY) || '';
  } catch {
    return '';
  }
}

function savePass(pass) {
  try {
    window.sessionStorage.setItem(PASS_KEY, pass);
  } catch { /* sessionStorage terblokir — verifikasi diminta lagi saat lonjakan berikutnya */ }
}

async function postChat(endpoint, body) {
  const res = await fetch(endpoint, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body),
  });
  // Buang BOM di awal respons (file PHP ber-BOM di server bisa membuat JSON.parse gagal).
  const data = await res.text()
    .then((raw) => JSON.parse(raw.replace(/^\uFEFF+/, '') || '{}'))
    .catch(() => ({}));
  return { ok: res.ok, data };
}

let turnstileScript;
function loadTurnstile() {
  turnstileScript ??= new Promise((resolve, reject) => {
    if (window.turnstile) {
      resolve(window.turnstile);
      return;
    }
    const s = document.createElement('script');
    s.src = TURNSTILE_SRC;
    s.async = true;
    s.onload = () => resolve(window.turnstile);
    s.onerror = reject;
    document.head.appendChild(s);
  });
  return turnstileScript;
}

/** Verifikasi Cloudflare Turnstile di dalam panel chat; hanya diminta server saat lalu lintas melonjak. */
async function solveTurnstile(sitekey, log) {
  const turnstile = await loadTurnstile();
  const box = document.createElement('div');
  box.className = 'flex justify-start';
  log.appendChild(box);
  log.scrollTop = log.scrollHeight;
  try {
    return await new Promise((resolve, reject) => {
      turnstile.render(box, {
        sitekey,
        language: 'id',
        callback: resolve,
        'error-callback': () => reject(new Error('turnstile')),
        'expired-callback': () => reject(new Error('turnstile')),
      });
    });
  } finally {
    box.remove();
  }
}

function loadHistory() {
  try {
    const raw = window.sessionStorage.getItem(STORAGE_KEY);
    return raw ? JSON.parse(raw) : [];
  } catch { /* sessionStorage terblokir — mulai percakapan baru */
    return [];
  }
}

function saveHistory(history) {
  try {
    window.sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history.slice(-MAX_TURNS)));
  } catch { /* sessionStorage penuh/terblokir — riwayat hanya di memori */ }
}

/** Hanya tautan ke situs ini atau WhatsApp yang dijadikan link; selebihnya tetap teks. */
function isSafeLink(url) {
  try {
    const { hostname, protocol } = new URL(url);
    return protocol.startsWith('http') && (hostname === window.location.hostname || hostname === 'wa.me');
  } catch {
    return false;
  }
}

function renderText(el, text) {
  text.split(LINK_RE).forEach((part) => {
    if (part.match(LINK_RE) && isSafeLink(part.replace(/[.,;:]+$/, ''))) {
      const href = part.replace(/[.,;:]+$/, '');
      const a = document.createElement('a');
      a.href = href;
      a.textContent = href.replace(/^https?:\/\//, '');
      a.className = 'underline decoration-[#0f808a]/40 underline-offset-2 hover:decoration-[#0f808a] break-all';
      if (new URL(href).hostname !== window.location.hostname) {
        a.target = '_blank';
        a.rel = 'noopener';
      }
      el.appendChild(a);
      el.appendChild(document.createTextNode(part.slice(href.length)));
    } else {
      el.appendChild(document.createTextNode(part));
    }
  });
}

function bubble(log, role, text) {
  const row = document.createElement('div');
  row.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';
  const el = document.createElement('div');
  el.className = role === 'user'
    ? 'max-w-[85%] rounded-[1.25rem] rounded-br-md bg-[#0f808a] text-white px-4 py-2.5 text-[14px] leading-relaxed whitespace-pre-line'
    : 'max-w-[88%] rounded-[1.25rem] rounded-bl-md bg-white text-[#1d1d1f] border border-black/[0.06] shadow-[0_1px_2px_rgba(0,0,0,0.04)] px-4 py-2.5 text-[14px] leading-relaxed whitespace-pre-line';
  renderText(el, text);
  row.appendChild(el);
  log.appendChild(row);
  log.scrollTop = log.scrollHeight;
  return row;
}

export function initChatbot(root) {
  const panel = root.querySelector('#fds-chatbot-panel');
  const toggle = root.querySelector('[data-chatbot-toggle]');
  const log = root.querySelector('[data-chatbot-log]');
  const form = root.querySelector('[data-chatbot-form]');
  const input = root.querySelector('#fds-chatbot-input');
  const send = root.querySelector('[data-chatbot-send]');
  const endpoint = root.dataset.endpoint;
  let history = loadHistory();
  let busy = false;

  // Di halaman Layanan, tombol naik agar tidak menutupi bilah CTA bawah versi seluler.
  if (document.getElementById('fds-mobile-sticky-cta')) root.classList.add('max-lg:bottom-24');

  const renderAll = () => {
    log.textContent = '';
    bubble(log, 'assistant', root.dataset.welcome || 'Halo, ada yang bisa kami bantu?');
    history.forEach((m) => bubble(log, m.role, m.content));
  };

  const setOpen = (open) => {
    panel.classList.toggle('hidden', !open);
    panel.classList.toggle('flex', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'Tutup asisten chat' : 'Buka asisten chat');
    toggle.querySelector('[data-chatbot-icon-open]').classList.toggle('hidden', open);
    toggle.querySelector('[data-chatbot-icon-close]').classList.toggle('hidden', !open);
    if (open) {
      renderAll();
      input.focus();
      window.fdsTrackEvent?.('chatbot_open', {});
    }
  };

  toggle.addEventListener('click', () => setOpen(panel.classList.contains('hidden')));
  root.querySelector('[data-chatbot-close]').addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !panel.classList.contains('hidden')) setOpen(false);
  });

  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      form.requestSubmit();
    }
  });
  // Seperti WhatsApp: 1 baris setinggi tombol kirim, tumbuh hingga ±5 baris, baru setelah itu bisa di-scroll.
  const MAX_INPUT_HEIGHT = 128;
  const autoGrow = () => {
    input.style.height = 'auto';
    const borders = input.offsetHeight - input.clientHeight;
    const needed = input.scrollHeight + borders;
    input.style.height = `${Math.min(needed, MAX_INPUT_HEIGHT)}px`;
    input.style.overflowY = needed > MAX_INPUT_HEIGHT ? 'auto' : 'hidden';
  };
  input.addEventListener('input', autoGrow);

  /**
   * Kirim percakapan; tangani antrean penuh (coba lagi dengan jeda) dan verifikasi saat lonjakan.
   * @returns {Promise<{ok: boolean, text: string, model?: string, source?: string}>}
   */
  const ask = async (messages, setStatus) => {
    let turnstile = '';
    for (let attempt = 0; ; attempt += 1) {
      const { ok, data } = await postChat(endpoint, { messages, pass: readPass(), turnstile });
      turnstile = '';
      if (data.pass) savePass(data.pass);
      if (ok && data.reply) return { ok, text: data.reply, model: data.model || '', source: data.source || '' };

      if (data.challenge === 'turnstile' && data.sitekey && attempt < RETRY_DELAYS.length) {
        setStatus('Verifikasi singkat dulu, ya.');
        turnstile = await solveTurnstile(data.sitekey, log).catch(() => '');
        if (!turnstile) return { ok: false, text: data.error };
        setStatus('Sedang mengetik...');
      } else if (data.busy && attempt < RETRY_DELAYS.length) {
        setStatus('Asisten sedang ramai, menunggu giliran...');
        await wait(Math.max(RETRY_DELAYS[attempt], (data.retry_after || 0) * 1000));
        setStatus('Sedang mengetik...');
      } else {
        return { ok: false, text: data.error };
      }
    }
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const question = input.value.trim();
    if (!question || busy) return;

    busy = true;
    send.disabled = true;
    input.value = '';
    autoGrow();
    history.push({ role: 'user', content: question });
    bubble(log, 'user', question);
    const typing = bubble(log, 'assistant', 'Sedang mengetik...');
    typing.firstChild.classList.add('text-[#86868b]', 'italic');
    const setStatus = (text) => { typing.firstChild.textContent = text; };

    let reply;
    try {
      reply = await ask(history.slice(-MAX_TURNS), setStatus);
    } catch {
      reply = null;
    }
    if (reply?.ok) {
      history.push({ role: 'assistant', content: reply.text });
      saveHistory(history);
      window.fdsTrackEvent?.('chatbot_message', { model: reply.model, source: reply.source });
    } else {
      history.pop();
    }
    reply = reply?.text;

    typing.remove();
    bubble(log, 'assistant', reply || 'Maaf, asisten sedang tidak dapat dihubungi. Silakan hubungi tim kami lewat halaman Kontak.');
    busy = false;
    send.disabled = false;
    input.focus();
  });
}
