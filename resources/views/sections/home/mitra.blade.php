{{-- ========================================================== --}}
{{-- 2. MITRA ΓÇö Infinite marquee scroll                        --}}
{{-- ========================================================== --}}
@if(!empty($mitra_with_logo))
<section class="bg-white py-14 overflow-hidden">
  <div class="text-center mb-10" data-aos="fade-up">
    <p class="text-[13.5px] font-semibold text-[#5c5e63] tracking-wide">
      {{ $fds_clean($mitra_title) }}
    </p>
  </div>

  {{-- Marquee track --}}
  <div class="relative">
    {{-- Fade mask kiri & kanan --}}
    <div class="absolute left-0 top-0 bottom-0 w-32 z-10 pointer-events-none"
         style="background: linear-gradient(to right, white 0%, transparent 100%);"></div>
    <div class="absolute right-0 top-0 bottom-0 w-32 z-10 pointer-events-none"
         style="background: linear-gradient(to left, white 0%, transparent 100%);"></div>

    {{-- Scroll track --}}
    <div class="flex" style="animation: fds-marquee 35s linear infinite;">
      @foreach($mitra_with_logo as $mitra)
        @php
          $logo = get_the_post_thumbnail_url($mitra->ID, 'medium');
          $m_inst = function_exists('fds_resolve_mitra_alt')
              ? fds_resolve_mitra_alt((int) $mitra->ID, (string) $logo)
              : (trim($fds_clean($mitra->post_title)) ?: 'Mitra Full Drone Solutions');
          $m_alt = $m_inst . ' — Mitra Full Drone Solutions';
        @endphp
        <div class="flex-shrink-0 flex items-center justify-center px-10">
          <img src="{!! esc_url($logo) !!}"
               alt="{{ $m_alt }}"
               width="180"
               height="96"
               loading="lazy"
               decoding="async"
               class="h-24 w-auto object-contain"
               title="{{ $m_inst }}">
        </div>
      @endforeach
      @foreach($mitra_with_logo as $mitra)
        @php
          $logo = get_the_post_thumbnail_url($mitra->ID, 'medium');
          $m_inst = function_exists('fds_resolve_mitra_alt')
              ? fds_resolve_mitra_alt((int) $mitra->ID, (string) $logo)
              : (trim($fds_clean($mitra->post_title)) ?: 'Mitra Full Drone Solutions');
          $m_alt = $m_inst . ' — Mitra Full Drone Solutions';
        @endphp
        <div class="flex-shrink-0 flex items-center justify-center px-10" aria-hidden="true">
          <img src="{!! esc_url($logo) !!}" alt="{{ $m_alt }}" width="180" height="96" loading="lazy" decoding="async" class="h-24 w-auto object-contain">
        </div>
      @endforeach
    </div>
  </div>

  <style>
    @keyframes fds-marquee {
      0%   { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    @media (prefers-reduced-motion: reduce) {
      [style*="fds-marquee"] { animation: none; }
    }
  </style>
</section>
@endif
