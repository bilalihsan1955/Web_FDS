@extends('layouts.app')

@section('content')
<div class="bg-white pt-[52px] pb-24 min-h-screen">
  @while(have_posts())
    @php
      the_post();
      $fds_post_clean = static function ($val) {
        $s = (string) $val;
        if (function_exists('fds_clean_string')) {
          return fds_clean_string($s);
        }
        $prev = '';
        while ($prev !== $s) {
          $prev = $s;
          $s = wp_specialchars_decode($s, ENT_QUOTES);
          $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        return $s;
      };
      $post_id            = get_the_ID();
      $single_title_clean = $fds_post_clean(get_the_title());
      $nr                 = function_exists('App\fds_get_newsroom_ui_content') ? \App\fds_get_newsroom_ui_content() : [];

      $pub_ts       = (int) get_the_time('U', $post_id);
      $mod_ts       = (int) get_the_modified_time('U', $post_id);
      $show_updated = ($mod_ts > ($pub_ts + 86400));

      $author_id   = (int) get_post_field('post_author', $post_id);
      $author_raw  = $author_id ? trim($fds_post_clean((string) get_the_author_meta('display_name', $author_id))) : '';
      $author_slug = $author_id ? strtolower((string) get_the_author_meta('user_nicename', $author_id)) : '';
      $is_generic_author = ($author_raw === ''
        || in_array(strtolower($author_raw), ['admin', 'administrator', 'fds', 'full drone solutions', 'full-drone-solutions', 'user'], true)
        || in_array($author_slug, ['admin', 'administrator', 'fds', 'full-drone-solutions'], true));
      $author_display = $is_generic_author ? 'Tim Redaksi Full Drone Solutions' : $author_raw;

      $post_cats = get_the_category($post_id);
      $cat_slugs = [];
      $cat_ids   = [];
      if (is_array($post_cats)) {
        foreach ($post_cats as $pc) {
          if (!empty($pc->slug) && $pc->slug !== 'uncategorized') {
            $cat_slugs[] = strtolower((string) $pc->slug);
            $cat_ids[]   = (int) $pc->term_id;
          }
        }
      }

      $bc_items = [
        ['name' => 'Beranda', 'url' => home_url('/')],
        ['name' => 'Newsroom', 'url' => home_url('/blog/')],
        ['name' => $single_title_clean, 'url' => ''],
      ];

      // CTA kontekstual otomatis menyesuaikan topik artikel agar relevan tanpa hardcode berlebihan
      $topic_haystack = strtolower($single_title_clean . ' ' . implode(' ', $cat_slugs));
      $cat_url_fn = static function (string $role, string $fallback): string {
        return function_exists('App\\fds_get_drone_category_url')
          ? \App\fds_get_drone_category_url($role)
          : home_url($fallback);
      };

      if (preg_match('/(pertanian|perkebunan|sprayer|sawit|padi|tebu|pupuk|ferto|agrikultur|tkdn)/i', $topic_haystack)) {
        $ctx_cta = [
          'title'         => 'Butuh Drone Pertanian Ber-TKDN untuk Lahan Anda?',
          'desc'          => 'Pelajari seri sprayer FERTO (5L hingga 50L) buatan PT Karya Solusi Angkasa dengan TKDN + BMP 60,74% serta dukungan suku cadang dan pelatihan pilot resmi.',
          'primary_text'  => 'Konsultasi Pengadaan FERTO',
          'primary_url'   => home_url('/kontak/?layanan=perkebunan-pertanian#hubungi-form'),
          'secondary_text'=> 'Lihat Lini Drone Pertanian',
          'secondary_url' => $cat_url_fn('agrikultur', '/kategori-drone/agrikultur/'),
        ];
      } elseif (preg_match('/(lidar|pemetaan|mapping|fotogrametri|ortofoto|topografi|gis|vtol|deltav|avero|tambang)/i', $topic_haystack)) {
        $ctx_cta = [
          'title'         => 'Rencanakan Survei Foto Udara & Pemetaan LiDAR',
          'desc'          => 'Tim geospasial PT Karya Solusi Angkasa melayani akuisisi ortofoto, pemindaian LiDAR 3D penembus kanopi, dan analisis GIS untuk tambang, perkebunan, hingga tata ruang.',
          'primary_text'  => 'Minta Penawaran Survei',
          'primary_url'   => home_url('/kontak/?layanan=jasa-foto-udara-lidar#hubungi-form'),
          'secondary_text'=> 'Pelajari Jasa Foto Udara & LiDAR',
          'secondary_url' => home_url('/layanan/jasa-foto-udara-lidar/'),
        ];
      } elseif (preg_match('/(pelatihan|sertifikasi|pilot|casr|dkppu|lisensi|training)/i', $topic_haystack)) {
        $ctx_cta = [
          'title'         => 'Siapkan Tim Pilot UAV Bersertifikat Resmi',
          'desc'          => 'Ikuti program pelatihan dan sertifikasi pilot drone berbasis regulasi DKPPU CASR Part 107 bersama instruktur berpengalaman di workshop FDS Yogyakarta.',
          'primary_text'  => 'Daftar Pelatihan Pilot',
          'primary_url'   => home_url('/kontak/?layanan=pelatihan-sertifikasi#hubungi-form'),
          'secondary_text'=> 'Lihat Kurikulum Pelatihan',
          'secondary_url' => home_url('/layanan/pelatihan-sertifikasi/'),
        ];
      } elseif (preg_match('/(multispektral|hiperspektral|ndvi|termal|kamera|sensor|payload|inspeksi)/i', $topic_haystack)) {
        $ctx_cta = [
          'title'         => 'Integrasikan Sensor & Pemantauan Multispektral',
          'desc'          => 'Konsultasikan kebutuhan analisis indeks kesehatan tanaman NDVI, inspeksi termal aset industri, serta pemilihan sensor mitra yang kompatibel dengan armada UAV Anda.',
          'primary_text'  => 'Konsultasi Tim Teknis',
          'primary_url'   => home_url('/kontak/?layanan=jasa-multispectral-hyperspectral#hubungi-form'),
          'secondary_text'=> 'Lihat Layanan Multispektral',
          'secondary_url' => home_url('/layanan/jasa-multispectral-hyperspectral/'),
        ];
      } elseif (preg_match('/(kargo|logistik|pengiriman|delfro|cargo)/i', $topic_haystack)) {
        $ctx_cta = [
          'title'         => 'Optimalkan Pengiriman Akses Sulit dengan Drone Kargo',
          'desc'          => 'Eksplorasi lini drone kargo otonom DELFRO untuk distribusi material dan logistik antar titik waypoint dengan dukungan penuh FDS Station.',
          'primary_text'  => 'Konsultasi Solusi Kargo',
          'primary_url'   => home_url('/kontak/?layanan=kargo#hubungi-form'),
          'secondary_text'=> 'Lihat Lini Drone Kargo',
          'secondary_url' => $cat_url_fn('kargo', '/kategori-drone/kargo/'),
        ];
      } else {
        $ctx_cta = [
          'title'         => 'Diskusikan Kebutuhan Drone & Geospasial Anda',
          'desc'          => 'Hubungi tim teknis PT Karya Solusi Angkasa (Full Drone Solutions) untuk konsultasi pengadaan armada UAV, survei pemetaan, maupun demo unit resmi.',
          'primary_text'  => 'Hubungi Tim FDS',
          'primary_url'   => home_url('/kontak/#hubungi-form'),
          'secondary_text'=> 'Lihat Katalog Produk',
          'secondary_url' => home_url('/produk/'),
        ];
      }

      // Artikel terkait: prioritaskan kategori yang sama, lengkapi hingga 3 artikel terbaru
      $related_posts = [];
      $exclude_ids   = [$post_id];
      if (!empty($cat_ids)) {
        $cat_related = get_posts([
          'post_type'           => 'post',
          'post_status'         => 'publish',
          'posts_per_page'      => 3,
          'post__not_in'        => $exclude_ids,
          'category__in'        => $cat_ids,
          'orderby'             => 'date',
          'order'               => 'DESC',
          'ignore_sticky_posts' => true,
          'no_found_rows'       => true,
        ]);
        foreach ($cat_related as $rp) {
          $related_posts[] = $rp;
          $exclude_ids[]   = (int) $rp->ID;
        }
      }
      if (count($related_posts) < 3) {
        $fallback_related = get_posts([
          'post_type'           => 'post',
          'post_status'         => 'publish',
          'posts_per_page'      => 3 - count($related_posts),
          'post__not_in'        => $exclude_ids,
          'orderby'             => 'date',
          'order'               => 'DESC',
          'ignore_sticky_posts' => true,
          'no_found_rows'       => true,
        ]);
        foreach ($fallback_related as $frp) {
          $related_posts[] = $frp;
        }
      }
    @endphp
    <article>

      {{-- Breadcrumb --}}
      <div class="max-w-[960px] mx-auto px-6 lg:px-12 pt-8">
        <x-breadcrumbs :items="$bc_items" theme="light" />
      </div>

      {{-- Header --}}
      <header class="max-w-[960px] mx-auto px-6 lg:px-12 pt-8 pb-10 text-center">
        <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-[13.5px] font-medium text-[#5c5e63] mb-4 fds-hero-entrance fds-hero-delay-1">
          <time datetime="{{ get_the_date('c') }}">{{ get_the_date('j F Y') }}</time>
          @if($show_updated)
            <span aria-hidden="true" class="text-black/20">|</span>
            <span>Diperbarui <time datetime="{{ get_the_modified_date('c') }}">{{ get_the_modified_date('j F Y') }}</time></span>
          @endif
          <span aria-hidden="true" class="text-black/20">|</span>
          <span>Oleh {{ $author_display }}</span>
        </div>
        <h1 class="text-[36px] sm:text-[50px] font-semibold tracking-[-0.025em] text-[#1d1d1f] leading-[1.12] fds-hero-entrance fds-hero-delay-2">{{ $single_title_clean }}</h1>
      </header>

      {{-- Featured image --}}
      @if(has_post_thumbnail())
        @php
          $s_thumb_id  = get_post_thumbnail_id($post_id);
          $s_thumb_alt = $s_thumb_id ? trim($fds_post_clean((string) get_post_meta($s_thumb_id, '_wp_attachment_image_alt', true))) : '';
          if ($s_thumb_alt === '') {
              $s_thumb_alt = trim($single_title_clean) . ' — Full Drone Solutions';
          }
        @endphp
        <div class="max-w-[1100px] mx-auto px-6 lg:px-12 mb-14 fds-hero-entrance fds-hero-delay-3">
          <div class="rounded-[1.5rem] overflow-hidden aspect-video bg-[#f5f5f7]">
            {!! get_the_post_thumbnail(null, 'large', [
              'class'         => 'w-full h-full object-cover no-lazy',
              'alt'           => $s_thumb_alt,
              'loading'       => 'eager',
              'fetchpriority' => 'high',
              'data-no-lazy'  => '1',
              'decoding'      => 'sync',
            ]) !!}
          </div>
        </div>
      @endif

      {{-- Article body (Optimal 65ch reading measure) --}}
      <x-reveal :delay="200" class="max-w-[760px] mx-auto px-6 lg:px-8">
        <div class="prose max-w-none"
             style="font-family: inherit; font-size: 17.5px; line-height: 1.76; color: #374151;">
          @php
            $post_body_html = apply_filters('the_content', get_the_content());
            if (is_string($post_body_html) && $post_body_html !== '') {
                $post_body_html = preg_replace('/<(\/?)h1\b/i', '<$1h2', $post_body_html);
            }
          @endphp
          {!! $post_body_html !!}
        </div>

        {{-- CTA Kontekstual --}}
        <aside aria-label="Konsultasi Solusi Terkait" class="mt-14 rounded-2xl bg-[#f5f5f7] p-6 sm:p-8">
          <h2 class="text-[22px] sm:text-[26px] font-semibold tracking-[-0.02em] text-[#1d1d1f] leading-[1.24] mb-2.5">
            {{ $ctx_cta['title'] }}
          </h2>
          <p class="text-[15px] text-[#424245] leading-[1.65] mb-6 max-w-[60ch]">
            {{ $ctx_cta['desc'] }}
          </p>
          <div class="flex flex-wrap items-center gap-3.5">
            <a href="{!! esc_url($ctx_cta['primary_url']) !!}"
               data-track-cta="article_contextual_cta"
               class="group inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-full bg-[#0f808a] hover:bg-[#0a555c] text-white text-[14px] font-semibold transition-colors">
              <span>{{ $ctx_cta['primary_text'] }}</span>
              <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h12v12"/><path d="M6 18 18 6"/></svg>
            </a>
            <a href="{!! esc_url($ctx_cta['secondary_url']) !!}"
               class="group inline-flex items-center gap-1.5 min-h-[44px] px-2 text-[14px] font-semibold text-[#0f808a] hover:text-[#0a555c] transition-colors">
              <span>{{ $ctx_cta['secondary_text'] }}</span>
              <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h12v12"/><path d="M6 18 18 6"/></svg>
            </a>
          </div>
        </aside>

        {{-- Share --}}
        <div class="mt-12 pt-8 border-t border-black/[0.06] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
          <a href="{!! esc_url(home_url('/blog/')) !!}" class="inline-flex items-center gap-1.5 text-[14px] font-medium text-[#0f808a] hover:underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            {{ $nr['single_back_text'] ?? 'Kembali ke Newsroom' }}
          </a>
          <div class="flex items-center gap-3">
            <a href="{!! esc_url('https://api.whatsapp.com/send?text=' . rawurlencode($single_title_clean . ' ' . get_permalink())) !!}" target="_blank" rel="noopener"
               class="px-4 py-1.5 rounded-full bg-[#f5f5f7] text-[13px] font-semibold text-[#1d1d1f] hover:bg-[#e8e8ed] transition-colors">
              {{ $nr['single_share_wa'] ?? 'WhatsApp' }}
            </a>
            <a href="{!! esc_url('https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode(get_permalink())) !!}" target="_blank" rel="noopener"
               class="px-4 py-1.5 rounded-full bg-[#f5f5f7] text-[13px] font-semibold text-[#1d1d1f] hover:bg-[#e8e8ed] transition-colors">
              {{ $nr['single_share_li'] ?? 'LinkedIn' }}
            </a>
          </div>
        </div>

        {{-- Komentar Artikel --}}
        @include('partials.comments')
      </x-reveal>

      {{-- Artikel Terkait (Memperkuat internal link & menurunkan kedalaman klik) --}}
      @if(!empty($related_posts))
        <section aria-labelledby="fds-related-posts-heading" class="max-w-[1100px] mx-auto px-6 lg:px-12 mt-16 pt-12 border-t border-black/[0.06]">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <h2 id="fds-related-posts-heading" class="text-[26px] sm:text-[32px] font-semibold tracking-[-0.025em] text-[#1d1d1f] leading-[1.16]">
              Artikel Terkait
            </h2>
            <a href="{!! esc_url(home_url('/blog/')) !!}"
               class="group inline-flex items-center gap-1.5 text-[14px] font-semibold text-[#0f808a] hover:text-[#0a555c] transition-colors">
              <span>Lihat Semua Artikel</span>
              <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h12v12"/><path d="M6 18 18 6"/></svg>
            </a>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($related_posts as $rel_post)
              @php
                $rel_title = $fds_post_clean(get_the_title($rel_post->ID));
                $rel_url   = get_permalink($rel_post->ID);
                $rel_date  = get_the_date('j F Y', $rel_post->ID);
                $rel_src   = has_post_thumbnail($rel_post->ID) ? wp_get_attachment_image_src(get_post_thumbnail_id($rel_post->ID), 'medium_large') : false;
                $rel_img   = $rel_src ? (string) $rel_src[0] : '';
                $rel_img_w = $rel_src ? (int) $rel_src[1] : 0;
                $rel_img_h = $rel_src ? (int) $rel_src[2] : 0;
              @endphp
              <article class="group relative flex flex-col">
                <a href="{!! esc_url($rel_url) !!}" class="block rounded-2xl overflow-hidden aspect-[16/10] bg-[#f5f5f7] mb-4">
                  @if($rel_img)
                    <img src="{!! esc_url($rel_img) !!}"
                         alt="{{ $rel_title }}"
                         @if($rel_img_w > 0 && $rel_img_h > 0) width="{{ $rel_img_w }}" height="{{ $rel_img_h }}" @endif
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]" />
                  @else
                    <div class="w-full h-full bg-[#f5f5f7]"></div>
                  @endif
                </a>
                <time datetime="{{ get_the_date('c', $rel_post->ID) }}" class="text-[12.5px] font-medium text-[#5c5e63] mb-1.5">{{ $rel_date }}</time>
                <h3 class="text-[17px] font-semibold tracking-[-0.015em] text-[#1d1d1f] leading-[1.34] mb-3 group-hover:text-[#0f808a] transition-colors">
                  <a href="{!! esc_url($rel_url) !!}" class="focus:outline-none">
                    {{ $rel_title }}
                  </a>
                </h3>
                <a href="{!! esc_url($rel_url) !!}"
                   class="mt-auto inline-flex items-center gap-1.5 text-[13.5px] font-semibold text-[#0f808a] group-hover:text-[#0a555c] transition-colors">
                  <span>Baca Artikel</span>
                  <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h12v12"/><path d="M6 18 18 6"/></svg>
                </a>
              </article>
            @endforeach
          </div>
        </section>
      @endif

    </article>
  @endwhile
</div>

<style>
  .prose p { margin-bottom: 1.5em; color: #374151; }
  .prose h2 { font-family: var(--fds-font-display); font-size: 1.625rem; line-height: 1.24; font-weight: 600; letter-spacing: -0.02em; margin: 2.1em 0 0.75em; color: #1d1d1f; }
  .prose h3 { font-family: var(--fds-font-display); font-size: 1.3125rem; line-height: 1.3; font-weight: 600; letter-spacing: -0.01em; margin: 1.65em 0 0.7em; color: #1d1d1f; }
  .prose a { color: #0f808a; font-weight: 500; text-decoration: none; }
  .prose a:hover { text-decoration: underline; }
  .prose blockquote { border-left: 3px solid #0f808a; padding-left: 1.25rem; color: #424245; font-style: normal; margin: 2em 0; font-size: 1.06em; line-height: 1.68; }
  .prose ul { list-style: disc; padding-left: 1.5em; margin-bottom: 1.5em; color: #374151; }
  .prose ol { list-style: decimal; padding-left: 1.5em; margin-bottom: 1.5em; color: #374151; }
  .prose li { margin-bottom: 0.55em; line-height: 1.72; }
  .prose strong { font-weight: 600; color: #1d1d1f; }
  .prose img { border-radius: 1rem; margin: 2em 0; }
</style>
@endsection
