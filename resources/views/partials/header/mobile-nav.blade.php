        <!-- Mobile nav — 100% Dinamis dari WordPress -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white/95 backdrop-blur-2xl border-t border-black/[0.06] py-6 px-6 max-h-[85vh] overflow-y-auto">
          <nav aria-label="Navigasi seluler" class="flex flex-col gap-3 text-[16px] font-medium text-[#1d1d1f]">
            <a href="{!! esc_url(home_url('/')) !!}" class="mobile-nav-link min-h-[44px] flex items-center border-b border-[#f5f5f7] {{ $is_active_home ? 'text-[#0f808a] font-semibold' : '' }}">{{ $nb_home_label }}</a>

            <details class="border-b border-[#f5f5f7]" {{ $is_active_produk ? 'open' : '' }}>
              <summary class="min-h-[44px] py-2 cursor-pointer list-none flex items-center justify-between font-semibold {{ $is_active_produk ? 'text-[#0f808a]' : '' }}">{{ $nb_mob_prod_t }}
                <svg class="w-4 h-4 {{ $is_active_produk ? 'text-[#0f808a]' : 'text-[#6e6e73]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
              </summary>
              <div class="pl-3 pb-3 mt-1 flex flex-col gap-1 text-[14px] text-[#515154]">
                <a href="{!! esc_url(home_url('/produk/')) !!}" class="mobile-nav-link min-h-[44px] flex items-center font-semibold text-[#0a555c]">
                  {{ $nb_mob_prod_all }}
                </a>
                @foreach($menu_groups as $cdata)
                  @if(!empty($cdata['drones']))
                    <p class="text-[12px] font-semibold text-[#6e6e73] mt-2">{{ $fds_nav_clean((string) $cdata['name']) }}</p>
                    @foreach($cdata['drones'] as $d)
                      @php
                        $is_this_drone = is_single($d['id']) || (is_singular('drone') && get_the_ID() === $d['id']);
                      @endphp
                      <a href="{!! esc_url($d['url']) !!}" class="mobile-nav-link min-h-[44px] flex items-center justify-between {{ $is_this_drone ? 'text-[#0f808a] font-semibold' : '' }}">
                        <span>{{ $fds_nav_clean((string) $d['name']) }}</span>
                        @if($d['badge'])
                        <span class="text-[11px] font-semibold text-[#0a555c]">{{ $fds_nav_clean((string) $d['badge']) }}</span>
                        @endif
                      </a>
                    @endforeach
                  @endif
                @endforeach
                <a href="{!! esc_url($compare_href) !!}" class="mobile-nav-link min-h-[44px] mt-2 border-t border-black/[0.06] text-[#0a555c] font-semibold flex items-center justify-between group {{ is_page('bandingkan') ? 'bg-[#0f808a]/10 px-2.5 rounded-lg' : '' }}">
                  <span>{{ $nb_mob_compare }}</span>
                  <svg class="w-4 h-4 text-[#0a555c] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 6h12v12"/>
                    <path d="M6 18 18 6"/>
                  </svg>
                </a>
              </div>
            </details>

            <details class="border-b border-[#f5f5f7]" {{ $is_active_layanan ? 'open' : '' }}>
              <summary class="min-h-[44px] py-2 cursor-pointer list-none flex items-center justify-between font-semibold {{ $is_active_layanan ? 'text-[#0f808a]' : '' }}">{{ $nb_mob_layanan_t }}
                <svg class="w-4 h-4 {{ $is_active_layanan ? 'text-[#0f808a]' : 'text-[#6e6e73]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
              </summary>
              <div class="pl-3 pb-3 mt-1 flex flex-col gap-1 text-[14px] text-[#515154]">
                <a href="{!! esc_url(home_url('/layanan/')) !!}" class="mobile-nav-link min-h-[44px] flex items-center font-semibold text-[#0a555c]">
                  {{ $fds_nav_clean((string) ($menu_ui['footer_hub_link_text'] ?? 'Semua Layanan UAV (Hub)')) }}
                </a>
                <p class="text-[12px] font-semibold text-[#6e6e73] mt-1">{{ $fds_nav_clean((string) ($menu_ui['menu_industries_heading'] ?? 'Solusi Industri (6 Sektor)')) }}</p>
                @foreach($menu_sectors as $sec)
                  <a href="{!! esc_url($sec['url']) !!}" class="mobile-nav-link min-h-[44px] flex items-center">
                    {{ $fds_nav_clean((string) $sec['card_title']) }}
                  </a>
                @endforeach
                <p class="text-[12px] font-semibold text-[#6e6e73] mt-2">{{ $fds_nav_clean((string) ($menu_ui['menu_categories_heading'] ?? 'Layanan Spesialis & Pelatihan')) }}</p>
                @foreach($menu_categories as $cat)
                  <a href="{!! esc_url($cat['url']) !!}" class="mobile-nav-link min-h-[44px] flex items-center">
                    {{ $fds_nav_clean((string) $cat['short_title']) }}
                  </a>
                @endforeach
              </div>
            </details>
            <a href="{!! esc_url(home_url('/tentang-kami/')) !!}" class="mobile-nav-link min-h-[44px] flex items-center border-b border-[#f5f5f7] {{ $is_active_about ? 'text-[#0f808a] font-semibold' : '' }}">{{ $nb_about_label }}</a>
            <a href="{!! esc_url(home_url('/blog/')) !!}" class="mobile-nav-link min-h-[44px] flex items-center border-b border-[#f5f5f7] {{ $is_active_blog ? 'text-[#0f808a] font-semibold' : '' }}">{{ $nb_blog_label }}</a>
            <a href="{!! esc_url(home_url('/kontak/')) !!}" class="mobile-nav-link min-h-[44px] flex items-center {{ $is_active_kontak ? 'text-[#0f808a] font-semibold' : 'text-[#1d1d1f]' }}">{{ $nb_kontak_label }}</a>
          </nav>
        </div>
