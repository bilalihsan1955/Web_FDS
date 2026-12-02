{{-- ========================================================== --}}
{{-- 1. HERO ΓÇö Full-Bleed Background Hero Section (Dinamis)    --}}
{{-- ========================================================== --}}
<section id="overview" class="relative w-full h-screen min-h-[100vh] min-h-[100dvh] flex flex-col justify-between overflow-hidden bg-[#070b14] pt-[52px] select-none">
  
  {{-- ΓöÇΓöÇ FULL-BLEED BACKGROUND SLIDER ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ --}}
  <div id="fds-hero-slider" class="absolute inset-0 w-full h-full z-0 overflow-hidden" data-slide-count="{{ count($hero_slides) }}">
    @foreach($hero_slides as $i => $slide)
    <div class="fds-hero-slide absolute inset-0 w-full h-full transition-all duration-1000 ease-out {{ $i === 0 ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-105 pointer-events-none z-0' }}" data-index="{{ $i }}">
      <img
        @if($i === 0)
        src="{!! esc_url(fds_optimized_img_url($slide['url'], 'full')) !!}"
        fetchpriority="high"
        loading="eager"
        decoding="sync"
        data-no-lazy="1"
        class="w-full h-full object-cover object-center no-lazy"
        @else
        src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
        data-slide-src="{!! esc_url(fds_optimized_img_url($slide['url'], 'full')) !!}"
        loading="lazy"
        decoding="async"
        class="w-full h-full object-cover object-center"
        @endif
        width="1920"
        height="1080"
        alt="{{ $fds_clean($slide['alt'] ?: 'Full Drone Solutions') }}"
      >
      {{-- Balanced Cinematic Contrast Overlay (Vibrant Drone BG with High Text Legibility) --}}
      <div class="absolute inset-0 bg-gradient-to-b from-[#070b14]/70 via-[#070b14]/35 to-[#070b14]/80 z-10 pointer-events-none"></div>
    </div>
    @endforeach
  </div>

  {{-- ΓöÇΓöÇ FOREGROUND CONTENT (CENTER STAGE) ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ --}}
  <div class="relative z-20 max-w-[1400px] w-full mx-auto px-6 lg:px-12 flex-1 flex flex-col justify-center items-center text-center py-6 sm:py-10 my-auto">
    
    @if(!empty($hp['hero_badge']))
    <div class="inline-flex items-center bg-white/15 hover:bg-white/25 text-white backdrop-blur-md border border-white/30 px-4 py-1.5 rounded-full text-[13px] sm:text-[14px] font-medium tracking-wide shadow-sm mb-6 transition-all fds-hero-entrance fds-hero-delay-1">
      <span>{{ $fds_hp_scrub($hp['hero_badge'] ?? 'Produsen Drone Pertanian & UAV Indonesia') }}</span>
    </div>
    @endif

    <h1 class="text-[46px] sm:text-[64px] lg:text-[80px] xl:text-[88px] font-semibold tracking-[-0.025em] text-white leading-[1.04] max-w-[960px] mx-auto drop-shadow-[0_2px_6px_rgba(0,0,0,0.45)] fds-hero-entrance fds-hero-delay-2">
      {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_hp_scrub($hp['hero_title'] ?? "Solusi Drone Pertanian &\nIndustrial Indonesia.")))) !!}
    </h1>

    <p class="mt-6 text-[18px] sm:text-[21px] lg:text-[23px] text-white/95 font-normal max-w-[700px] mx-auto leading-[1.6] drop-shadow-[0_1px_4px_rgba(0,0,0,0.4)] fds-hero-entrance fds-hero-delay-3">
      {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_hp_scrub($hp['hero_desc'] ?? 'Produsen UAV dengan manajemen mutu ISO 9001:2015, serta sertifikasi produk TKDN 60,74% (seri FERTO) dan SNI 9199:2023 (FERTO 15 & FERTO 22). Solusi drone pertanian sprayer, pemetaan LiDAR, dan inspeksi industri.')))) !!}
    </p>

    <div class="mt-9 flex items-center justify-center gap-4 flex-wrap fds-hero-entrance fds-hero-delay-4">
      <a href="{!! esc_url($hp['hero_cta1_url'] ?? '#solusi') !!}" 
         class="group inline-flex items-center justify-center gap-2.5 min-h-[48px] bg-[#0f808a] hover:bg-[#0a555c] active:scale-[0.97] text-white text-[15px] sm:text-[16px] font-semibold px-8 py-4 rounded-full transition-all duration-200 leading-none shadow-lg shadow-black/25 hover:shadow-xl hover:shadow-black/35 hover:-translate-y-0.5">
        <span>{{ $fds_hp_scrub($hp['hero_cta1_text'] ?? 'Jelajahi Solusi Kami') }}</span>
        <svg class="w-[18px] h-[18px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M6 6h12v12"/>
          <path d="M6 18 18 6"/>
        </svg>
      </a>
      <a href="{!! esc_url($hp['hero_cta2_url'] ?? '#kontak') !!}" 
         class="group inline-flex items-center justify-center min-h-[48px] bg-white/15 hover:bg-white/25 active:scale-[0.97] text-white backdrop-blur-md border border-white/30 text-[15px] sm:text-[16px] font-medium px-8 py-4 rounded-full transition-all duration-200 gap-2.5 leading-none hover:-translate-y-0.5 shadow-lg">
        <span>{{ $fds_hp_scrub($hp['hero_cta2_text'] ?? 'Konsultasi Enterprise') }}</span>
        <svg class="w-[18px] h-[18px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M6 6h12v12"/>
          <path d="M6 18 18 6"/>
        </svg>
      </a>
    </div>

  </div>

  {{-- ΓöÇΓöÇ BOTTOM SLIDER NAVIGATION BAR ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ --}}
  <div class="relative z-20 w-full border-t border-white/10 bg-black/25 backdrop-blur-md py-3 sm:py-3.5">
    <div class="max-w-[1400px] mx-auto px-6 lg:px-12 flex items-center justify-end">
      
      {{-- Hidden Caption Anchor (Preserves JS Compatibility Without Displaying Text) --}}
      <div id="fds-hero-slide-caption" class="hidden" aria-hidden="true"></div>

      {{-- High-Noticeability UX Controls (Right-Corner Aligned Like Before) --}}
      @if(count($hero_slides) > 1)
      <div class="flex items-center gap-4 sm:gap-5">
        
        {{-- Dot Indicators --}}
        <div class="flex items-center gap-1">
          @foreach($hero_slides as $i => $slide)
          <button type="button" class="fds-slider-dot min-w-[24px] min-h-[24px] px-1 flex items-center justify-center cursor-pointer" data-dot-index="{{ $i }}" aria-label="Slide {{ $i + 1 }}">
            <span class="fds-slider-dot-pill block h-2 sm:h-2.5 rounded-full transition-all duration-300 {{ $i === 0 ? 'w-8 sm:w-10 bg-[#0f808a] shadow-[0_0_12px_rgba(15,128,138,0.85)]' : 'w-2 sm:w-2.5 bg-white/45 hover:bg-white/80' }}"></span>
          </button>
          @endforeach
        </div>

        {{-- Arrows --}}
        <div class="flex items-center gap-2">
          <button type="button" id="fds-slider-prev" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/15 hover:bg-[#0f808a] active:scale-95 text-white flex items-center justify-center border border-white/25 hover:border-[#0f808a] backdrop-blur-md transition-all duration-200 cursor-pointer shadow-md group" aria-label="Slide Sebelumnya">
            <svg class="w-4.5 h-4.5 transition-transform group-hover:-translate-x-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
          </button>
          <button type="button" id="fds-slider-next" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/15 hover:bg-[#0f808a] active:scale-95 text-white flex items-center justify-center border border-white/25 hover:border-[#0f808a] backdrop-blur-md transition-all duration-200 cursor-pointer shadow-md group" aria-label="Slide Selanjutnya">
            <svg class="w-4.5 h-4.5 transition-transform group-hover:translate-x-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
          </button>
        </div>

      </div>
      @endif

    </div>
  </div>

  @if(count($hero_slides) > 1)
  <script>
    (function() {
      const slider = document.getElementById('fds-hero-slider');
      if (!slider) return;
      
      const slides = slider.querySelectorAll('.fds-hero-slide');
      const dots = document.querySelectorAll('.fds-slider-dot');
      const prevBtn = document.getElementById('fds-slider-prev');
      const nextBtn = document.getElementById('fds-slider-next');
      const captionEl = document.getElementById('fds-hero-slide-caption');
      
      const slideTitles = @json(array_column($hero_slides, 'title'));
      const total = slides.length;
      let current = 0;
      let timer = null;
      const interval = 6000; // 6 detik per slide

      function hydrateSlideImage(idx) {
        const s = slides[idx];
        if (!s) return;
        const img = s.querySelector('img[data-slide-src]');
        if (img) {
          const url = img.getAttribute('data-slide-src');
          if (url) {
            img.src = url;
            img.removeAttribute('data-slide-src');
          }
        }
      }

      function showSlide(index) {
        if (index < 0) index = total - 1;
        if (index >= total) index = 0;
        current = index;

        hydrateSlideImage(current);
        hydrateSlideImage((current + 1) % total);

        slides.forEach((slide, i) => {
          if (i === current) {
            slide.classList.remove('opacity-0', 'scale-105', 'pointer-events-none', 'z-0');
            slide.classList.add('opacity-100', 'scale-100', 'z-10');
          } else {
            slide.classList.remove('opacity-100', 'scale-100', 'z-10');
            slide.classList.add('opacity-0', 'scale-105', 'pointer-events-none', 'z-0');
          }
        });

        dots.forEach((dot, i) => {
          const pill = dot.querySelector('.fds-slider-dot-pill') || dot;
          if (i === current) {
            pill.classList.remove('w-2', 'sm:w-2.5', 'bg-white/45');
            pill.classList.add('w-8', 'sm:w-10', 'bg-[#0f808a]', 'shadow-[0_0_12px_rgba(15,128,138,0.85)]');
          } else {
            pill.classList.remove('w-8', 'sm:w-10', 'bg-[#0f808a]', 'shadow-[0_0_12px_rgba(15,128,138,0.85)]');
            pill.classList.add('w-2', 'sm:w-2.5', 'bg-white/45');
          }
        });

        if (captionEl && slideTitles[current]) {
          captionEl.textContent = slideTitles[current] || '';
        }
      }

      function nextSlide() {
        showSlide(current + 1);
      }

      function prevSlide() {
        showSlide(current - 1);
      }

      function startAutoPlay() {
        stopAutoPlay();
        timer = setInterval(nextSlide, interval);
      }

      function stopAutoPlay() {
        if (timer) clearInterval(timer);
      }

      if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); startAutoPlay(); });
      if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); startAutoPlay(); });

      dots.forEach(dot => {
        dot.addEventListener('click', (e) => {
          const idx = parseInt(e.currentTarget.getAttribute('data-dot-index'), 10);
          showSlide(idx);
          startAutoPlay();
        });
      });

      // Pause on mouse hover over overview section
      const overview = document.getElementById('overview');
      if (overview) {
        overview.addEventListener('mouseenter', stopAutoPlay);
        overview.addEventListener('mouseleave', startAutoPlay);
      }

      // Touch swipe support on mobile
      let touchStartX = 0;
      let touchEndX = 0;
      if (overview) {
        overview.addEventListener('touchstart', (e) => {
          touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        overview.addEventListener('touchend', (e) => {
          touchEndX = e.changedTouches[0].screenX;
          if (touchStartX - touchEndX > 50) {
            nextSlide();
            startAutoPlay();
          } else if (touchEndX - touchStartX > 50) {
            prevSlide();
            startAutoPlay();
          }
        }, { passive: true });
      }

      // Start autoplay if user has not requested reduced motion
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
      if (!prefersReducedMotion || !prefersReducedMotion.matches) {
        startAutoPlay();
      }
    })();
  </script>
  @endif
</section>
