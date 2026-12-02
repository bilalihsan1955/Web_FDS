    {{-- Font di-host sendiri (@font-face di resources/css/app.css). Subset latin di-preload agar teks langsung tampil dengan font akhir. --}}
    @foreach($fds_font_preloads as $fds_font_url)
    <link rel="preload" href="{!! esc_url($fds_font_url) !!}" as="font" type="font/woff2" crossorigin>
    @endforeach

    {{-- Prioritas utama: Muat stylesheet aplikasi seawal mungkin sebelum wp_head (dikunci dengan data-no-optimize agar tidak di-404-kan oleh LiteSpeed Combine) --}}
    {!! str_replace(['<link ', '<script '], ['<link data-no-optimize="1" data-no-minify="1" ', '<script data-no-optimize="1" data-no-minify="1" '], \Illuminate\Support\Facades\Vite::withEntryPoints(['resources/css/app.css', 'resources/js/app.js'])->toHtml()) !!}

    {{-- Preload gambar LCP halaman aktif (data dari App\View\Composers\LayoutHead). --}}
    {{-- URL preload WAJIB sama dengan src/srcset gambar hero di template, kalau tidak browser mengunduh dua gambar --}}
    @if($lcp_preload)
      <link rel="preload" as="image" href="{!! esc_url($lcp_preload['href']) !!}" @if($lcp_preload['srcset'] !== '') imagesrcset="{{ $lcp_preload['srcset'] }}" imagesizes="{{ $lcp_preload['sizes'] }}" @endif fetchpriority="high">
    @endif

    <style>
      *, *::before, *::after { box-sizing: border-box; }
      :root {
        --fds-scrollbar-thumb: #86868b;
        --fds-scrollbar-track: #f5f5f7;
        scrollbar-color: var(--fds-scrollbar-thumb) var(--fds-scrollbar-track);
        scrollbar-width: thin;
      }
      @supports not (scrollbar-color: auto) {
        :root { scrollbar-width: auto; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--fds-scrollbar-track); }
        ::-webkit-scrollbar-thumb { background: var(--fds-scrollbar-thumb); border-radius: 3px; }
      }
      html:not(.lenis) { scroll-behavior: smooth; }
      body {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        -webkit-font-smoothing: antialiased;
        background-color: #f5f5f7;
        color: #1d1d1f;
        margin: 0;
        padding: 0;
      }
      h1, h2, h3, h4 {
        font-family: 'Archivo', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      }

      /* Anti-FOUC & Anti-SVG Blowout: Mencegah icon membesar raksasa sebelum CSS selesai di-parse */
      svg {
        display: inline-block;
        vertical-align: middle;
        overflow: hidden;
      }
      header svg, nav svg, .site-header svg, button svg, a svg {
        max-width: 24px;
        max-height: 24px;
      }
      svg:not([class*="w-full"]):not([class*="w-["]):not([width]) {
        max-width: 28px;
        max-height: 28px;
      }

      /* Anti-flicker perpindahan halaman (MPA): jaga navbar tetap stabil & tidak berkedip saat pindah rute */
      @view-transition {
        navigation: auto;
      }
      #site-header {
        min-height: 52px;
        background-color: #ffffff;
        view-transition-name: fds-site-header;
      }
      ::view-transition-group(fds-site-header) {
        z-index: 9999;
      }
      ::view-transition-old(fds-site-header),
      ::view-transition-new(fds-site-header) {
        animation: none;
        mix-blend-mode: normal;
      }
      ::view-transition-group(root) {
        animation-duration: 120ms;
      }
      @media (prefers-reduced-motion: reduce) {
        ::view-transition-group(*),
        ::view-transition-old(*),
        ::view-transition-new(*) {
          animation: none !important;
        }
      }

      /* WP Admin Bar compensation */
      .admin-bar #site-header { top: 32px; }
      @media screen and (max-width: 782px) {
        .admin-bar #site-header { top: 46px; }
        #wpadminbar { position: fixed !important; }
      }
    </style>

    @if(!empty($nb_brand_head['favicon_url']))
    <link rel="icon" href="{!! esc_url($nb_brand_head['favicon_url']) !!}">
    <link rel="apple-touch-icon" href="{!! esc_url($nb_brand_head['favicon_url']) !!}">
    @endif
    @if(($nb_brand_head['display_mode'] ?? 'both') !== 'text_only' && !empty($nb_brand_head['logo_url']))
    <link rel="preload" as="image" href="{!! esc_url($nb_brand_head['logo_url']) !!}" fetchpriority="high">
    @endif

    @php
      if (function_exists('App\fds_render_seo_meta_tags')) {
        \App\fds_render_seo_meta_tags();
      }
      if (function_exists('App\fds_render_schema_jsonld')) {
        \App\fds_render_schema_jsonld();
      }
    @endphp
