{{-- ========================================================== --}}
{{-- 5. PRODUCT LINEUP ΓÇö Header Dinamis, List dari CPT Drone   --}}
{{-- ========================================================== --}}
<section id="produk" class="bg-white py-24 sm:py-32">
  <div class="max-w-[1400px] mx-auto px-6 lg:px-12">

    <x-reveal class="mb-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div>
        <p class="text-[13px] font-semibold text-[#0f808a] tracking-wide mb-4">{{ $fds_hp_scrub($hp['produk_badge'] ?? 'Lini Produk Drone') }}</p>
        <h2 class="text-[36px] sm:text-[48px] font-semibold tracking-[-0.03em] text-[#1d1d1f] leading-[1.1]">
          {{ $fds_hp_scrub($hp['produk_title'] ?? 'Teknologi UAV Rekayasa Indonesia.') }}
        </h2>
        <p class="mt-4 text-[18px] text-[#515154] max-w-[580px] leading-relaxed">
          {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_hp_scrub($hp['produk_desc'] ?? 'TKDN + BMP 60,74% pada seri FERTO, SNI 9199:2023 untuk FERTO 15 & 22, software FDS Station Bahasa Indonesia, dan garansi purna jual resmi.')))) !!}
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
        <a href="{!! esc_url(home_url('/bandingkan/')) !!}"
           class="group inline-flex items-center justify-center gap-2 min-h-[44px] bg-[#f5f5f7] hover:bg-black/[0.06] active:scale-[0.97] text-[#1d1d1f] text-[14px] font-semibold px-6 py-2.5 rounded-full border border-black/[0.08] transition-all duration-150 leading-none">
          <span>{{ $hp_compare_text }}</span>
          <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 6h12v12"/>
            <path d="M6 18 18 6"/>
          </svg>
        </a>
        <a href="{!! esc_url(home_url('/produk/')) !!}"
           class="group inline-flex items-center justify-center gap-2 min-h-[44px] bg-[#0f808a] hover:bg-[#0a555c] active:scale-[0.97] text-white text-[14px] font-semibold px-6 py-2.5 rounded-full transition-all duration-150 shadow-sm leading-none">
          <span>{{ $hp_catalog_text }}</span>
          <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 6h12v12"/>
            <path d="M6 18 18 6"/>
          </svg>
        </a>
      </div>
    </x-reveal>


    {{-- Category filter tabs (Dinamis dari WordPress) --}}
    <div class="flex flex-wrap gap-2 mb-10" id="drone-cat-tabs" data-aos="fade-up" data-aos-delay="100">
      @foreach($categories as $cat)
      <button
        type="button"
        data-cat="{{ strip_tags($cat) }}"
        data-all="{{ $loop->first ? '1' : '0' }}"
        onclick="filterDrones(this)"
        class="drone-tab {{ $loop->first ? 'active' : '' }}">
        {{ $cat }}
      </button>
      @endforeach
    </div>

    {{-- Product rows (Horizontal list layout original di beranda) --}}
    <x-reveal-group :step="50" class="space-y-0 border-t border-black/[0.06]" id="drone-list">

      @foreach($products as $p)
      <div class="drone-row border-b border-black/[0.06]" data-cat="{{ $p['cat'] }}">
        <div class="relative fds-focus-row grid grid-cols-12 gap-4 py-6 items-center group hover:bg-[#f5f5f7] rounded-2xl px-4 -mx-4 transition-colors duration-150 cursor-pointer">

          {{-- Icon --}}
          <div class="col-span-1 hidden sm:flex">
            <div class="w-11 h-11 bg-[#f5f5f7] rounded-xl flex items-center justify-center group-hover:bg-white transition-colors flex-shrink-0">
              @if(!empty($p['is_payload']))
                <svg class="w-6 h-6 text-[#0f808a]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 8a2 2 0 0 1 2-2h2.2a1.5 1.5 0 0 0 1.25-.67l.6-.9A1.5 1.5 0 0 1 10.3 3.75h3.4a1.5 1.5 0 0 1 1.25.68l.6.9A1.5 1.5 0 0 0 16.8 6H19a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8Z"/>
                  <circle cx="12" cy="12.5" r="3.25" stroke-width="1.6"/>
                </svg>
              @elseif(!empty($global_drone_icon))
                <div class="w-[26px] h-[26px] bg-[#0f808a] group-hover:bg-[#0a555c] transition-colors flex-shrink-0"
                     style="-webkit-mask-image: url('{!! esc_url($global_drone_icon) !!}'); mask-image: url('{!! esc_url($global_drone_icon) !!}'); -webkit-mask-size: contain; mask-size: contain; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat; -webkit-mask-position: center; mask-position: center;"
                     aria-hidden="true"></div>
              @else
                <svg class="w-6 h-6 text-[#0f808a]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
              @endif
            </div>
          </div>

          {{-- Name + category --}}
          <div class="col-span-7 sm:col-span-3">
            <div class="flex flex-wrap items-center gap-2 mb-1">
              <p class="text-[12.5px] font-semibold text-[#5c5e63] tracking-wide">{{ $p['cat'] }}</p>
              <span class="text-[12px] font-semibold text-[#0a555c] bg-[#0f808a]/10 px-2.5 py-0.5 rounded-full">{{ $p['badge'] }}</span>
            </div>
            <h3 class="text-[20px] font-semibold text-[#1d1d1f] tracking-[-0.015em]">{{ $p['name'] }}</h3>
          </div>

          {{-- Description --}}
          <div class="hidden md:block col-span-4">
            <p class="text-[15px] text-[#424245] leading-[1.65]">{{ $p['desc'] }}</p>
          </div>

          {{-- Specs + CTA --}}
          <div class="col-span-5 sm:col-span-4 flex flex-col sm:flex-row items-end sm:items-center justify-end gap-3 sm:gap-6">
            <p class="hidden lg:block text-[13.5px] text-[#5c5e63] font-medium leading-[1.6]">{{ $p['specs'] }}</p>
            <a href="{!! esc_url($p['url']) !!}"
               aria-label="{{ $hp_row_detail_text }} {{ strip_tags($p['name']) }}"
               class="fds-stretched-link text-[13.5px] font-semibold text-[#0f808a] hover:underline whitespace-nowrap inline-flex items-center gap-1.5 py-1.5 leading-none group">
              <span>{{ $hp_row_detail_text }}</span>
              <svg class="w-[18px] h-[18px] transition-transform duration-150 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 6h12v12"/>
                <path d="M6 18 18 6"/>
              </svg>
            </a>
          </div>

        </div>
      </div>
      @endforeach

      {{-- Empty state untuk kategori yang belum ada produk --}}
      <div id="drone-empty" class="hidden py-16 text-center border-b border-black/[0.06]">
        <p class="text-[15px] text-[#515154]">{{ $hp_prod_empty_text }}</p>
        <a href="{!! esc_url(home_url('/kontak/#hubungi-form')) !!}" class="mt-4 inline-flex items-center gap-1.5 text-[14px] font-semibold text-[#0f808a] hover:underline group">
          <span>{{ $hp_prod_empty_cta }}</span>
          <svg class="w-[18px] h-[18px] transition-transform duration-150 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 6h12v12"/>
            <path d="M6 18 18 6"/>
          </svg>
        </a>
      </div>

    </x-reveal-group>

    {{-- USP strip (Dinamis & Adaptif: Otomatis Sembunyi Jika Dikosongkan) --}}

    @if($total_usp_stats > 0)
    <x-reveal-group :step="100" class="mt-14 grid grid-cols-2 {{ $total_usp_stats === 1 ? 'md:grid-cols-1 max-w-sm mx-auto' : ($total_usp_stats === 2 ? 'md:grid-cols-2 max-w-2xl mx-auto' : ($total_usp_stats === 3 ? 'md:grid-cols-3 max-w-4xl mx-auto' : 'md:grid-cols-4')) }} gap-6">
      @foreach($usp_stats_list as $ust)
      <div class="text-center">
        @if(!empty($ust['num']))
        <p class="font-display tabular-nums text-[32px] font-semibold text-[#1d1d1f] tracking-[-0.03em]">{{ $ust['num'] }}</p>
        @endif
        @if(!empty($ust['lbl']))
        <p class="text-[13.5px] text-[#5c5e63] mt-1.5 font-medium">{{ $ust['lbl'] }}</p>
        @endif
      </div>
      @endforeach
    </x-reveal-group>
    @endif

  </div>
</section>
