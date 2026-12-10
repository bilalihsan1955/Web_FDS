{{-- Chatbot AI (App\Chatbot). Data: App\View\Composers\ChatbotWidget. Perilaku: resources/js/modules/chatbot.js --}}
{{-- Kiri bawah: kanan bawah dipakai plugin social chat (WhatsApp) & snackbar formulir. --}}
<div id="fds-chatbot"
     class="fixed bottom-5 left-5 z-[9995] flex flex-col items-start gap-3"
     data-fds-chatbot
     data-endpoint="{!! esc_url($fds_chatbot['endpoint']) !!}"
     data-welcome="{{ $fds_chatbot['welcome'] }}"
     data-actions="{{ $fds_chatbot['actions'] }}">
  <section id="fds-chatbot-panel"
           class="hidden flex-col w-[min(380px,calc(100vw-2.5rem))] h-[min(560px,calc(100dvh-7rem))] bg-white rounded-[1.5rem] border border-black/[0.08] shadow-[0_24px_60px_-12px_rgba(0,0,0,0.22)] overflow-hidden"
           role="dialog" aria-labelledby="fds-chatbot-title">
    <header class="flex items-start justify-between gap-3 px-5 pt-4 pb-3.5 bg-white border-b border-black/[0.08]">
      <div class="min-w-0">
        <h2 id="fds-chatbot-title" class="font-display text-[16px] font-semibold tracking-[-0.01em] text-[#1d1d1f] leading-tight">Asisten FDS</h2>
        <p class="text-[12px] text-[#86868b] mt-1 leading-snug">Asisten virtual Full Drone Solutions</p>
      </div>
      <button type="button" data-chatbot-close class="shrink-0 w-9 h-9 -mr-2 -mt-1 rounded-full flex items-center justify-center text-[#86868b] hover:text-[#1d1d1f] hover:bg-[#f5f5f7] transition-colors" aria-label="Tutup chat">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </header>

    <div data-chatbot-log data-lenis-prevent class="flex-1 overflow-y-auto overscroll-contain [scrollbar-width:thin] px-4 py-5 space-y-3 bg-[#f5f5f7]" aria-live="polite"></div>

    <form data-chatbot-form class="px-3 pt-3 pb-2.5 border-t border-black/[0.08] bg-white">
      <div class="flex items-end gap-2">
        <label for="fds-chatbot-input" class="sr-only">Tulis pertanyaan</label>
        <textarea id="fds-chatbot-input" rows="1" maxlength="1000" placeholder="Tulis pertanyaan Anda..."
                  class="flex-1 block resize-none h-11 min-h-11 max-h-32 overflow-y-hidden [scrollbar-width:thin] rounded-[1.25rem] border border-black/[0.12] bg-[#f5f5f7] px-4 py-2.5 text-[14px] leading-[22px] text-[#1d1d1f] placeholder:text-[#86868b] focus:outline-none focus:bg-white focus:border-[#0f808a] focus:ring-2 focus:ring-[#0f808a]/20 transition-colors"></textarea>
        <button type="submit" data-chatbot-send class="shrink-0 w-11 h-11 rounded-full bg-[#0f808a] hover:bg-[#0a555c] disabled:opacity-50 text-white flex items-center justify-center transition-colors" aria-label="Kirim pertanyaan">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg>
        </button>
      </div>
      <p class="text-[11px] text-[#86868b] leading-snug mt-2 px-1">Jawaban dibuat AI dan bisa keliru. Untuk penawaran resmi, hubungi tim sales.</p>
    </form>
  </section>

  <button type="button" data-chatbot-toggle aria-controls="fds-chatbot-panel" aria-expanded="false" aria-label="Buka asisten chat"
          class="w-14 h-14 rounded-full bg-[#0f808a] hover:bg-[#0a555c] text-white shadow-[0_12px_30px_-8px_rgba(15,128,138,0.6)] flex items-center justify-center transition-colors">
    {{-- Ikon dibungkus span: aturan CSS kritis `svg { display: inline-block }` mengalahkan kelas `hidden` pada <svg>. --}}
    <span data-chatbot-icon-open class="flex"><svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg></span>
    <span data-chatbot-icon-close class="hidden"><svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
  </button>
</div>
