@extends('layouts.app')

@section('content')
@php
  $post_id    = (int) get_the_ID();
  $preview_id = $post_id;
  if (is_preview()) {
      $autosave = wp_get_post_autosave($post_id);
      if ($autosave) {
          $preview_id = (int) $autosave->ID;
      }
  }

  $drone = function_exists('\App\fds_get_drone_detail_data')
      ? \App\fds_get_drone_detail_data($post_id, $preview_id)
      : [];

  $cln = static function ($v): string {
      $s = (string) $v;
      $s = function_exists('fds_clean_string') ? fds_clean_string($s) : html_entity_decode(wp_specialchars_decode($s, ENT_QUOTES), ENT_QUOTES | ENT_HTML5, 'UTF-8');
      return function_exists('fds_scrub_legacy_text') ? fds_scrub_legacy_text($s) : $s;
  };
  $arrow_svg = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h12v12"/><path d="M6 18 18 6"/></svg>';
@endphp

@if(empty($drone))
  <div class="pt-[52px] bg-white min-h-[70vh]">
    <div class="fds-container" style="padding-block:80px;">
      <h1 class="fds-h1" style="margin-bottom:24px;">{{ $cln(get_the_title()) }}</h1>
      <div class="fds-prose fds-body">{!! get_the_content() !!}</div>
    </div>
  </div>
@else
@php
  $slug           = (string) ($drone['slug'] ?? get_post_field('post_name', $post_id));
  $modelKey       = (string) ($drone['model_key'] ?? strtolower($slug));
  $isFerto        = !empty($drone['is_ferto']);
  $hasSni         = !empty($drone['has_sni']);
  $cat_url        = (string) ($drone['cat_url'] ?? home_url('/produk/'));
  $heroMedia      = is_array($drone['hero_media'] ?? null) ? $drone['hero_media'] : [];
  $heroSrc        = (string) ($heroMedia['url'] ?? ($drone['hero_url'] ?? ''));
  $heroSrcset     = (string) ($heroMedia['srcset'] ?? ($drone['hero_srcset'] ?? ''));
  $specs_img      = (string) ($drone['specs_img'] ?? '');
  $cleanDroneName = $cln($drone['name'] ?? get_the_title($preview_id ?: $post_id));

  $dui = function_exists('\App\fds_get_drone_detail_ui') ? \App\fds_get_drone_detail_ui() : [];
  $href_detail = static function ($u): string {
      return function_exists('\App\fds_produk_normalize_href')
          ? \App\fds_produk_normalize_href((string) $u)
          : home_url((string) $u);
  };

  $gd = function_exists('\App\fds_get_drone_gallery_and_faqs')
      ? \App\fds_get_drone_gallery_and_faqs($post_id, $preview_id, $drone)
      : [];
  $stats4      = $gd['stats4'] ?? [];
  $specs_rest  = $gd['specs_rest'] ?? [];
  $gallery     = $gd['gallery'] ?? [];
  $faqs        = $gd['faqs'] ?? [];
  $model_base  = $gd['model_base'] ?? $cleanDroneName;

  $isPayload      = !empty($drone['is_payload']);
  $hideBandingkan = !empty($drone['hide_bandingkan']);

  $heroAltCategory = match (true) {
      $isPayload => $cln($drone['kategori'] ?? 'Sensor & Payload Industri'),
      $modelKey === 'deltav' => 'Drone Pemetaan Fixed-Wing VTOL',
      $modelKey === 'multipurpose' => 'Platform UAV Inspeksi Modular',
      $modelKey === 'delfro' || stripos((string) ($drone['kategori'] ?? ''), 'kargo') !== false => 'Drone Kargo Logistik Otonom',
      $isFerto || stripos((string) ($drone['kategori'] ?? ''), 'agrikultur') !== false => 'Drone Pertanian Presisi',
      default => $cln($drone['kategori'] ?? 'UAV Industri'),
  };

  $usecases_list = !empty($drone['for']) && is_array($drone['for'])
      ? $drone['for']
      : ($isPayload
          ? [
              'Pemetaan & pemantauan kesehatan tanaman — Akuisisi citra spektral dan analisis vegetasi presisi di area perkebunan maupun pertanian.',
              'Survei topografi & pemodelan 3D — Pemindaian densitas tinggi untuk pertambangan, kehutanan kanopi rapat, serta koridor infrastruktur.',
              'Integrasi siap pakai pada platform UAV — Dukungan konsultasi mounting, kalibrasi sensor, dan alur pengolahan data lapangan bersama tim engineering FDS.',
          ]
          : ($dui['uc_fallback_items'] ?? [
              'Kelompok tani & Gapoktan — Titik temu antara kapasitas operasional dan efisiensi investasi.',
              'Operasional kebun komersial — Aplikasi semprot atau akuisisi data udara lebih terukur sesuai SOP.',
              'Korporasi & pengadaan instansi — Dukungan pelatihan operator, garansi resmi, dan demonstrasi unit.',
              'Suku cadang asli terjamin — Ketersediaan komponen cepat dari workshop Sleman, Yogyakarta.',
          ]));
@endphp

    {{-- 1. HERO — FULL-BLEED CINEMA STAGE WITH DEEP-TEAL SCRIM & SIGNATURE WAVE --}}
    <section class="fds-cinema-hero fds-drone-hero">
      <img src="{!! esc_url($heroSrc) !!}"
           @if($heroSrcset !== '') srcset="{{ $heroSrcset }}" sizes="100vw" @endif
           alt="{{ $cleanDroneName }} — {{ $heroAltCategory }}{{ $isPayload ? ' (Produk Mitra Terintegrasi FDS)' : ' PT Karya Solusi Angkasa FDS' }}"
           width="1920"
           height="1080"
           loading="eager"
           fetchpriority="high"
           decoding="sync"
           data-no-lazy="1"
           class="fds-cinema-bg fds-drone-hero-bg">
      <div class="fds-drone-hero-scrim" aria-hidden="true"></div>
      <x-fds-wave type="quiet" :uid="'drone-hero-' . $slug" />

      <div class="fds-container">
        <div class="fds-drone-hero-content fds-hero-entrance fds-hero-delay-1">
          <div class="mb-4 sm:mb-5"><x-breadcrumbs :auto="true" theme="dark" /></div>
          <h1 class="fds-h1 fds-h1--soft fds-drone-hero-title">
            {{ $cleanDroneName }}
          </h1>

          @if(!empty($drone['tagline']))
            <p class="fds-lead fds-drone-hero-lead">{{ $cln($drone['tagline']) }}</p>
          @endif

          <div class="mt-7 flex flex-wrap items-center gap-3.5">
            <a href="{!! esc_url(home_url('/kontak/?produk=' . urlencode($slug) . '#hubungi-form')) !!}"
               class="group inline-flex items-center justify-center gap-2 min-h-[44px] bg-white hover:bg-[#f5f5f7] active:scale-[0.97] text-[#052b2e] hover:text-[#0a555c] text-[14px] sm:text-[15px] font-semibold px-6 py-3 rounded-full transition-all duration-150 shadow-lg shadow-black/15 leading-none">
              <span>{{ $cln($dui['hero_cta1_text'] ?? 'Minta Penawaran') ?: 'Minta Penawaran' }}</span>
              {!! $arrow_svg !!}
            </a>
            @if(!$hideBandingkan)
              @php
                $heroCmpLabel = $isPayload
                    ? ('Bandingkan ' . ($cln($drone['kategori'] ?? '') ?: 'Produk Sejenis'))
                    : ($cln($dui['hero_cta2_text'] ?? 'Bandingkan model') ?: 'Bandingkan model');
              @endphp
              <a href="{!! esc_url(home_url('/bandingkan/?d1=' . urlencode($slug))) !!}"
                 class="group inline-flex items-center justify-center gap-2 min-h-[44px] bg-white/15 hover:bg-white/25 active:scale-[0.97] text-white backdrop-blur-md border border-white/25 text-[14px] sm:text-[15px] font-medium px-6 py-3 rounded-full transition-all duration-150 leading-none">
                <span>{{ $heroCmpLabel }}</span>
                {!! $arrow_svg !!}
              </a>
            @endif
          </div>
        </div>
      </div>
    </section>

    <div class="bg-white">

    {{-- 2. IKHTISAR HARDWARE — CENTERED APPLE / DJI KEYNOTE STAGE (DESC + GIANT CUTOUT + KPI ANCHORS) --}}
    @if(!empty($stats4) || $specs_img !== '' || !empty($drone['desc']))
    @php
      $ikhtisarHeading = (string) ($dui['specs_heading'] ?? 'Direkayasa untuk <br>performa nyata.');
      if ($isPayload && stripos($ikhtisarHeading, 'Direkayasa') !== false) {
          $ikhtisarHeading = 'Integrasi presisi <br>untuk misi udara.';
      }
      $ikhtisarDesc = $drone['desc'] ?: ($isPayload
          ? "Perangkat {$cleanDroneName} merupakan produk pabrikan mitra resmi yang disediakan serta diintegrasikan Full Drone Solutions pada armada UAV untuk akuisisi data udara presisi."
          : str_replace('{drone_name}', $cleanDroneName, (string) ($dui['specs_desc_fallback'] ?? "Setiap spesifikasi {$cleanDroneName} divalidasi melalui ratusan jam uji lapangan di berbagai kondisi cuaca dan jenis lahan di Indonesia.")));
    @endphp
    <section id="ikhtisar" class="fds-sec fds-bg-white fds-drone-keynote">
      <div class="fds-container">
        <div class="fds-drone-keynote-head" data-aos="fade-up">
          <h2 class="fds-h2">
            {!! wp_kses($ikhtisarHeading, ['br' => []]) !!}
          </h2>
          <p class="fds-lead fds-drone-keynote-lead">
            {{ $cln($ikhtisarDesc) }}
          </p>
        </div>

        @if($specs_img !== '')
          <div class="fds-drone-keynote-stage" data-aos="zoom-in" data-aos-delay="80">
            <img src="{!! esc_url($specs_img) !!}"
                 alt="Tampilan teknis {{ $cleanDroneName }} — {{ $isPayload ? 'Integrasi Payload Full Drone Solutions' : 'Full Drone Solutions' }}"
                 loading="lazy"
                 decoding="async"
                 width="960"
                 height="640">
          </div>
        @endif

        @if(!empty($stats4))
          <div class="fds-specs-kpi-band fds-specs-kpi-band--center is-{{ min(4, max(1, count($stats4))) }}" data-reveal-group data-reveal-step="80" data-reveal-modulo="4">
            @foreach($stats4 as $st)
              <div class="fds-specs-kpi-item">
                @if(!empty($st['num']))
                  <span class="fds-stat-balanced-num">{{ $st['num'] }}</span>
                @endif
                @if(!empty($st['lbl']))
                  <span class="fds-stat-balanced-lbl">{{ $st['lbl'] }}</span>
                @endif
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>
    @endif

    {{-- 3. SPESIFIKASI TEKNIS — APPLE / DJI STICKY 5/7 DATASHEET --}}
    @if(!empty($specs_rest))
    <section id="spesifikasi" class="fds-sec fds-bg-light scroll-mt-24">
      <div class="fds-container fds-sticky-split">
        <div class="fds-sticky-col">
          <div data-aos="fade-up">
            <h2 class="fds-h2">{{ $cln($dui['specs_table_heading'] ?? 'Spesifikasi Teknis') ?: 'Spesifikasi Teknis' }}</h2>
            <p class="fds-lead" style="margin-top:12px;">{{ $cleanDroneName }}</p>
            <div style="margin-top:20px;">
              @if(!$hideBandingkan)
                <a href="{!! esc_url(home_url('/bandingkan/?d1=' . urlencode($slug))) !!}" class="fds-text-link">
                  {{ $cln($dui['specs_compare_link'] ?? 'Bandingkan spesifikasi') }} {!! $arrow_svg !!}
                </a>
              @else
                <a href="{!! esc_url(home_url('/kontak/?produk=' . urlencode($slug) . '#hubungi-form')) !!}" class="fds-text-link">
                  Konsultasi integrasi &amp; penawaran {!! $arrow_svg !!}
                </a>
              @endif
            </div>
          </div>
        </div>

        <div class="fds-specs-balanced-content" data-aos="fade-up" data-aos-delay="80">
          <dl class="fds-specs-balanced-list">
            @foreach($specs_rest as [$rLbl, $rVal])
              <div class="fds-specs-balanced-item">
                <dt class="fds-specs-balanced-label">{{ $rLbl }}</dt>
                <dd class="fds-specs-balanced-value">{{ $rVal }}</dd>
              </div>
            @endforeach
          </dl>
        </div>
      </div>
    </section>
    @endif

    {{-- 4. UNDUH BROSUR + APLIKASI & USE CASES + GALERI UJI LAPANGAN (WHITE SURFACE) --}}
    @php
      $brochure_enable        = get_option('fds_brochure_enable', '1');
      $raw_title              = $cln(get_option('fds_brochure_title', 'Brosur Spesifikasi {drone_name}'));
      $brochure_title         = str_replace('{drone_name}', $cleanDroneName, $raw_title);
      $brochure_desc_initial  = $cln(get_option('fds_brochure_desc', 'Masukkan email Anda untuk mengunduh brosur spesifikasi teknis resmi (PDF).'));
      $brochure_desc_ready    = $cln(get_option('fds_brochure_desc_ready', 'Dokumen spesifikasi teknis resmi (PDF) telah siap untuk diunduh.'));
      $brochure_ph            = $cln(get_option('fds_brochure_placeholder', 'Masukkan email bisnis Anda...'));
      $brochure_submit        = $cln(get_option('fds_brochure_submit_text', 'Kirim Email'));
      $brochure_btn           = $cln(get_option('fds_brochure_button_text', 'Download Brosur (PDF)'));
      $brochure_file_url      = get_post_meta($post_id, 'drone_brosur_url', true) ?: get_option('fds_brochure_default_pdf', '');
    @endphp
    <section id="aplikasi-usecases" class="fds-sec fds-bg-white">
      <div class="fds-container">
        @if($brochure_enable === '1')
          <div id="unduh-brosur" class="relative z-0" style="margin-bottom:72px;">
            <x-modal-brochure
              :drone-id="$post_id"
              :drone-name="$cleanDroneName"
              :title="$brochure_title"
              :desc-initial="$brochure_desc_initial"
              :desc-ready="$brochure_desc_ready"
              :placeholder="$brochure_ph"
              :submit-text="$brochure_submit"
              :btn-text="$brochure_btn"
              :file-url="$brochure_file_url"
            />
          </div>
        @endif

        @if(!empty($usecases_list))
        @php
          $uc_custom_img = trim((string) ($drone['usecase_img'] ?? ''));
          $uc_img_src    = $uc_custom_img !== '' ? $uc_custom_img : $heroSrc;
          $uc_use_srcset = ($uc_custom_img === '' && $heroSrcset !== '');
        @endphp
        <div class="fds-story-split fds-story-split--media-left" @if(!empty($gallery)) style="margin-bottom:72px;" @endif>
          <figure class="fds-media-stage" data-aos="fade-up">
            <img src="{!! esc_url($uc_img_src) !!}"
                 @if($uc_use_srcset) srcset="{{ $heroSrcset }}" sizes="(max-width: 1024px) 100vw, 640px" @endif
                 alt="Aplikasi lapangan {{ $cleanDroneName }} {{ $isPayload ? 'pada platform UAV Full Drone Solutions' : '— Full Drone Solutions' }}"
                 loading="lazy"
                 decoding="async"
                 width="1000"
                 height="625">
          </figure>
          <div data-aos="fade-up" data-aos-delay="90">
            <h2 class="fds-h2" style="margin-bottom:24px;">
              {{ $cln(str_replace('{drone_name}', $cleanDroneName, (string) ($dui['uc_heading_tpl'] ?? '{drone_name} cocok untuk Anda.'))) }}
            </h2>
            <div class="fds-hairline-list">
              @foreach($usecases_list as $usecase)
                <div class="fds-hairline-row">
                  <p class="fds-body" style="margin:0;color:var(--fds-ink-primary);">{{ $cln($usecase) }}</p>
                </div>
              @endforeach
            </div>
          </div>
        </div>
        @endif

        @if(!empty($gallery))
          @php
            $gallery_hd_tpl = (string) ($dui['gallery_heading_tpl'] ?? 'Dokumentasi Uji Lapangan {drone_name}');
            $gallery_hd     = $cln(str_replace(['{drone_name}', '{model_base}'], [$cleanDroneName, $model_base], $gallery_hd_tpl));
          @endphp
          <div>
            @if($gallery_hd !== '')
              <h3 data-aos="fade-up" class="fds-h3" style="margin:0 0 20px;color:var(--fds-ink-primary);">{{ $gallery_hd }}</h3>
            @endif
            <x-fds-gallery :items="$gallery" variant="three" />
          </div>
        @endif
      </div>
    </section>

    {{-- 5. FAQ MODEL — INTERACTIVE <details> DROPDOWN ACCORDION --}}
    @if(!empty($faqs))
    @php
      $faq_hd_tpl   = (string) ($dui['faq_heading_tpl'] ?? 'Pertanyaan Teknis Seputar {model_base}');
      $faq_hd       = $cln(str_replace(['{drone_name}', '{model_base}'], [$cleanDroneName, $model_base], $faq_hd_tpl));
      $faq_sub_raw  = (string) ($dui['faq_subtitle'] ?? '');
      if ($isPayload && ($faq_sub_raw === '' || stripos($faq_sub_raw, 'sertifikasi, pengoperasian') !== false)) {
          $faq_sub_text = 'Jawaban ringkas mengenai spesifikasi perangkat pabrikan mitra, kompatibilitas wahana FDS, uji kalibrasi, serta layanan purna jual.';
      } else {
          $faq_sub_text = $cln($faq_sub_raw ?: 'Jawaban ringkas mengenai spesifikasi teknis, sertifikasi, pengoperasian, dan layanan purna jual resmi FDS.');
      }
    @endphp
    <section id="faq" class="fds-sec fds-bg-light scroll-mt-24">
      <div class="fds-container fds-sticky-split">
        <div class="fds-sticky-col">
          <div data-aos="fade-up">
            @if($faq_hd !== '')
              <h2 class="fds-h2">{{ $faq_hd }}</h2>
            @endif
            @if($faq_sub_text !== '')
              <p class="fds-lead" style="margin-top:14px;">{{ $faq_sub_text }}</p>
            @endif
          </div>
        </div>
        <div class="fds-faq-list" data-reveal-group data-reveal-step="60">
          @foreach($faqs as $faq)
            <details class="fds-faq-row">
              <summary class="fds-faq-summary">
                <span>{{ $cln($faq['q'] ?? '') }}</span>
                <svg class="fds-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M19 9l-7 7-7-7"/>
                </svg>
              </summary>
              <div class="fds-faq-body fds-prose">
                <p class="fds-body" style="margin:0;">{{ $cln($faq['a'] ?? '') }}</p>
              </div>
            </details>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    {{-- 6. TAUTAN INTERNAL OTOMATIS — MODEL LAIN, LAYANAN & ARTIKEL TERKAIT (judul diatur di Konten Katalog) --}}
    @php
      $rel = function_exists('\App\fds_get_drone_related_content')
          ? \App\fds_get_drone_related_content($post_id, $drone)
          : [];
      $rel_drones  = $rel['drones'] ?? [];
      $rel_layanan = $rel['layanan'] ?? [];
      $rel_posts   = $rel['posts'] ?? [];
      $rel_cat     = (string) ($rel['cat_name'] ?? '');
      $rel_cat_url = (string) ($rel['cat_url'] ?? '') ?: $cat_url;
      // Selang-seling latar: FAQ (abu) -> terkait (putih) -> CTA teal; tanpa FAQ: use-cases (putih) -> terkait (abu)
      $rel_bg      = !empty($faqs) ? 'fds-bg-white' : 'fds-bg-light';
      $rel_heading = $cln($dui['related_heading'] ?? '') ?: 'Model lain yang bisa Anda pertimbangkan';
      $rel_desc    = $cln($dui['related_desc'] ?? '');
      $rel_all_txt = $cln(str_replace('{kategori}', $rel_cat !== '' ? $rel_cat : 'produk', (string) ($dui['related_all_tpl'] ?? 'Lihat semua {kategori}')));
      $rel_lay_hd  = $cln($dui['related_layanan_hd'] ?? '') ?: 'Layanan terkait';
      $rel_post_hd = $cln($dui['related_posts_hd'] ?? '') ?: 'Artikel terkait';
    @endphp
    @if(!empty($rel_drones) || !empty($rel_layanan) || !empty($rel_posts))
    <section id="terkait" class="fds-sec {{ $rel_bg }}">
      <div class="fds-container">
        @if(!empty($rel_drones))
          <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 md:gap-8 mb-10" data-aos="fade-up">
            <div class="max-w-[640px]">
              <h2 class="fds-h2">{{ $rel_heading }}</h2>
              @if($rel_desc !== '')
                <p class="fds-lead" style="margin-top:14px;">{{ $rel_desc }}</p>
              @endif
            </div>
            @if($rel_all_txt !== '' && $rel_cat_url !== '')
              <a href="{!! esc_url($rel_cat_url) !!}" class="fds-text-link shrink-0">
                <span>{{ $rel_all_txt }}</span>
                {!! $arrow_svg !!}
              </a>
            @endif
          </div>
          <x-reveal-group :step="90" :modulo="3" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 lg:gap-8">
            @foreach($rel_drones as $rel_drone)
              <x-drone-card :drone="$rel_drone" />
            @endforeach
          </x-reveal-group>
        @endif

        @if(!empty($rel_layanan) || !empty($rel_posts))
          <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16 {{ !empty($rel_drones) ? 'mt-16 sm:mt-20' : '' }}">
            @if(!empty($rel_layanan))
              <div data-aos="fade-up">
                @if(!empty($rel_drones))
                  <h3 class="fds-h3" style="margin:0 0 16px;">{{ $rel_lay_hd }}</h3>
                @else
                  <h2 class="fds-h3" style="margin:0 0 16px;">{{ $rel_lay_hd }}</h2>
                @endif
                <div class="fds-hairline-list">
                  @foreach($rel_layanan as $rel_lay)
                    <article class="fds-hairline-row fds-hairline-row--split fds-hairline-row--interactive">
                      <a href="{!! esc_url($rel_lay['url']) !!}" class="fds-stretched-link fds-body" style="color:var(--fds-ink-primary);font-weight:600;">{{ $cln($rel_lay['title']) }}</a>
                      <span class="fds-icon-cue" aria-hidden="true">{!! $arrow_svg !!}</span>
                    </article>
                  @endforeach
                </div>
              </div>
            @endif

            @if(!empty($rel_posts))
              <div data-aos="fade-up" data-aos-delay="90">
                @if(!empty($rel_drones))
                  <h3 class="fds-h3" style="margin:0 0 16px;">{{ $rel_post_hd }}</h3>
                @else
                  <h2 class="fds-h3" style="margin:0 0 16px;">{{ $rel_post_hd }}</h2>
                @endif
                <div class="fds-hairline-list">
                  @foreach($rel_posts as $rel_post)
                    <article class="fds-hairline-row fds-hairline-row--split fds-hairline-row--interactive">
                      <a href="{!! esc_url(get_permalink($rel_post)) !!}" class="fds-stretched-link fds-body" style="color:var(--fds-ink-primary);font-weight:600;">{{ $cln(get_the_title($rel_post)) }}</a>
                      <span class="fds-icon-cue" aria-hidden="true">{!! $arrow_svg !!}</span>
                      <p class="fds-caption" style="margin:0;"><time datetime="{{ get_the_date('c', $rel_post) }}">{{ get_the_date('j F Y', $rel_post) }}</time></p>
                    </article>
                  @endforeach
                </div>
              </div>
            @endif
          </div>
        @endif
      </div>
    </section>
    @endif

    {{-- 7. CTA AKHIR (EKOSISTEM WAVE BAND) --}}
    @php
      $ctaHeadingTpl = (string) ($dui['cta_heading_tpl'] ?? 'Siap mengoperasikan {drone_name}?');
      if ($isPayload && stripos($ctaHeadingTpl, 'mengoperasikan') !== false) {
          $ctaHeadingTpl = 'Tertarik mengintegrasikan {drone_name}?';
      }
      $ctaDescRaw = (string) ($dui['cta_desc'] ?? '');
      if ($isPayload && ($ctaDescRaw === '' || stripos($ctaDescRaw, 'Demo unit') !== false)) {
          $ctaDescText = 'Konsultasikan pengadaan unit resmi dari pabrikan mitra, paket integrasi dengan wahana FDS, serta kalibrasi lapangan bersama tim teknis PT Karya Solusi Angkasa.';
      } else {
          $ctaDescText = $cln($ctaDescRaw ?: 'Konsultasikan kebutuhan misi Anda dengan tim teknis PT Karya Solusi Angkasa (FDS). Demo unit dan konsultasi teknis tersedia di Yogyakarta.');
      }
    @endphp
    <section class="fds-sec fds-bg-teal">
      <x-fds-wave type="eko" :uid="'drone-cta-' . $slug" />
      <div data-aos="fade-up" class="fds-container" style="text-align:center;max-width:740px;">
        <h2 class="fds-h2" style="margin-bottom:16px;">
          {{ $cln(str_replace('{drone_name}', $cleanDroneName, $ctaHeadingTpl)) }}
        </h2>
        <p class="fds-lead" style="margin:0 auto 32px;">
          {{ $ctaDescText }}
        </p>
        <div class="fds-btn-group" style="justify-content:center;">
          <a href="{!! esc_url(home_url('/kontak/?produk=' . urlencode($slug) . '#hubungi-form')) !!}" class="fds-btn fds-btn--white-teal">
            <span>{{ $cln($dui['cta_primary_text'] ?? 'Hubungi Tim Sales') }}</span>
            {!! $arrow_svg !!}
          </a>
          <a href="{!! esc_url($href_detail($dui['cta_secondary_url'] ?? '/blog/')) !!}" class="fds-text-link">
            <span>{{ $cln($dui['cta_secondary_text'] ?? 'Baca studi kasus') }}</span>
            {!! $arrow_svg !!}
          </a>
        </div>
      </div>
    </section>

  </div>

@endif
@endsection
