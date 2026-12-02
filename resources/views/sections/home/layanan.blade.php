{{-- ========================================================== --}}
{{-- ========================================================== --}}
{{-- 5. LAYANAN ENTERPRISE                                     --}}
{{-- ========================================================== --}}
@if(!empty($layanan_items) || !empty($hp['layanan_title']))
<section id="layanan" class="relative bg-gradient-to-br from-[#13abb9] via-[#0f808a] to-[#0a555c] py-24 sm:py-32">
  
  {{-- Vector Background: Lekukan Gelombang Organik Fluida (Harmonis dengan Teal Sistem #0f808a) --}}
  <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" style="contain: layout paint;">
    <svg class="absolute inset-0 w-full h-full object-cover" viewBox="0 0 1440 700" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        {{-- Ambient Bottom-Left Glow --}}
        <radialGradient id="layanan-ambient-bl" cx="10%" cy="90%" r="75%" fx="0%" fy="100%">
          <stop offset="0%" stop-color="#ffffff" stop-opacity="0.22" />
          <stop offset="45%" stop-color="#46deec" stop-opacity="0.12" />
          <stop offset="100%" stop-color="#0f808a" stop-opacity="0.0" />
        </radialGradient>

        {{-- Gradient Fade di Bagian Bawah --}}
        <linearGradient id="layanan-bottom-dark" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#0f808a" stop-opacity="0.0" />
          <stop offset="50%" stop-color="#0a555c" stop-opacity="0.25" />
          <stop offset="100%" stop-color="#052b2e" stop-opacity="0.65" />
        </linearGradient>

        {{-- Lapisan 1 (Terluar - Lekukan Lebih Dalam, Halus, Alami & Tidak Datar) --}}
        <linearGradient id="layanan-curve-fill1" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#ffffff" stop-opacity="0.12" />
          <stop offset="45%" stop-color="#75e6f0" stop-opacity="0.15" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.60" />
        </linearGradient>

        {{-- Lapisan 2 (Tengah - Aksen Teal Hidup dengan Gradasi Lembut) --}}
        <linearGradient id="layanan-curve-fill2" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#a3eef5" stop-opacity="0.20" />
          <stop offset="45%" stop-color="#46deec" stop-opacity="0.18" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.70" />
        </linearGradient>

        {{-- Lapisan 3 (Inti Luminous Wave di Sudut Kiri Bawah) --}}
        <linearGradient id="layanan-curve-fill3" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#ffffff" stop-opacity="0.22" />
          <stop offset="45%" stop-color="#46deec" stop-opacity="0.20" />
          <stop offset="100%" stop-color="#052b2e" stop-opacity="0.80" />
        </linearGradient>

        {{-- Lapisan 4 (Aksen Halus di Ujung Gelombang) --}}
        <linearGradient id="layanan-curve-fill4" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#d1f7fa" stop-opacity="0.25" />
          <stop offset="45%" stop-color="#18d6e7" stop-opacity="0.15" />
          <stop offset="100%" stop-color="#031e20" stop-opacity="0.85" />
        </linearGradient>
      </defs>

      <!-- Ambient Light Kiri Bawah -->
      <rect width="1440" height="700" fill="url(#layanan-ambient-bl)" />

      <!-- 4 Lapisan Vektor Organik: Lapisan Atas Dibuat Sangat Halus & Mengalir Luwes -->
      <path d="M0,130 C260,150 540,290 820,440 C1080,570 1280,590 1440,540 L1440,700 L0,700 Z" fill="url(#layanan-curve-fill1)" />
      <path d="M0,290 C280,330 560,460 820,570 C1040,640 1260,655 1440,625 L1440,700 L0,700 Z" fill="url(#layanan-curve-fill2)" />
      <path d="M0,430 C240,450 480,530 720,610 C940,660 1180,670 1440,650 L1440,700 L0,700 Z" fill="url(#layanan-curve-fill3)" />
      <path d="M0,540 C180,550 360,610 560,650 C780,680 1060,685 1440,670 L1440,700 L0,700 Z" fill="url(#layanan-curve-fill4)" />

      <!-- Gradient Overlay di Bagian Bawah untuk Transisi Halus -->
      <rect y="420" width="1440" height="280" fill="url(#layanan-bottom-dark)" />
    </svg>
  </div>

  <div class="max-w-[1400px] mx-auto px-6 lg:px-12 relative z-10">

    <div class="grid grid-cols-1 {{ !empty($layanan_items) ? 'lg:grid-cols-2' : 'max-w-2xl' }} gap-16 items-start">

      <x-reveal-group :step="100" class="lg:sticky lg:top-28">
        @if(!empty($hp['layanan_badge']))
        <p class="text-[13px] font-semibold text-white/90 tracking-wide mb-4">{{ $fds_hp_scrub($hp['layanan_badge']) }}</p>
        @endif
        @if(!empty($hp['layanan_title']))
        <h2 class="text-[36px] sm:text-[48px] font-semibold tracking-[-0.03em] text-white leading-[1.1] mb-5">
          {{ $fds_hp_scrub($hp['layanan_title']) }}
        </h2>
        @endif
        @if(!empty($hp['layanan_desc']))
        <p class="text-[18px] text-white/80 leading-relaxed max-w-[380px] mb-8">
          {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_hp_scrub($hp['layanan_desc'])))) !!}
        </p>
        @endif
        @if(!empty($hp['layanan_cta_text']))
        <div>
          <a href="{!! esc_url($layanan_cta_href) !!}"
             class="group inline-flex items-center justify-center gap-2 min-h-[44px] bg-white hover:bg-[#f5f5f7] active:scale-[0.97] text-[#052b2e] hover:text-[#0a555c] text-[14px] font-semibold px-6 py-2.5 rounded-full transition-all duration-150 shadow-md leading-none">
            <span>{{ $fds_hp_scrub($hp['layanan_cta_text']) }}</span>
            <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M6 6h12v12"/>
              <path d="M6 18 18 6"/>
            </svg>
          </a>
        </div>
        @endif
      </x-reveal-group>

      @if(!empty($layanan_items))
      <x-reveal-group :step="100" class="divide-y divide-white/15">
        @foreach($layanan_items as $lItem)
        @php
          $item_href = (!empty($lItem['url']) && $lItem['url'] !== '#') ? $lItem['url'] : home_url('/layanan/');
        @endphp
        <article class="fds-service-card fds-service-card--dark py-7 cursor-pointer">
          <h3 class="text-[17px] font-semibold text-white mb-1.5 flex items-center justify-between gap-4">
            <a href="{!! esc_url($item_href) !!}" class="fds-stretched-link text-white">
              {{ $fds_clean($lItem['title']) }}
            </a>
            <span class="fds-card-cta-cue text-[12.5px] font-semibold text-[#a3eef5] inline-flex items-center gap-1.5 leading-none flex-shrink-0" aria-hidden="true">
              <span>{{ $hp_layanan_detail_text }}</span>
              <svg class="w-[18px] h-[18px] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 6h12v12"/>
                <path d="M6 18 18 6"/>
              </svg>
            </span>
          </h3>
          @if(!empty($lItem['desc']))
          <p class="text-[15px] text-white/85 leading-relaxed">
            {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_clean($lItem['desc'])))) !!}
          </p>
          @endif
        </article>
        @endforeach
      </x-reveal-group>
      @endif

    </div>
  </div>
</section>
@endif
