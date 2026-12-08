<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @inline('partials.head.assets')

    <?php do_action('get_header'); ?>
    <?php wp_head(); ?>
  </head>

  <body <?php body_class('bg-[#f5f5f7] text-[#1d1d1f] antialiased'); ?>>
    <?php wp_body_open(); ?>

    <div id="app">
      <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-white focus:text-black focus:rounded-lg focus:shadow-lg" href="#main">
        {{ $nb_skip_label }}
      </a>

      @inline('partials.header.site-header')

      <!-- Dropdown overlay -->
      <div id="layanan-overlay"
           style="position:fixed; top:52px; left:0; right:0; bottom:0; z-index:9998;
                  background:rgba(0,0,0,0.25); backdrop-filter:blur(16px); -webkit-backdrop-filter:blur(16px);
                  opacity:0; pointer-events:none; transition:opacity 0.22s ease;"
           aria-hidden="true">
      </div>

      <!-- MAIN CONTENT -->
      <main id="main" tabindex="-1">
        @yield('content')
      </main>

      @inline('partials.footer.site-footer')
    </div>

    <dialog id="fds-lightbox-dialog" class="fds-lightbox" closedby="any" aria-labelledby="fds-lightbox-caption">
      <div class="fds-lightbox-bar">
        <p id="fds-lightbox-caption" style="margin:0;font-size:0.9375rem;font-weight:500;"></p>
        <div class="fds-lightbox-controls">
          <button id="fds-lightbox-prev" type="button" class="fds-lightbox-btn" aria-label="Foto sebelumnya">←</button>
          <button id="fds-lightbox-next" type="button" class="fds-lightbox-btn" aria-label="Foto berikutnya">→</button>
          <form method="dialog" style="margin:0;">
            <button type="submit" class="fds-lightbox-btn" autofocus aria-label="Tutup galeri">×</button>
          </form>
        </div>
      </div>
      <div class="fds-lightbox-stage">
        <img id="fds-lightbox-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" width="1200" height="750" decoding="async">
      </div>
    </dialog>

    @if($fds_chatbot)
      @inline('partials.chatbot')
    @endif

    <?php do_action('get_footer'); ?>
    <?php wp_footer(); ?>
  </body>
</html>
