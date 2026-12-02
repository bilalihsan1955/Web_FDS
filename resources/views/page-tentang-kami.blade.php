{{--
  Template Name: Tentang Kami / About FDS
--}}

@extends('layouts.app')

@section('content')
@php
  // Ambil data lengkap halaman Tentang Kami dari Admin WP (Satu Pintu via Konten Tentang Kami)
  $about = function_exists('\App\fds_get_about_content') ? \App\fds_get_about_content() : [];
  $fds_about_scrub = static function ($v, bool $allowTkdn = true, bool $allowSni = true): string {
      $str = function_exists('fds_clean_string')
          ? fds_clean_string((string) $v)
          : html_entity_decode(wp_specialchars_decode((string) $v, ENT_QUOTES), ENT_QUOTES | ENT_HTML5, 'UTF-8');
      return function_exists('fds_scrub_legacy_text') ? fds_scrub_legacy_text($str, $allowTkdn, $allowSni) : $str;
  };
@endphp

{{-- ========================================================== --}}
{{-- HERO — Dark full-bleed with Vector Background              --}}
{{-- ========================================================== --}}
<section class="relative bg-gradient-to-br from-[#13abb9] via-[#0f808a] to-[#0a555c] pt-[52px] overflow-hidden">
  
  {{-- Vector Background: Redesigned Pure Aerodynamic Flow Strata (Bersih, Luwes & Mewah) --}}
  <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
    <svg class="w-full h-full" viewBox="0 0 1440 600" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
      <defs>
        {{-- Base Canvas Gradient --}}
        <linearGradient id="tk_hero_base" x1="720" y1="0" x2="720" y2="600" gradientUnits="userSpaceOnUse">
          <stop stop-color="#13abb9"/>
          <stop offset="0.65" stop-color="#0f808a"/>
          <stop offset="1" stop-color="#0a555c"/>
        </linearGradient>

        {{-- Wave Gradients --}}
        <linearGradient id="tk_flow_grad1" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#0a555c" stop-opacity="0.22"/>
          <stop offset="50%" stop-color="#0a555c" stop-opacity="0.10"/>
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0"/>
        </linearGradient>

        <linearGradient id="tk_flow_grad2" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#0f808a" stop-opacity="0.28"/>
          <stop offset="50%" stop-color="#0a555c" stop-opacity="0.14"/>
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0"/>
        </linearGradient>

        <linearGradient id="tk_flow_grad3" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#46deec" stop-opacity="0.34"/>
          <stop offset="50%" stop-color="#0a555c" stop-opacity="0.16"/>
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0"/>
        </linearGradient>

        <linearGradient id="tk_flow_grad4" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#13abb9" stop-opacity="0.40"/>
          <stop offset="50%" stop-color="#0f808a" stop-opacity="0.18"/>
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0"/>
        </linearGradient>

        <linearGradient id="tk_flow_grad5" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#18d6e7" stop-opacity="0.46"/>
          <stop offset="50%" stop-color="#46deec" stop-opacity="0.22"/>
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0"/>
        </linearGradient>

        {{-- Bottom Dark Fade to seamlessly blend into section below --}}
        <linearGradient id="tk_bottom_fade" x1="0" y1="320" x2="0" y2="600" gradientUnits="userSpaceOnUse">
          <stop offset="0%" stop-color="#0a555c" stop-opacity="0"/>
          <stop offset="50%" stop-color="#0a555c" stop-opacity="0.6"/>
          <stop offset="100%" stop-color="#0a555c" stop-opacity="1"/>
        </linearGradient>
      </defs>

      <g>
        <!-- Base Canvas -->
        <rect width="1440" height="600" fill="url(#tk_hero_base)"/>

        <!-- 1. Wave Layer 1 (U-Cradle: Kiri -50px, Tengah 360px, Kanan -50px) -->
        <path d="M-50,-50 C250,40 500,360 720,360 C940,360 1190,40 1490,-50 L1490,700 L-50,700 Z" fill="url(#tk_flow_grad1)"/>

        <!-- 2. Wave Layer 2 (Samping +135px, Tengah +50px) -->
        <path d="M-50,85 C250,160 500,410 720,410 C940,410 1190,160 1490,85 L1490,700 L-50,700 Z" fill="url(#tk_flow_grad2)"/>

        <!-- 3. Wave Layer 3 (Samping +135px, Tengah +50px) -->
        <path d="M-50,220 C250,280 500,460 720,460 C940,460 1190,280 1490,220 L1490,700 L-50,700 Z" fill="url(#tk_flow_grad3)"/>

        <!-- 4. Wave Layer 4 (Samping +135px, Tengah +55px) -->
        <path d="M-50,355 C250,400 500,515 720,515 C940,515 1190,400 1490,355 L1490,700 L-50,700 Z" fill="url(#tk_flow_grad4)"/>

        <!-- 5. Wave Layer 5 (Samping +135px, Tengah +55px, Inti Depan) -->
        <path d="M-50,490 C250,510 500,570 720,570 C940,570 1190,510 1490,490 L1490,700 L-50,700 Z" fill="url(#tk_flow_grad5)"/>

        <!-- Bottom Blend Gradient Overlay -->
        <rect y="320" width="1440" height="280" fill="url(#tk_bottom_fade)"/>
      </g>
    </svg>
  </div>

  <div class="max-w-[1400px] mx-auto px-6 lg:px-12 pt-24 pb-0 relative z-10">

    <div class="max-w-[1140px] mx-auto text-center flex flex-col items-center">
      <p class="text-[13.5px] sm:text-[14px] font-semibold text-white/85 tracking-wide leading-[1.6] mb-6 fds-hero-entrance fds-hero-delay-1">
        {{ $fds_about_scrub($about['hero_sub'] ?? 'PT Karya Solusi Angkasa (Full Drone Solutions) · Manufaktur UAV Nasional · Yogyakarta', true, false) }}
      </p>
      <h1 class="text-[44px] sm:text-[60px] lg:text-[76px] font-semibold tracking-[-0.025em] text-white leading-[1.06] max-w-[1020px] fds-hero-entrance fds-hero-delay-2">
        {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_about_scrub($about['hero_title'] ?? "Advanced UAV Engineering,\nManufacturing & AI Technology.", false, false)))) !!}
      </h1>
      <p class="mt-7 text-[18px] sm:text-[20px] lg:text-[21px] text-white/90 max-w-[720px] mx-auto leading-[1.65] fds-hero-entrance fds-hero-delay-3">
        {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_about_scrub($about['hero_desc'] ?? 'Resmi berbadan hukum PT Karya Solusi Angkasa pada 2019 di Sleman, Yogyakarta. Kami merancang desain aerodinamis, sistem avionik in-house, rangka karbon komposit lokal, serta analitik AI untuk kemandirian teknologi udara Indonesia.', true, false)))) !!}
      </p>
    </div>

    {{-- Hero image --}}
    @php
      $tk_hero_default = get_template_directory_uri() . '/public/images/site/workshop-deltav.webp';
      $tk_hero_raw = trim((string) ($about['hero_img'] ?? ''));
      $tk_hero_img = ($tk_hero_raw !== '' && stripos($tk_hero_raw, 'unsplash.com') === false)
        ? $tk_hero_raw
        : fds_img('tk_hero', $tk_hero_default);
      if (stripos((string) $tk_hero_img, 'unsplash.com') !== false || $tk_hero_img === '') {
        $tk_hero_img = $tk_hero_default;
      }
    @endphp
    <div class="mt-16 rounded-t-[2rem] overflow-hidden relative z-10 fds-hero-entrance fds-hero-delay-4" style="box-shadow: 0 -8px 48px rgba(0,0,0,0.3);">
      <img
        src="{!! esc_url($tk_hero_img) !!}"
        alt="Tim & Workshop PT Karya Solusi Angkasa (FDS)"
        width="1400"
        height="720"
        loading="eager"
        fetchpriority="high"
        decoding="sync"
        data-no-lazy="1"
        class="w-full h-[320px] sm:h-[480px] lg:h-[560px] object-cover"
      >
    </div>
  </div>
</section>


{{-- ========================================================== --}}
{{-- STATS — Dark continuation                                 --}}
{{-- ========================================================== --}}
{{-- STATS BAR — Dark bar below hero                           --}}
{{-- ========================================================== --}}
@php
  $about_stats_list = [];
  for ($ai = 1; $ai <= 4; $ai++) {
      $aNum = trim((string)($about["stat{$ai}_num"] ?? ''));
      $aLbl = trim((string)($about["stat{$ai}_lbl"] ?? ''));
      if ($aNum === '2012') {
          $aNum = '2019';
          if (stripos($aLbl, 'berdiri') !== false || stripos($aLbl, 'sejak') !== false || $aLbl === '') {
              $aLbl = 'Berdiri Badan Hukum PT';
          }
      }
      if ($aNum !== '' || $aLbl !== '') {
          $about_stats_list[] = [
              'num' => $fds_about_scrub($aNum),
              'lbl' => $fds_about_scrub($aLbl),
          ];
      }
  }
  $total_about_stats = count($about_stats_list);
@endphp

@if($total_about_stats > 0)
<section class="relative bg-gradient-to-br from-[#0f808a] via-[#0a555c] to-[#052b2e] py-16 overflow-hidden">
  {{-- Vector Background: Pure Aerodynamic Flow Waves (Fill-Only Gradients) --}}
  <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
    <svg class="w-full h-full" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="tk_stats_g1" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#46deec" stop-opacity="0.20" />
          <stop offset="55%" stop-color="#13abb9" stop-opacity="0.08" />
          <stop offset="100%" stop-color="#052b2e" stop-opacity="0.0" />
        </linearGradient>
        <linearGradient id="tk_stats_g2" x1="100%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#75e6f0" stop-opacity="0.16" />
          <stop offset="60%" stop-color="#0f808a" stop-opacity="0.08" />
          <stop offset="100%" stop-color="#052b2e" stop-opacity="0.0" />
        </linearGradient>
      </defs>
      <path d="M0,120 C360,40 720,180 1080,90 C1260,45 1380,70 1440,100 L1440,240 L0,240 Z" fill="url(#tk_stats_g1)" />
      <path d="M0,165 C420,195 820,85 1180,145 C1320,170 1390,160 1440,140 L1440,240 L0,240 Z" fill="url(#tk_stats_g2)" />
    </svg>
  </div>

  <div class="relative z-10 max-w-[1400px] mx-auto px-6 lg:px-12">
    <x-reveal-group :step="100" class="grid grid-cols-2 {{ $total_about_stats === 1 ? 'md:grid-cols-1 max-w-sm mx-auto' : ($total_about_stats === 2 ? 'md:grid-cols-2 max-w-2xl mx-auto' : ($total_about_stats === 3 ? 'md:grid-cols-3 max-w-4xl mx-auto' : 'md:grid-cols-4')) }} gap-10 text-center">
      @foreach($about_stats_list as $ast)
      <div>
        @if(!empty($ast['num']))
        <p class="font-display tabular-nums text-[44px] font-semibold tracking-[-0.04em] text-white">{{ $ast['num'] }}</p>
        @endif
        @if(!empty($ast['lbl']))
        <p class="text-[14px] font-medium text-white/85 mt-1.5 leading-snug">{{ $ast['lbl'] }}</p>
        @endif
      </div>
      @endforeach
    </x-reveal-group>
  </div>
</section>
@endif


{{-- ========================================================== --}}
{{-- STORY — White section, editorial two-column               --}}
{{-- ========================================================== --}}
<section class="bg-white py-24 sm:py-32">
  <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-start">

      {{-- Left: headline sticky --}}
      <x-reveal type="fade-right" class="lg:sticky lg:top-28">
        <p class="text-[13px] font-semibold text-[#0f808a] tracking-wide mb-5">
          {{ $fds_about_scrub($about['story_badge'] ?? 'Cerita Kami') }}
        </p>
        <h2 class="text-[36px] sm:text-[46px] font-semibold tracking-[-0.03em] text-[#1d1d1f] leading-[1.1]">
          {{ $fds_about_scrub($about['story_title'] ?? 'Rekayasa UAV mandiri untuk masa depan industri Indonesia.') }}
        </h2>
        @if (!empty($about['story_img']))
        <div class="mt-8 rounded-2xl overflow-hidden shadow-sm">
          <img src="{!! esc_url(fds_optimized_img_url($about['story_img'], 'large')) !!}"
               alt="Perjalanan dan Sejarah PT Karya Solusi Angkasa (FDS)"
               loading="lazy"
               decoding="async"
               width="800"
               height="500"
               class="w-full h-auto block object-cover">
        </div>
        @endif
      </x-reveal>

      {{-- Right: story text (Dikelola terpusat satu pintu via menu Konten Tentang Kami / About FDS) --}}
      <x-reveal-group :step="70" class="space-y-7 text-[17.5px] sm:text-[18px] text-[#424245] leading-[1.75] max-w-[66ch]">
        @if (!empty($about['story_p1']))
          <p>{!! wp_kses_post($fds_about_scrub($about['story_p1'])) !!}</p>
        @endif
        @if (!empty($about['story_p2']))
          <p>{!! wp_kses_post($fds_about_scrub($about['story_p2'])) !!}</p>
        @endif
        @if (!empty($about['story_p3']))
          <p>{!! wp_kses_post($fds_about_scrub($about['story_p3'])) !!}</p>
        @endif
        @if (!empty($about['story_p4']))
          <p>{!! wp_kses_post($fds_about_scrub($about['story_p4'])) !!}</p>
        @endif
        
        <div class="pt-4 border-t border-black/[0.06]">
          <a href="{!! esc_url($about['story_cta_url'] ?? '#mitra') !!}" class="inline-flex items-center gap-1.5 text-[16px] font-semibold text-[#0f808a] hover:underline group leading-none">
            <span>{{ $fds_about_scrub($about['story_cta_text'] ?? 'Lihat kemitraan strategis & portofolio klien') }}</span>
            <svg class="w-6 h-6 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 6h12v12"/>
              <path d="M6 18 18 6"/>
            </svg>
          </a>
        </div>
      </x-reveal-group>

    </div>
  </div>
</section>


{{-- ========================================================== --}}
{{-- EKOSISTEM TEKNOLOGI — Spektrum UAV & AI                    --}}
{{-- ========================================================== --}}
<section class="relative bg-gradient-to-br from-[#13abb9] via-[#0f808a] to-[#0a555c] py-24 sm:py-32 overflow-hidden">
  
  {{-- Vector Background: Diagonal Sweeping Fluid Horizon with Linear Bottom Gradient (Tanpa Lingkaran) --}}
  <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
    <div class="absolute inset-0 bg-gradient-to-t from-[#0f808a]/20 via-[#0a555c]/05 to-transparent pointer-events-none"></div>

    <svg class="absolute inset-0 w-full h-full object-cover opacity-80" viewBox="0 0 1440 600" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        {{-- Ambient Linear Gradient dari Bawah ke Atas (Bukan Lingkaran) --}}
        <linearGradient id="spektrum-ambient-bottom" x1="0%" y1="100%" x2="0%" y2="0%">
          <stop offset="0%" stop-color="#0f808a" stop-opacity="0.18" />
          <stop offset="50%" stop-color="#0a555c" stop-opacity="0.06" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0" />
        </linearGradient>

        {{-- Diagonal Wave Layers (Desain Asli Spektrum) --}}
        <linearGradient id="spektrum-wave-diag1" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#0f808a" stop-opacity="0.30" />
          <stop offset="50%" stop-color="#0a555c" stop-opacity="0.12" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0" />
        </linearGradient>

        <linearGradient id="spektrum-wave-diag2" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#13abb9" stop-opacity="0.42" />
          <stop offset="60%" stop-color="#0f808a" stop-opacity="0.16" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0" />
        </linearGradient>

        <linearGradient id="spektrum-wave-diag3" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#18d6e7" stop-opacity="0.52" />
          <stop offset="45%" stop-color="#18d6e7" stop-opacity="0.22" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0" />
        </linearGradient>
      </defs>

      <!-- Ambient Light: Gradasi Linear Biasa dari Bawah ke Atas (Tanpa Lingkaran) -->
      <rect width="1440" height="600" fill="url(#spektrum-ambient-bottom)" />

      <!-- Diagonal Sweeping Fluid Fills (Desain Asli Spektrum dari Top-Left ke Bottom-Right) -->
      <path d="M0,0 C420,40 760,220 1020,420 C1200,540 1340,580 1440,600 L0,600 Z" fill="url(#spektrum-wave-diag1)" />
      <path d="M0,80 C360,120 680,300 940,470 C1140,570 1300,590 1440,600 L0,600 Z" fill="url(#spektrum-wave-diag2)" />
      <path d="M0,220 C300,240 580,380 820,510 C1040,600 1260,600 1440,600 L0,600 Z" fill="url(#spektrum-wave-diag3)" />
    </svg>
  </div>

  <div class="max-w-[1400px] mx-auto px-6 lg:px-12 relative z-10">

    <x-reveal class="mb-16">
      <p class="text-[13px] font-semibold text-white/80 tracking-wide mb-4">
        {{ $fds_about_scrub($about['spektrum_badge'] ?? 'Spektrum Teknologi UAV') }}
      </p>
      <h2 class="text-[36px] sm:text-[48px] font-semibold tracking-[-0.03em] text-white leading-[1.1] max-w-[620px]">
        {{ $fds_about_scrub($about['spektrum_title'] ?? 'Tiga arsitektur wahana udara untuk segala medan.') }}
      </h2>
    </x-reveal>

    <div class="relative">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 relative z-10">
        {{-- Rotary Wing --}}
        <div data-aos="fade-up" data-aos-delay="0" class="group relative bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-xl backdrop-saturate-150 border border-white/15 hover:border-white/30 rounded-[2rem] p-8 sm:p-10 transition-all duration-300 shadow-[0_16px_36px_-10px_rgba(0,0,0,0.5),inset_0_1px_1px_0_rgba(255,255,255,0.35)] hover:shadow-[0_24px_48px_-12px_rgba(0,0,0,0.6),inset_0_1px_1.5px_0_rgba(255,255,255,0.5)] hover:-translate-y-1 overflow-hidden">
          {{-- Top Specular Edge Sheen (Liquid Glass Rim Light) --}}
          <div class="absolute top-0 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-white/60 to-transparent pointer-events-none opacity-70 group-hover:opacity-100 transition-opacity"></div>
          <h3 class="text-[20px] font-semibold text-white mb-3">{{ $fds_about_scrub($about['spektrum1_title'] ?? 'Rotary Wing (Multirotor)') }}</h3>
          <p class="text-[15px] text-white/75 leading-relaxed">
            {{ $fds_about_scrub($about['spektrum1_desc'] ?? 'Kemampuan Vertical Takeoff and Landing (VTOL), kontrol posisi presisi tinggi, dan hovering super stabil.') }}
          </p>
        </div>

        {{-- Fixed Wing --}}
        <div data-aos="fade-up" data-aos-delay="200" class="group relative bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-xl backdrop-saturate-150 border border-white/15 hover:border-white/30 rounded-[2rem] p-8 sm:p-10 transition-all duration-300 shadow-[0_16px_36px_-10px_rgba(0,0,0,0.5),inset_0_1px_1px_0_rgba(255,255,255,0.35)] hover:shadow-[0_24px_48px_-12px_rgba(0,0,0,0.6),inset_0_1px_1.5px_0_rgba(255,255,255,0.5)] hover:-translate-y-1 overflow-hidden">
          {{-- Top Specular Edge Sheen (Liquid Glass Rim Light) --}}
          <div class="absolute top-0 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-white/60 to-transparent pointer-events-none opacity-70 group-hover:opacity-100 transition-opacity"></div>
          <h3 class="text-[20px] font-semibold text-white mb-3">{{ $fds_about_scrub($about['spektrum2_title'] ?? 'Fixed Wing (Sayap Tetap)') }}</h3>
          <p class="text-[15px] text-white/75 leading-relaxed">
            {{ $fds_about_scrub($about['spektrum2_desc'] ?? 'Dirancang untuk misi jarak jauh, daya tahan terbang tinggi (endurance), dan cakupan area pemetaan luas.') }}
          </p>
        </div>

        {{-- Hybrid VTOL --}}
        <div data-aos="fade-up" data-aos-delay="400" class="group relative bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-xl backdrop-saturate-150 border border-white/15 hover:border-white/30 rounded-[2rem] p-8 sm:p-10 transition-all duration-300 shadow-[0_16px_36px_-10px_rgba(0,0,0,0.5),inset_0_1px_1px_0_rgba(255,255,255,0.35)] hover:shadow-[0_24px_48px_-12px_rgba(0,0,0,0.6),inset_0_1px_1.5px_0_rgba(255,255,255,0.5)] hover:-translate-y-1 overflow-hidden">
          {{-- Top Specular Edge Sheen (Liquid Glass Rim Light) --}}
          <div class="absolute top-0 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-white/60 to-transparent pointer-events-none opacity-70 group-hover:opacity-100 transition-opacity"></div>
          <h3 class="text-[20px] font-semibold text-white mb-3">{{ $fds_about_scrub($about['spektrum3_title'] ?? 'Hybrid VTOL (DELTAV)') }}</h3>
          <p class="text-[15px] text-white/75 leading-relaxed">
            {{ $fds_about_scrub($about['spektrum3_desc'] ?? 'Menggabungkan fleksibilitas peluncuran vertikal tanpa landasan dengan kecepatan jelajah 15–22 m/s dan jangkauan 60 km.') }}
          </p>
        </div>
      </div>
    </div>

  </div>
</section>

{{-- ========================================================== --}}
{{-- OUR ACTIVITY & KEMITRAAN — White, editorial list           --}}
{{-- ========================================================== --}}
<section id="aktivitas" class="bg-white py-24 sm:py-32">
  <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-start">

      <x-reveal type="fade-right" class="lg:col-span-4 lg:sticky lg:top-28">
        <p class="text-[13px] font-semibold text-[#0f808a] tracking-wide mb-4">
          {{ $fds_about_scrub($about['mitra_badge'] ?? 'Aktivitas Kami') }}
        </p>
        <h2 class="text-[36px] sm:text-[46px] font-semibold tracking-[-0.03em] text-[#1d1d1f] leading-[1.1] mb-6">
          {{ $fds_about_scrub($about['mitra_title'] ?? 'Aktivitas Kami') }}
        </h2>
        <p class="text-[17px] text-[#515154] leading-relaxed">
          {{ $fds_about_scrub($about['mitra_desc'] ?? 'Riset mandiri, inovasi manufaktur lokal, serta kolaborasi strategis bersama institusi nasional dan mitra internasional.') }}
        </p>
      </x-reveal>

      <x-reveal-group :step="70" class="lg:col-span-8 divide-y divide-black/[0.06]">
        @php
          $about_activities = function_exists('App\fds_get_about_activities') ? \App\fds_get_about_activities() : [];
        @endphp
        @foreach($about_activities as $act)
          @if(!empty($act['name']))
          <div class="py-8 grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-6 items-start">
            <div class="sm:col-span-5">
              @if(!empty($act['cat']))
              <p class="text-[13px] font-semibold text-[#5c5e63] tracking-normal mb-1.5">{{ $fds_about_scrub($act['cat']) }}</p>
              @endif
              <h3 class="text-[18px] font-semibold text-[#1d1d1f] leading-snug">{{ $fds_about_scrub($act['name']) }}</h3>
            </div>
            <div class="sm:col-span-7">
              <p class="text-[15px] text-[#515154] leading-relaxed">{!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_about_scrub((string) ($act['desc'] ?? ''))))) !!}</p>
            </div>
          </div>
          @endif
        @endforeach
      </x-reveal-group>

    </div>
  </div>
</section>


{{-- ========================================================== --}}
{{-- DOKUMENTASI & FASILITAS — Asymmetric Bento Gallery         --}}
{{-- ========================================================== --}}
@php
  $gallery_items = function_exists('App\fds_get_about_gallery') ? \App\fds_get_about_gallery() : [];
  $raw_gallery_title = $fds_about_scrub($about['gallery_title'] ?? '');
  $gallery_heading = (!empty($raw_gallery_title) && $raw_gallery_title !== 'Rekam jejak operasional, rekayasa manufaktur, dan uji terbang FDS.' && $raw_gallery_title !== 'Dokumentasi & Fasilitas')
    ? $raw_gallery_title
    : 'Galeri Dokumentasi';
    
  $raw_gallery_desc = $fds_about_scrub($about['gallery_desc'] ?? '');
  $gallery_desc = (!empty($raw_gallery_desc) && $raw_gallery_desc !== 'Dokumentasi visual fasilitas perakitan Sleman, pengujian performa wahana udara, serta implementasi teknologi drone di lapangan.' && $raw_gallery_desc !== 'Rekam jejak fasilitas perakitan, uji terbang, dan implementasi teknologi drone FDS.')
    ? $raw_gallery_desc
    : 'Dokumentasi rekam jejak kegiatan operasional, uji terbang, dan implementasi teknologi drone FDS.';
@endphp
@if(!empty($gallery_items))
<section id="galeri-dokumentasi" class="bg-[#f8fafc] py-20 sm:py-28 relative">
  <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
    
    {{-- Header Sederhana & Bersih (Tanpa Kategori) --}}
    <x-reveal class="mb-10 sm:mb-14 max-w-[680px]">
      <h2 class="text-[36px] sm:text-[48px] font-semibold tracking-[-0.03em] text-[#1d1d1f] leading-[1.1]">
        {{ $gallery_heading }}
      </h2>
      @if(!empty($gallery_desc))
      <p class="text-[16px] sm:text-[17px] text-[#515154] leading-relaxed mt-3">
        {{ $gallery_desc }}
      </p>
      @endif
    </x-reveal>

    {{-- Pinterest-Style Masonry Grid (Urutan Murni dari Kiri ke Kanan) --}}
    @php
      $columns_data = [[], [], []];
      foreach ($gallery_items as $g_i => $g_val) {
        $g_val['_orig_idx'] = $g_i;
        $columns_data[$g_i % 3][] = $g_val;
      }
    @endphp

    <div id="fds-gallery-masonry" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-start" data-total="{{ count($gallery_items) }}">
      @for($c = 0; $c < 3; $c++)
        <div class="fds-masonry-col flex flex-col gap-6" data-col="{{ $c }}">
          @foreach($columns_data[$c] as $g_val)
            @php
              $g_i = $g_val['_orig_idx'];
              $g_raw_title = $fds_about_scrub($g_val['title'] ?? 'Dokumentasi FDS');
              $g_img = $g_val['img'] ?? '';
              $g_dims = function_exists('fds_img_dimensions') ? fds_img_dimensions((string) $g_img) : [];
            @endphp
            <div 
              class="fds-gallery-card w-full rounded-2xl overflow-hidden group relative cursor-pointer bg-slate-200 shadow-[0_2px_12px_rgba(0,0,0,0.06)] hover:shadow-[0_16px_36px_rgba(0,0,0,0.14)] transition-all duration-300 hover:-translate-y-1 block"
              data-idx="{{ $g_i }}"
              data-title="{{ $g_raw_title }}"
              data-img="{!! esc_url($g_img) !!}"
            >
              <div class="relative overflow-hidden w-full">
                {{-- Foto Dokumentasi (Tinggi Alami / Rasio Beragam Khas Pinterest) --}}
                <img 
                  src="{!! esc_url($g_img) !!}" 
                  alt="{{ $g_raw_title }}"
                  @if(!empty($g_dims)) width="{{ $g_dims[0] }}" height="{{ $g_dims[1] }}" @endif
                  class="w-full h-auto object-cover transition-transform duration-700 ease-out group-hover:scale-105 block"
                  loading="lazy"
                  decoding="async"
                >

                {{-- Ambient Scrim Gradient di Dasar Foto --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent pointer-events-none"></div>

                {{-- Top Right Expand Icon Button --}}
                <div class="absolute top-3.5 right-3.5 w-9 h-9 rounded-full bg-black/45 backdrop-blur-md border border-white/25 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 shadow-lg pointer-events-none">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                  </svg>
                </div>

                {{-- Judul Foto (Hanya Judul Saja) --}}
                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-6 z-10 pointer-events-none">
                  <h3 class="text-white font-semibold text-[15px] sm:text-[17px] leading-snug tracking-tight drop-shadow-sm group-hover:text-[#46deec] transition-colors duration-200">
                    {{ $g_raw_title }}
                  </h3>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endfor
    </div>

  </div>

  {{-- Apple-Grade Fullscreen Lightbox Modal (Pure Vanilla JS) --}}
  <div 
    id="fds-lightbox-modal"
    class="fixed inset-0 z-[99999] flex items-center justify-center p-4 sm:p-6 md:p-10 bg-black/92 backdrop-blur-xl opacity-0 pointer-events-none transition-opacity duration-300"
    style="display: none;"
  >
    {{-- Tombol Tutup --}}
    <button 
      id="fds-lightbox-close-btn"
      type="button"
      class="absolute top-5 right-5 sm:top-8 sm:right-8 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 active:scale-95 text-white flex items-center justify-center transition-all duration-150 z-50 cursor-pointer"
      title="Tutup (Esc)"
    >
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>

    {{-- Tombol Navigasi Kiri / Prev --}}
    <button 
      id="fds-lightbox-prev-btn"
      type="button"
      class="absolute left-3 sm:left-6 md:left-8 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/25 active:scale-95 text-white flex items-center justify-center transition-all duration-150 z-50 cursor-pointer"
      title="Sebelumnya (Panah Kiri)"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </button>

    {{-- Tombol Navigasi Kanan / Next --}}
    <button 
      id="fds-lightbox-next-btn"
      type="button"
      class="absolute right-3 sm:right-6 md:right-8 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/25 active:scale-95 text-white flex items-center justify-center transition-all duration-150 z-50 cursor-pointer"
      title="Selanjutnya (Panah Kanan)"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </button>

    {{-- Konten Modal di Tengah --}}
    <div id="fds-lightbox-inner" class="relative max-w-5xl w-full max-h-[92vh] flex flex-col items-center select-none">
      <div class="relative w-full flex items-center justify-center overflow-hidden rounded-2xl bg-black/40">
        <img 
          id="fds-lightbox-img"
          src=""
          alt=""
          decoding="async"
          class="max-h-[75vh] w-auto max-w-full object-contain rounded-2xl shadow-2xl transition-all duration-300"
        >
      </div>
      
      {{-- Modal Caption: Hanya Judul Saja & Counter --}}
      <div class="mt-4 text-center max-w-2xl px-4 flex flex-col items-center gap-1.5">
        <h3 id="fds-lightbox-title" class="text-white text-[18px] sm:text-[22px] font-semibold tracking-tight"></h3>
        <p id="fds-lightbox-counter" class="text-white/60 text-[13px] font-medium"></p>
      </div>
    </div>
  </div>

  {{-- Script Interaksi Galeri & Modal Lightbox (Pure Vanilla JS) --}}
  <script>
  (function() {
    function initFdsGallery() {
      var container = document.getElementById('fds-gallery-masonry');
      if (!container) return;

      var modal = document.getElementById('fds-lightbox-modal');
      var modalImg = document.getElementById('fds-lightbox-img');
      var modalTitle = document.getElementById('fds-lightbox-title');
      var modalCounter = document.getElementById('fds-lightbox-counter');
      var closeBtn = document.getElementById('fds-lightbox-close-btn');
      var prevBtn = document.getElementById('fds-lightbox-prev-btn');
      var nextBtn = document.getElementById('fds-lightbox-next-btn');

      // Ambil seluruh kartu dan urutkan berdasarkan index asli (0, 1, 2, 3...)
      var initialCards = Array.prototype.slice.call(container.querySelectorAll('.fds-gallery-card'));
      initialCards.sort(function(a, b) {
        return parseInt(a.getAttribute('data-idx') || 0, 10) - parseInt(b.getAttribute('data-idx') || 0, 10);
      });

      var totalCards = initialCards.length;
      var currentIndex = 0;
      var currentCols = -1;

      // Distribusi Kolom Dinamis: Menjamin urutan mengalir murni DARI KIRI KE KANAN
      function updateColumnsLayout() {
        var width = window.innerWidth;
        var neededCols = 1;
        if (width >= 1024) {
          neededCols = 3;
        } else if (width >= 640) {
          neededCols = 2;
        }

        if (neededCols === currentCols) return;
        currentCols = neededCols;

        // Susun ulang wadah kolom secara atomik tanpa HTML parser
        var colElements = [];
        for (var c = 0; c < neededCols; c++) {
          var col = document.createElement('div');
          col.className = 'fds-masonry-col flex flex-col gap-6';
          colElements.push(col);
        }

        // Distribusi kartu secara round-robin:
        // Baris 1: Kartu 0 (Kiri) -> Kartu 1 (Tengah) -> Kartu 2 (Kanan)
        // Baris 2: Kartu 3 (Kiri) -> Kartu 4 (Tengah) -> Kartu 5 (Kanan)
        initialCards.forEach(function(card, idx) {
          colElements[idx % neededCols].appendChild(card);
        });

        container.replaceChildren.apply(container, colElements);
      }

      // Jalankan penyesuaian awal
      updateColumnsLayout();

      // Debounce window resize
      var resizeTimer = null;
      window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(updateColumnsLayout, 150);
      });

      function decodeHtmlEntities(str) {
        if (!str) return '';
        var txt = document.createElement('textarea');
        var prev = '';
        var count = 0;
        while (prev !== str && str.indexOf('&') !== -1 && count < 5) {
          prev = str;
          txt.innerHTML = str;
          str = txt.value;
          count++;
        }
        return str;
      }

      // Fungsi Modal Lightbox
      function openModal(index) {
        if (!totalCards) return;
        currentIndex = (index + totalCards) % totalCards;
        var targetCard = initialCards[currentIndex];
        var imgUrl = targetCard.getAttribute('data-img') || '';
        var titleText = decodeHtmlEntities(targetCard.getAttribute('data-title') || '');

        modalImg.src = imgUrl;
        modalImg.alt = titleText;
        modalTitle.textContent = titleText;
        modalCounter.textContent = 'Foto ' + (currentIndex + 1) + ' dari ' + totalCards;

        modal.style.display = 'flex';
        void modal.offsetWidth;
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100', 'pointer-events-auto');
        document.body.style.overflow = 'hidden';
      }

      function closeModal() {
        modal.classList.remove('opacity-100', 'pointer-events-auto');
        modal.classList.add('opacity-0', 'pointer-events-none');
        setTimeout(function() {
          if (modal.classList.contains('opacity-0')) {
            modal.style.display = 'none';
          }
        }, 300);
        document.body.style.overflow = '';
      }

      function nextPhoto() {
        openModal(currentIndex + 1);
      }

      function prevPhoto() {
        openModal(currentIndex - 1);
      }

      // Pasang event klik pada semua kartu
      initialCards.forEach(function(card) {
        card.addEventListener('click', function(e) {
          e.preventDefault();
          var idx = parseInt(this.getAttribute('data-idx') || 0, 10);
          openModal(idx);
        });
      });

      // Kontrol Modal
      if (closeBtn) closeBtn.addEventListener('click', closeModal);
      if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
          e.stopPropagation();
          prevPhoto();
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
          e.stopPropagation();
          nextPhoto();
        });
      }

      modal.addEventListener('click', function(e) {
        if (e.target === modal) {
          closeModal();
        }
      });

      document.addEventListener('keydown', function(e) {
        if (modal.style.display !== 'none' && !modal.classList.contains('opacity-0')) {
          if (e.key === 'Escape') closeModal();
          if (e.key === 'ArrowRight') nextPhoto();
          if (e.key === 'ArrowLeft') prevPhoto();
        }
      });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initFdsGallery);
    } else {
      initFdsGallery();
    }
  })();
  </script>
</section>
@endif


{{-- ========================================================== --}}
{{-- CERTIFICATIONS — Light gray bento                         --}}
{{-- ========================================================== --}}
<section class="bg-[#f5f5f7] py-24 sm:py-32">
  <div class="max-w-[1400px] mx-auto px-6 lg:px-12">

    <x-reveal class="mb-14">
      <p class="text-[13px] font-semibold text-[#0f808a] tracking-wide mb-4">
        {{ $fds_about_scrub($about['certs_badge'] ?? 'Sertifikasi & Standar Mutu') }}
      </p>
      <h2 class="text-[36px] sm:text-[48px] font-semibold tracking-[-0.03em] text-[#1d1d1f] leading-[1.1] max-w-[600px]">
        {{ $fds_about_scrub($about['certs_title'] ?? 'Standar mutu global, sertifikasi resmi nasional.') }}
      </h2>
    </x-reveal>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">

      {{-- Card 1: TKDN 60,74% (Ambient Dual-Orb Gradient - Ref: Frame 3716.svg) --}}
      <div data-aos="fade-up" data-aos-delay="0" class="relative overflow-hidden bg-gradient-to-br from-[#13abb9] via-[#0f808a] to-[#0a555c] rounded-[2rem] p-7 sm:p-8 flex flex-col justify-between min-h-[245px] sm:min-h-[255px] border border-white/[0.08] transition-all duration-300 hover:-translate-y-1 group shadow-[0_4px_30px_rgba(0,0,0,0.18)]">
        
        {{-- Vector Background: Ambient Dual-Orb Gradient Glow (Ref: Frame 3716.svg) --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
          <svg class="absolute inset-0 w-full h-full transition-transform duration-700 group-hover:scale-105" viewBox="0 0 335 160" preserveAspectRatio="xMaxYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="orb1-tkdn" x1="323.781" y1="-61" x2="286" y2="80" gradientUnits="userSpaceOnUse">
                <stop offset="0.15" stop-color="#0f808a" stop-opacity="0.1"/>
                <stop offset="1" stop-color="#46deec" stop-opacity="1"/>
              </linearGradient>
              <linearGradient id="orb2-tkdn" x1="239.637" y1="64.8558" x2="201.856" y2="205.856" gradientUnits="userSpaceOnUse">
                <stop offset="0.15" stop-color="#0f808a" stop-opacity="0.1"/>
                <stop offset="1" stop-color="#46deec" stop-opacity="1"/>
              </linearGradient>
            </defs>
            <g opacity="0.65">
              <circle cx="286" cy="5" r="75" fill="url(#orb1-tkdn)"/>
              <circle cx="201.856" cy="130.856" r="75" transform="rotate(-165 201.856 130.856)" fill="url(#orb2-tkdn)"/>
            </g>
          </svg>
        </div>

        <div class="relative z-10">
          <p class="text-[13px] font-semibold text-white/70 tracking-wide mb-4 sm:mb-5">{{ $fds_about_scrub($about['cert1_badge'] ?? 'Kemenperin RI', true, false) }}</p>
        </div>
        <div class="relative z-10">
          <p class="font-display tabular-nums text-[56px] sm:text-[64px] lg:text-[72px] font-bold text-white tracking-[-0.04em] leading-[0.92] mb-2">{{ $fds_about_scrub($about['cert1_val'] ?? '60,74%', true, false) }}</p>
          <p class="text-[13.5px] sm:text-[14px] text-white/80 mt-2.5 leading-relaxed">{{ $fds_about_scrub($about['cert1_desc'] ?? 'Nilai TKDN + Bobot Manfaat Perusahaan (BMP) Kemenperin RI untuk lini drone pertanian seri FERTO.', true, false) }}</p>
        </div>
      </div>

      {{-- Card 2: ISO & SNI (Ambient Dual-Orb Gradient - Ref: Frame 3716.svg) --}}
      <div data-aos="fade-up" data-aos-delay="200" class="relative overflow-hidden bg-white rounded-[2rem] p-7 sm:p-8 flex flex-col justify-between min-h-[245px] sm:min-h-[255px] border border-black/[0.06] transition-all duration-300 hover:-translate-y-1 group shadow-[0_2px_24px_rgba(0,0,0,0.06)]">
        
        {{-- Vector Background: Ambient Dual-Orb Gradient Glow (Ref: Frame 3716.svg) --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
          <svg class="absolute inset-0 w-full h-full transition-transform duration-700 group-hover:scale-105" viewBox="0 0 335 160" preserveAspectRatio="xMaxYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="orb1-iso" x1="323.781" y1="-61" x2="286" y2="80" gradientUnits="userSpaceOnUse">
                <stop offset="0.28" stop-color="#0f808a" stop-opacity="0"/>
                <stop offset="1" stop-color="#0f808a" stop-opacity="1"/>
              </linearGradient>
              <linearGradient id="orb2-iso" x1="239.637" y1="64.8558" x2="201.856" y2="205.856" gradientUnits="userSpaceOnUse">
                <stop offset="0.28" stop-color="#0f808a" stop-opacity="0"/>
                <stop offset="1" stop-color="#0f808a" stop-opacity="1"/>
              </linearGradient>
            </defs>
            <g opacity="0.14">
              <circle cx="286" cy="5" r="75" fill="url(#orb1-iso)"/>
              <circle cx="201.856" cy="130.856" r="75" transform="rotate(-165 201.856 130.856)" fill="url(#orb2-iso)"/>
            </g>
          </svg>
        </div>

        <div class="relative z-10">
          <p class="text-[13px] font-semibold text-[#515154] tracking-wide mb-4 sm:mb-5">{{ $fds_about_scrub($about['cert2_badge'] ?? 'Standar Produk & Manajemen', false, true) }}</p>
        </div>
        <div class="relative z-10">
          <p class="font-display tabular-nums text-[48px] sm:text-[54px] lg:text-[60px] font-bold text-[#1d1d1f] tracking-[-0.04em] leading-[0.92] mb-2">{{ $fds_about_scrub($about['cert2_val'] ?? 'ISO & SNI', false, true) }}</p>
          <p class="text-[13.5px] sm:text-[14px] text-[#515154] mt-2.5 leading-relaxed">{{ $fds_about_scrub($about['cert2_desc'] ?? 'Sistem manajemen mutu perusahaan ISO 9001:2015 (PT Karya Solusi Angkasa) dan standar produk SNI 9199:2023 pada FERTO 15 & FERTO 22.', false, true) }}</p>
        </div>
      </div>

      {{-- Card 3: Layanan Purna Jual Nasional (Ambient Dual-Orb Gradient - Ref: Frame 3716.svg) --}}
      <div data-aos="fade-up" data-aos-delay="400" class="relative overflow-hidden bg-gradient-to-br from-[#13abb9] via-[#0f808a] to-[#0a555c] rounded-[2rem] p-7 sm:p-8 flex flex-col justify-between min-h-[245px] sm:min-h-[255px] border border-white/[0.08] transition-all duration-300 hover:-translate-y-1 group shadow-[0_4px_30px_rgba(0,0,0,0.18)]">
        
        {{-- Vector Background: Ambient Dual-Orb Gradient Glow (Ref: Frame 3716.svg) --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
          <svg class="absolute inset-0 w-full h-full transition-transform duration-700 group-hover:scale-105" viewBox="0 0 335 160" preserveAspectRatio="xMaxYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="orb1-srv" x1="323.781" y1="-61" x2="286" y2="80" gradientUnits="userSpaceOnUse">
                <stop offset="0.15" stop-color="#0f808a" stop-opacity="0.1"/>
                <stop offset="1" stop-color="#46deec" stop-opacity="1"/>
              </linearGradient>
              <linearGradient id="orb2-srv" x1="239.637" y1="64.8558" x2="201.856" y2="205.856" gradientUnits="userSpaceOnUse">
                <stop offset="0.15" stop-color="#0f808a" stop-opacity="0.1"/>
                <stop offset="1" stop-color="#46deec" stop-opacity="1"/>
              </linearGradient>
            </defs>
            <g opacity="0.65">
              <circle cx="286" cy="5" r="75" fill="url(#orb1-srv)"/>
              <circle cx="201.856" cy="130.856" r="75" transform="rotate(-165 201.856 130.856)" fill="url(#orb2-srv)"/>
            </g>
          </svg>
        </div>

        <div class="relative z-10">
          <p class="text-[13px] font-semibold text-white/75 tracking-wide mb-4 sm:mb-5">{{ $fds_about_scrub($about['cert3_badge'] ?? 'Jaminan Layanan') }}</p>
        </div>
        @php
          $tk_cert3_val = trim((string) ($about['cert3_val'] ?? 'Nasional'));
          if ($tk_cert3_val === '' || $tk_cert3_val === '24/7') {
              $tk_cert3_val = 'Nasional';
          }
        @endphp
        <div class="relative z-10">
          <p class="font-display tabular-nums text-[48px] sm:text-[54px] lg:text-[60px] font-bold text-white tracking-[-0.04em] leading-[0.92] mb-2">{{ $fds_about_scrub($tk_cert3_val) }}</p>
          <p class="text-[13.5px] sm:text-[14px] text-white/80 mt-2.5 leading-relaxed">{{ $fds_about_scrub($about['cert3_desc'] ?? 'Dukungan servis, suku cadang asli, dan sertifikasi pilot resmi di seluruh Indonesia.') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ========================================================== --}}
{{-- CTA & WORKSHOP — Ekosistem Bento Card Vector & Dark Theme  --}}
{{-- ========================================================== --}}
@php
  $global_c  = function_exists('\App\fds_get_global_contact') ? \App\fds_get_global_contact() : [];
  $c_entitas = $fds_about_scrub($global_c['company_name'] ?? ($about['info_entitas'] ?? 'PT Karya Solusi Angkasa (Full Drone Solutions)'));
  $c_alamat  = $fds_about_scrub($global_c['address'] ?? ($about['info_alamat'] ?? 'Jl. Lukito Harjo No.10, Mulungan Kulon, Sendangadi, Kec. Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55285'));
  $c_email   = $fds_about_scrub($global_c['email'] ?? ($about['info_email'] ?? 'marketing@fulldronesolutions.com'));
  $c_phone   = $fds_about_scrub($global_c['phone'] ?? '+62 8112 748 882');
  $c_wa_link      = $global_c['wa_link'] ?? 'https://wa.me/628112748882';
  $c_maps         = $global_c['maps_url'] ?? ($about['info_maps'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4859.550770370755!2d110.35575187584948!3d-7.733164692285225!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a59ea1c47127b%3A0xd9a7f206f6f28d07!2sFull%20Drone%20Solutions!5e1!3m2!1sid!2sid!4v1787546079011!5m2!1sid!2sid');
  $show_map_about = isset($global_c['show_map_about']) ? (bool) $global_c['show_map_about'] : (isset($about['show_map_about']) ? (bool) $about['show_map_about'] : (bool) get_option('fds_show_map_about', 1));
@endphp
<section class="relative bg-gradient-to-br from-[#13abb9] via-[#0f808a] to-[#0a555c] py-24 sm:py-32 overflow-hidden">
  
  {{-- Vector Background: Pure Organic Wave Fills (Matching Section Untuk Siapa) --}}
  <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
    <svg class="w-full h-full" viewBox="0 0 1000 400" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
      <defs>
        <linearGradient id="about-wave-fill1" x1="0%" y1="100%" x2="100%" y2="0%">
          <stop offset="0%" stop-color="#46deec" stop-opacity="0.48" />
          <stop offset="60%" stop-color="#18d6e7" stop-opacity="0.22" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0" />
        </linearGradient>
        <linearGradient id="about-wave-fill2" x1="0%" y1="100%" x2="100%" y2="0%">
          <stop offset="0%" stop-color="#75e6f0" stop-opacity="0.38" />
          <stop offset="70%" stop-color="#13abb9" stop-opacity="0.16" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0" />
        </linearGradient>
        <linearGradient id="about-wave-fill3" x1="100%" y1="100%" x2="0%" y2="0%">
          <stop offset="0%" stop-color="#a3eef5" stop-opacity="0.42" />
          <stop offset="50%" stop-color="#18d6e7" stop-opacity="0.22" />
          <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0" />
        </linearGradient>
      </defs>

      <!-- Pure Fluid Wave Fills: Sedikit di kiri bawah, mengalir elegan naik ke kanan -->
      <path d="M0,340 C280,320 470,220 780,150 C900,120 960,100 1000,80 L1000,400 L0,400 Z" fill="url(#about-wave-fill1)" />
      <path d="M0,380 C360,370 580,280 860,190 C930,160 970,140 1000,120 L1000,400 L0,400 Z" fill="url(#about-wave-fill2)" />
      <path d="M440,400 C590,340 780,300 1000,220 L1000,400 Z" fill="url(#about-wave-fill3)" />
    </svg>
  </div>

  <div class="max-w-[1400px] mx-auto px-6 lg:px-12 w-full relative z-10">
    
    {{-- 2-Column Split: Headline & Directory List --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-24 items-start">

      {{-- Left: Massive Editorial Headline & Action Buttons (Col 7) --}}
      <x-reveal type="fade-right" class="lg:col-span-7">
        <p class="text-[13px] font-semibold text-white/80 tracking-wide mb-6">
          {{ $fds_about_scrub($about['cta_badge'] ?? 'Kemitraan & Pengadaan Korporasi') }}
        </p>
        <h2 class="text-[38px] sm:text-[52px] lg:text-[60px] font-semibold tracking-[-0.035em] text-white leading-[1.06] mb-8">
          {{ $fds_about_scrub($about['cta_title'] ?? 'Siap bermitra dengan PT Karya Solusi Angkasa?') }}
        </h2>
        <p class="text-[18px] sm:text-[20px] text-white/80 leading-[1.65] max-w-[580px] mb-12">
          {{ $fds_about_scrub($about['cta_desc'] ?? 'Baik instansi pemerintah, BUMN, perkebunan agrikultur besar, atau mitra industri — tim engineering kami siap memberikan solusi terbaik.') }}
        </p>
        <div class="flex flex-wrap items-center gap-6">
          @php
            $tk_cta_btn1_url = trim((string) ($about['cta_btn1_url'] ?? ''));
            if ($tk_cta_btn1_url === '' || strpos($tk_cta_btn1_url, '/#kontak') !== false) {
                $tk_cta_btn1_url = home_url('/kontak/#hubungi-form');
            }
          @endphp
          <a href="{!! esc_url($tk_cta_btn1_url) !!}"
             class="group inline-flex items-center justify-center gap-2.5 min-h-[48px] bg-white hover:bg-[#f5f5f7] active:scale-[0.98] text-[#052b2e] hover:text-[#0a555c] text-[16px] font-semibold px-8 py-4 rounded-full transition-all duration-150 shadow-md leading-none">
            <span>{{ $fds_about_scrub($about['cta_btn1_text'] ?? 'Mulai Konsultasi') }}</span>
            <svg class="w-[18px] h-[18px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M6 6h12v12"/>
              <path d="M6 18 18 6"/>
            </svg>
          </a>
          @php
            $btn2_label = $fds_about_scrub($about['cta_btn2_text'] ?? 'Baca Studi Kasus');
            $btn2_label = preg_replace('/(&rsaquo;|&gt;|&raquo;|›|>|»|\s)+$/u', '', $btn2_label);
          @endphp
          <a href="{!! esc_url($about['cta_btn2_url'] ?? home_url('/blog/')) !!}"
             class="inline-flex items-center text-white/90 text-[16px] font-medium hover:text-white hover:underline transition-colors gap-2 leading-none group">
            <span class="leading-none">{{ $btn2_label }}</span>
            <svg class="w-[18px] h-[18px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M6 6h12v12"/>
              <path d="M6 18 18 6"/>
            </svg>
          </a>
        </div>
      </x-reveal>

      {{-- Right: Editorial Directory & Workshop Details (Col 5) --}}
      <x-reveal type="fade-left" class="lg:col-span-5 border-t lg:border-t-0 lg:border-l border-white/[0.1] pt-12 lg:pt-0 lg:pl-16">
        <h3 class="text-[14px] font-semibold text-white/80 tracking-normal mb-8">
          {{ $fds_about_scrub($about['info_title'] ?? 'Kantor Pusat & Workshop') }}
        </h3>

        <div class="divide-y divide-white/[0.08]">
          
          <div class="pb-7">
            <p class="text-[13px] font-semibold text-white/75 mb-1">{{ $fds_about_scrub($about['info_lbl_entity'] ?? 'Entitas Resmi') }}</p>
            <p class="text-[17px] font-medium text-white leading-snug">
              {{ $c_entitas }}
            </p>
          </div>

          <div class="py-7">
            <p class="text-[13px] font-semibold text-white/75 mb-1">{{ $fds_about_scrub($about['info_lbl_address'] ?? 'Alamat Workshop') }}</p>
            <p class="text-[16px] font-medium text-white/90 leading-relaxed">
              {{ $c_alamat }}
            </p>
            <p class="text-[13px] text-white/75 mt-1">{{ $fds_about_scrub($about['info_lbl_address_sub'] ?? 'Fasilitas Riset, Desain Aerodinamis & Manufaktur UAV') }}</p>
          </div>

          <div class="py-7">
            <p class="text-[13px] font-semibold text-white/75 mb-1">{{ $fds_about_scrub($about['info_lbl_email'] ?? 'Email Resmi') }}</p>
            <a href="mailto:{{ $c_email }}" 
               class="text-[16px] font-medium text-white hover:underline transition-all block">
              {{ $c_email }}
            </a>
          </div>

          <div class="pt-7">
            <p class="text-[13px] font-semibold text-white/75 mb-1.5">{{ $fds_about_scrub($about['info_lbl_phone'] ?? 'Kontak & Layanan Cepat') }}</p>
            <div class="flex flex-wrap items-center gap-3 mt-1">
              <a href="tel:{{ preg_replace('/[^0-9+]/', '', $c_phone) }}" class="text-[16px] font-medium text-white hover:underline transition-all">
                {{ $c_phone }}
              </a>
              <span class="text-white/30">&middot;</span>
              <a href="{!! esc_url($c_wa_link) !!}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#25D366] hover:bg-[#20bd5a] text-[#1d1d1f] text-[12.5px] font-semibold transition-all duration-150 shadow-sm hover:shadow active:scale-95 group">
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                <span>{{ $fds_about_scrub($about['info_wa_text'] ?? 'WhatsApp') }}</span>
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M6 6h12v12"/>
                  <path d="M6 18 18 6"/>
                </svg>
              </a>
          </div>
        </div>

      </div>
    </x-reveal>

  </div>

</div>
</section>

@if($show_map_about && !empty($c_maps))
{{-- Full-width Map Media Block — Terpisah Namun Mepet --}}
<section class="w-full overflow-hidden relative bg-[#eef2f6]" style="height: 520px; max-height: 600px;" data-aos="fade-up">
  {{-- Map Skeleton Loader (Clean Grayscale Pulse) --}}
  <div id="map-loader-about" class="absolute inset-0 bg-slate-200 animate-pulse z-10 transition-opacity duration-500 pointer-events-none"></div>
  <iframe 
    src="{!! esc_url($c_maps) !!}" 
    width="100%" 
    height="100%" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="strict-origin-when-cross-origin"
    title="{{ $fds_about_scrub($about['info_map_title'] ?? 'Lokasi Full Drone Solutions Sleman Yogyakarta') }}"
    onload="var l = document.getElementById('map-loader-about'); if(l){ l.classList.add('opacity-0', 'pointer-events-none'); setTimeout(function(){ l.remove(); }, 500); }">
  </iframe>
</section>
@endif

@endsection
