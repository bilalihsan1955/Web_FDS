{{-- ========================================================== --}}
{{-- 6. BLOG / NEWSROOM ΓÇö Carousel 7 Berita Terbaru             --}}
{{-- ========================================================== --}}
<section id="blog" class="bg-[#f5f5f7] py-24 sm:py-32 overflow-hidden">
  {{-- Header inside 1400px Container --}}
  <x-reveal id="news-header-container" class="max-w-[1400px] mx-auto px-6 lg:px-12 mb-12">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div>
        <p class="text-[13px] font-semibold text-[#0f808a] tracking-wide mb-4">{{ $fds_hp_scrub($hp['blog_badge'] ?? 'Newsroom') }}</p>
        <h2 class="text-[36px] sm:text-[48px] font-semibold tracking-[-0.03em] text-[#1d1d1f] leading-[1.1] max-w-[640px]">
          {{ $fds_hp_scrub($hp['blog_title'] ?? 'Berita & Pembaruan Terkini.') }}
        </h2>
      </div>
      <div class="flex-shrink-0">
        <a href="{!! esc_url(home_url('/blog/')) !!}"
           class="group inline-flex items-center justify-center gap-2 min-h-[44px] bg-[#0f808a] hover:bg-[#0a555c] active:scale-[0.97] text-white text-[14px] font-semibold px-6 py-2.5 rounded-full transition-all duration-150 shadow-sm leading-none">
          <span>{{ $fds_hp_scrub($hp['blog_cta_text'] ?? 'Lihat semua artikel') }}</span>
          <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 6h12v12"/>
            <path d="M6 18 18 6"/>
          </svg>
        </a>
      </div>
    </div>
  </x-reveal>

  {{-- Full Width Carousel Track (Apple Style: Bleeds to Screen Edge, Aligns to 1400px Left Padding) --}}
  @if(!empty($recent_posts))
  <div class="w-full">
    <x-reveal-group :step="55" :modulo="4" data-reveal-carousel="true" id="news-carousel-track"
         class="flex gap-6 overflow-x-auto snap-x snap-proximity pb-6 pt-2 hide-scrollbar w-full news-track-padding">

      @foreach($recent_posts as $post)
        @php
          setup_postdata($post);
          $categories = get_the_category($post->ID);
          $cat_name = !empty($categories) ? $fds_clean($categories[0]->name) : 'Berita';
        @endphp
        <article class="news-carousel-card fds-service-card fds-service-card--light fds-service-card--interactive fds-news-card w-[280px] sm:w-[320px] md:w-[340px] lg:w-[360px] min-h-[420px] sm:min-h-[440px] flex-shrink-0 snap-start bg-white rounded-[1.5rem] overflow-hidden group transition-[transform,border-color] duration-200 flex flex-col justify-between select-none shadow-sm border border-black/[0.04] cursor-pointer">
          <div>
            {{-- Image Box (Clean without covering tags) --}}
            @php
              $n_thumb_id = get_post_thumbnail_id($post->ID);
              $n_alt = $n_thumb_id ? trim($fds_clean(get_post_meta($n_thumb_id, '_wp_attachment_image_alt', true))) : '';
              if ($n_alt === '') {
                  $n_alt = trim($fds_clean(get_the_title($post->ID))) . ' — Newsroom Full Drone Solutions';
              }
            @endphp
            <div class="h-[180px] sm:h-[195px] overflow-hidden relative bg-[#e8e8ed]">
              @if(has_post_thumbnail($post->ID))
                {!! get_the_post_thumbnail($post->ID, 'medium_large', [
                  'class'    => 'w-full h-full object-cover',
                  'sizes'    => '(max-width: 640px) 280px, 360px',
                  'alt'      => $n_alt,
                  'loading'  => 'lazy',
                  'decoding' => 'async',
                ]) !!}
              @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#e8fbfd] to-[#d1f7fa]">
                  <svg class="w-10 h-10 text-[#0f808a]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
              @endif
            </div>

            {{-- Editorial Body --}}
            <div class="p-6 sm:p-7 pb-4">
              {{-- Category & Date Inline Meta --}}
              <div class="flex items-center gap-2 text-[13px] mb-2.5">
                <span class="font-semibold text-[#0f808a]">{{ $cat_name }}</span>
                <span class="text-[#cbd5e1]">&bull;</span>
                <span class="text-[#5c5e63]">{{ get_the_date('d M Y', $post->ID) }}</span>
              </div>

              {{-- Article Title (Primary Stretched Link for Full-Card Click Area) --}}
              <h3 class="text-[18px] sm:text-[19px] font-semibold text-[#1d1d1f] mb-2.5 leading-snug group-hover:text-[#0f808a] transition-colors line-clamp-2 min-h-[48px]">
                <a href="{!! esc_url(get_permalink($post->ID)) !!}" class="fds-stretched-link">{{ $fds_clean(get_the_title($post->ID)) }}</a>
              </h3>

              {{-- Article Excerpt --}}
              <p class="text-[14px] text-[#515154] leading-[1.62] line-clamp-3">
                {{ $fds_clean(wp_strip_all_tags(get_the_excerpt($post->ID))) }}
              </p>
            </div>
          </div>

          {{-- Clean Editorial Read More Action (Visual Cue; Entire Card Is Clickable) --}}
          <div class="px-6 sm:px-7 pb-6 pt-0">
            <span class="fds-card-cta-cue inline-flex items-center gap-1.5 text-[13.5px] font-semibold text-[#0f808a] group-hover:text-[#0a555c] transition-colors leading-none" aria-hidden="true">
              <span class="leading-none">{{ trim($fds_hp_scrub($hp['newsroom_read_more_text'] ?? '')) ?: 'Baca selengkapnya' }}</span>
              <svg class="w-[18px] h-[18px] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 6h12v12"/>
                <path d="M6 18 18 6"/>
              </svg>
            </span>
          </div>
        </article>
      @endforeach
      @php wp_reset_postdata(); @endphp

    </x-reveal-group>
  </div>

  {{-- Bottom Controls (Arrow Buttons Flush to 1400px Right Padding) --}}
  <x-reveal :delay="150" class="max-w-[1400px] mx-auto px-6 lg:px-12">
    <div class="flex items-center justify-end gap-3 mt-6">
      <button id="news-prev-btn" type="button" onclick="scrollNewsCarousel(-1)" aria-label="Sebelumnya"
              class="w-11 h-11 rounded-full bg-white hover:bg-[#ededf0] active:scale-95 flex items-center justify-center text-[#1d1d1f] transition-all disabled:opacity-30 disabled:cursor-not-allowed shadow-sm border border-black/[0.06] cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
      </button>
      <button id="news-next-btn" type="button" onclick="scrollNewsCarousel(1)" aria-label="Berikutnya"
              class="w-11 h-11 rounded-full bg-white hover:bg-[#ededf0] active:scale-95 flex items-center justify-center text-[#1d1d1f] transition-all disabled:opacity-30 disabled:cursor-not-allowed shadow-sm border border-black/[0.06] cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </button>
    </div>
  </x-reveal>
  @else
  <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
    <div class="bg-[#f5f5f7] rounded-[1.5rem] p-12 text-center">
      <p class="text-[17px] text-[#515154]">{{ trim($fds_hp_scrub($hp['newsroom_empty_text'] ?? '')) ?: 'Belum ada artikel yang diterbitkan.' }}</p>
    </div>
  </div>
  @endif
</section>

<style>
  .news-track-padding {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
    scroll-padding-left: 1.5rem;
    scroll-padding-right: 1.5rem;
  }
  @media (min-width: 1024px) {
    .news-track-padding {
      padding-left: max(3rem, calc((100% - 1400px) / 2 + 3rem));
      padding-right: max(3rem, calc((100% - 1400px) / 2 + 3rem));
      scroll-padding-left: max(3rem, calc((100% - 1400px) / 2 + 3rem));
      scroll-padding-right: max(3rem, calc((100% - 1400px) / 2 + 3rem));
    }
  }
</style>
