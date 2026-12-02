{{-- ========================================================== --}}
{{-- 3. SOLUSI INDUSTRI ΓÇö 100% Dinamis dari WP Admin            --}}
{{-- ========================================================== --}}
<section id="solusi" class="relative bg-gradient-to-br from-[#13abb9] via-[#0f808a] to-[#0a555c] py-24 sm:py-32 overflow-hidden">
  
  {{-- Vector Background: Lekukan Gelombang Organik Fluida (Harmonis dengan Teal Sistem #0f808a) --}}
  <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" style="contain: layout paint;">
    <svg class="absolute inset-0 w-full h-full object-cover" viewBox="0 0 1440 700" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        {{-- Ambient Bottom-Left Glow --}}
        <radialGradient id="solusi-ambient-bl" cx="10%" cy="90%" r="75%" fx="0%" fy="100%">
          <stop offset="0%" stop-color="#ffffff" stop-opacity="0.22" />
          <stop offset="45%" stop-color="#46deec" stop-opacity="0.12" />
          <stop offset="100%" stop-color="#0f808a" stop-opacity="0.0" />
        </radialGradient>

        {{-- Gradient Fade di Bagian Bawah --}}
        <linearGradient id="solusi-bottom-dark" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#0f808a" stop-opacity="0.0" />
          <stop offset="50%" stop-color="#0a555c" stop-opacity="0.25" />
          <stop offset="100%" stop-color="#052b2e" stop-opacity="0.65" />
        </linearGradient>

        {{-- Lapisan 1 (Terluar - Lekukan Halus, Menukik Anggun & Mengangkat di Ujung Kanan) --}}
        <linearGradient id="solusi-wave-fill1" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#ffffff" stop-opacity="0.12" />
          <stop offset="45%" stop-color="#75e6f0" stop-opacity="0.15" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.60" />
        </linearGradient>

        {{-- Lapisan 2 (Tengah - Aksen Biru Hidup dengan Gradasi Lembut) --}}
        <linearGradient id="solusi-wave-fill2" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#a3eef5" stop-opacity="0.20" />
          <stop offset="45%" stop-color="#46deec" stop-opacity="0.18" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.70" />
        </linearGradient>

        {{-- Lapisan 3 (Inti Luminous Wave di Sudut Kiri Bawah) --}}
        <linearGradient id="solusi-wave-fill3" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#ffffff" stop-opacity="0.22" />
          <stop offset="45%" stop-color="#46deec" stop-opacity="0.20" />
          <stop offset="100%" stop-color="#052b2e" stop-opacity="0.80" />
        </linearGradient>

        {{-- Lapisan 4 (Aksen Halus di Ujung Gelombang) --}}
        <linearGradient id="solusi-wave-fill4" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#d1f7fa" stop-opacity="0.25" />
          <stop offset="45%" stop-color="#18d6e7" stop-opacity="0.15" />
          <stop offset="100%" stop-color="#031e20" stop-opacity="0.85" />
        </linearGradient>
      </defs>

      <!-- Ambient Light Kiri Bawah -->
      <rect width="1440" height="700" fill="url(#solusi-ambient-bl)" />

      <!-- 4 Lapisan Vektor Organik: Mengalir Luwes, Elegan & Mengangkat di Sisi Kanan -->
      <path d="M0,110 C280,130 580,270 860,420 C1120,550 1300,570 1440,520 L1440,700 L0,700 Z" fill="url(#solusi-wave-fill1)" />
      <path d="M0,250 C280,290 560,410 820,530 C1060,610 1260,620 1440,580 L1440,700 L0,700 Z" fill="url(#solusi-wave-fill2)" />
      <path d="M0,390 C250,420 500,500 740,580 C980,640 1200,645 1440,620 L1440,700 L0,700 Z" fill="url(#solusi-wave-fill3)" />
      <path d="M0,510 C180,520 380,580 600,630 C840,670 1100,675 1440,655 L1440,700 L0,700 Z" fill="url(#solusi-wave-fill4)" />

      <!-- Gradient Overlay di Bagian Bawah untuk Transisi Halus -->
      <rect y="420" width="1440" height="280" fill="url(#solusi-bottom-dark)" />
    </svg>
  </div>

  {{-- Header inside 1400px Container --}}
  <x-reveal id="solusi-header-container" class="max-w-[1400px] mx-auto px-6 lg:px-12 mb-12 sm:mb-14 relative z-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div>
        <p class="text-[13px] font-semibold text-white/90 tracking-wide mb-4">{{ $fds_clean($solusi_data['badge']) }}</p>
        <h2 class="text-[36px] sm:text-[48px] font-semibold tracking-[-0.03em] text-white leading-[1.1] max-w-[640px]">
          {{ $fds_clean($solusi_data['title']) }}
        </h2>
      </div>
      @if(!empty($solusi_data['cta_text']))
      <div class="flex-shrink-0">
        <a href="{!! esc_url(!empty($solusi_data['cta_url']) ? $solusi_data['cta_url'] : home_url('/layanan/')) !!}"
           class="group inline-flex items-center justify-center gap-2 min-h-[44px] bg-white hover:bg-[#f5f5f7] active:scale-[0.97] text-[#052b2e] hover:text-[#0a555c] text-[14px] font-semibold px-6 py-2.5 rounded-full transition-all duration-150 shadow-md leading-none">
          <span>{{ $fds_clean($solusi_data['cta_text']) }}</span>
          <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 6h12v12"/>
            <path d="M6 18 18 6"/>
          </svg>
        </a>
      </div>
      @endif
    </div>
  </x-reveal>

  {{-- Full Width Carousel Track (Apple Style: Horizontal Slide Carousel + Stretched-Link UX) --}}
  @if(!empty($solusi_data['cards']))
  <div class="w-full relative z-10">
    <x-reveal-group :step="55" :modulo="4" data-reveal-carousel="true" id="solusi-carousel-track"
         class="flex gap-6 overflow-x-auto snap-x snap-proximity pb-6 pt-2 hide-scrollbar w-full solusi-track-padding">

      @foreach($solusi_data['cards'] as $card)
      @php
        $card_view    = $solusi_card_views[$loop->index];
        $card_href    = $card_view['href'];
        $card_img_url = $card_view['img_url'];
        $card_alt_raw = $card_view['alt_raw'];
        $card_cta_lbl = $card_view['cta_lbl'];
      @endphp
      <article class="solusi-carousel-card fds-service-card fds-service-card--dark fds-service-card--interactive w-[280px] sm:w-[320px] md:w-[340px] lg:w-[360px] min-h-[420px] sm:min-h-[440px] flex-shrink-0 snap-start bg-[#052b2e] rounded-[1.5rem] overflow-hidden group hover:bg-[#0a555c] transition-[transform,background-color,border-color] duration-200 flex flex-col justify-between select-none shadow-md border border-white/15 cursor-pointer">
        <div>
          {{-- Image Box --}}
          <div class="h-[170px] sm:h-[190px] overflow-hidden relative bg-[#031e20]">
            <img src="{!! esc_url($card_img_url) !!}"
                 alt="{{ $fds_clean($card_alt_raw) }}"
                 width="720"
                 height="380"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#052b2e]/80 via-transparent to-transparent pointer-events-none"></div>
          </div>

          {{-- Body --}}
          <div class="p-5 sm:p-6 pb-3">
            <h3 class="text-[17px] sm:text-[19px] font-semibold text-white mb-2 leading-snug">
              <a href="{!! esc_url($card_href) !!}" class="fds-stretched-link text-white group-hover:text-[#75e6f0] transition-colors">
                {{ $fds_clean($card['title'] ?? '') }}
              </a>
            </h3>
            @if(!empty($card['desc']))
            <p class="text-[13.5px] sm:text-[14px] text-white/85 leading-[1.62]">
              {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_clean($card['desc'])))) !!}
            </p>
            @endif
          </div>
        </div>

        {{-- Footer Cue --}}
        <div class="px-5 sm:px-6 pb-5 sm:pb-6 pt-0">
          <div class="pt-3.5 border-t border-white/[0.12] flex items-center justify-end gap-2">
            <span class="fds-card-cta-cue text-[13.5px] font-semibold text-white group-hover:text-[#75e6f0] inline-flex items-center gap-1.5 transition-colors leading-none flex-shrink-0" aria-hidden="true">
              <span>{{ $fds_clean($card_cta_lbl) }}</span>
              <svg class="w-[18px] h-[18px] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 6h12v12"/>
                <path d="M6 18 18 6"/>
              </svg>
            </span>
          </div>
        </div>
      </article>
      @endforeach

    </x-reveal-group>
  </div>

  {{-- Bottom Right Circular Arrow Buttons (44px Minimum Tap Target) --}}
  <x-reveal :delay="150" class="max-w-[1400px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="flex items-center justify-end gap-3 mt-6">
      <button id="solusi-prev-btn" type="button" onclick="scrollSolusiCarousel(-1)" aria-label="Sebelumnya"
              class="w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 active:scale-95 flex items-center justify-center text-white transition-all disabled:opacity-25 disabled:cursor-not-allowed border border-white/20 cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
      </button>
      <button id="solusi-next-btn" type="button" onclick="scrollSolusiCarousel(1)" aria-label="Berikutnya"
              class="w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 active:scale-95 flex items-center justify-center text-white transition-all disabled:opacity-25 disabled:cursor-not-allowed border border-white/20 cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </button>
    </div>
  </x-reveal>
  @endif
</section>

<style>
  .solusi-track-padding {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
    scroll-padding-left: 1.5rem;
    scroll-padding-right: 1.5rem;
  }
  @media (min-width: 1024px) {
    .solusi-track-padding {
      padding-left: max(3rem, calc((100% - 1400px) / 2 + 3rem));
      padding-right: max(3rem, calc((100% - 1400px) / 2 + 3rem));
      scroll-padding-left: max(3rem, calc((100% - 1400px) / 2 + 3rem));
      scroll-padding-right: max(3rem, calc((100% - 1400px) / 2 + 3rem));
    }
  }
  .hide-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
  .hide-scrollbar::-webkit-scrollbar {
    display: none;
  }
</style>
