        <!-- ===================================================== -->
        <!-- UNIFIED MEGA MENU DRAWER — Apple-Style Editorial Layout  -->
        <!-- ===================================================== -->
        <div id="mega-menu-drawer"
             inert
             class="absolute top-full inset-x-0 bg-white/95 backdrop-blur-2xl border-b border-black/[0.08] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.08)] max-h-[calc(100vh-56px)] overflow-y-auto"
             style="opacity:0; transform:translateY(-6px); pointer-events:none; transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1), transform 0.22s cubic-bezier(0.16, 1, 0.3, 1); will-change: opacity, transform;">
          <div class="max-w-[1400px] mx-auto px-6 lg:px-12 py-10">

            <!-- 1. PANE PRODUK (100% Dinamis dari Taksonomi WordPress) -->
            <div id="mega-pane-produk" class="mega-pane transition-opacity duration-150 opacity-100">

              <div class="grid grid-cols-12 gap-10">
                
                <!-- Kolom 1 & 2: kategori utama (atas) + kategori kedua (bawah) (Col 6) -->
                <div class="col-span-6 border-r border-black/[0.06] pr-10">
                  
                  @if($primary_group)
                  <div>
                    <div class="mb-3 flex items-center justify-between">
                      <a href="{!! esc_url($primary_group['term_url']) !!}" class="text-[12.5px] font-semibold text-[#5c5e63] hover:text-[#0f808a] transition-colors">
                        {{ $fds_nav_clean((string) $primary_group['name']) }} @if(!empty($primary_group['is_ferto'])){{ $fds_nav_clean((string) ($nb_brand['menu_prod_ferto_suffix'] ?? '(Seri FERTO)')) }}@endif
                      </a>
                      @if($primary_group['remaining'] > 0)
                      <a href="{!! esc_url($primary_group['term_url']) !!}" class="text-[12px] font-semibold text-[#0f808a] hover:underline inline-flex items-center gap-1 group leading-none">
                        <span>{{ $nb_more_text((int) $primary_group['remaining']) }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <path d="M6 6h12v12"/>
                          <path d="M6 18 18 6"/>
                        </svg>
                      </a>
                      @endif
                    </div>

                    @if(!empty($primary_group['shown']))
                    <div class="grid grid-cols-2 gap-x-8 gap-y-3">
                      @foreach($primary_group['shown'] as $item)
                      <a href="{!! esc_url($item['url']) !!}" class="group py-0.5 block transition-colors">
                        <div class="text-[15px] font-semibold text-[#1d1d1f] group-hover:text-[#0f808a] transition-colors leading-tight">
                          {{ $fds_nav_clean((string) $item['name']) }}
                        </div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">
                          {{ $fds_nav_clean((string) ($item['spec'] ?: $item['desc'])) }}
                        </div>
                      </a>
                      @endforeach
                    </div>
                    @else
                    <p class="text-[13px] text-[#5c5e63]">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_empty_label'] ?? 'Belum ada drone pada kategori ini.')) }}</p>
                    @endif
                  </div>
                  @endif

                  @if($secondary_group && !empty($secondary_group['shown']))
                  <div class="pt-4 mt-4 border-t border-black/[0.06]">
                    <div class="mb-3 flex items-center justify-between">
                      <a href="{!! esc_url($secondary_group['term_url']) !!}" class="text-[12.5px] font-semibold text-[#5c5e63] hover:text-[#0f808a] transition-colors">
                        {{ $fds_nav_clean((string) $secondary_group['name']) }} @if(!empty($secondary_group['is_ferto'])){{ $fds_nav_clean((string) ($nb_brand['menu_prod_ferto_suffix'] ?? '(Seri FERTO)')) }}@endif
                      </a>
                      @if($secondary_group['remaining'] > 0)
                      <a href="{!! esc_url($secondary_group['term_url']) !!}" class="text-[12px] font-semibold text-[#0f808a] hover:underline inline-flex items-center gap-1 group leading-none">
                        <span>{{ $nb_more_text((int) $secondary_group['remaining']) }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <path d="M6 6h12v12"/>
                          <path d="M6 18 18 6"/>
                        </svg>
                      </a>
                      @endif
                    </div>

                    <div class="grid grid-cols-2 gap-x-8 gap-y-3">
                      @foreach($secondary_group['shown'] as $item)
                      <a href="{!! esc_url($item['url']) !!}" class="group py-0.5 block transition-colors">
                        <div class="text-[15px] font-semibold text-[#1d1d1f] group-hover:text-[#0f808a] transition-colors leading-tight">
                          {{ $fds_nav_clean((string) $item['name']) }}
                        </div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">
                          {{ $fds_nav_clean((string) ($item['spec'] ?: $item['desc'])) }}
                        </div>
                      </a>
                      @endforeach
                    </div>
                  </div>
                  @endif

                </div>

                <!-- Kolom 3: semua kategori lain (Col 3), mengikuti term taksonomi yang ada -->
                <div class="col-span-3 border-r border-black/[0.06] pr-8 space-y-5">
                  @foreach($other_groups as $group)
                    @if(!empty($group['shown']))
                    <div>
                      <a href="{!! esc_url($group['term_url']) !!}" class="text-[12.5px] font-semibold text-[#5c5e63] hover:text-[#0f808a] transition-colors mb-2.5 inline-block">
                        {{ $fds_nav_clean((string) $group['name']) }} @if(!empty($group['is_ferto'])){{ $fds_nav_clean((string) ($nb_brand['menu_prod_ferto_suffix'] ?? '(Seri FERTO)')) }}@endif
                      </a>
                      <div class="space-y-2.5">
                        @foreach($group['shown'] as $item)
                        <a href="{!! esc_url($item['url']) !!}" class="group py-0.5 block transition-colors">
                          <div class="text-[14px] font-semibold text-[#1d1d1f] group-hover:text-[#0f808a] transition-colors leading-tight">
                            {{ $fds_nav_clean((string) $item['name']) }}
                          </div>
                          <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">
                            {{ $fds_nav_clean((string) ($item['spec'] ?: $item['desc'])) }}
                          </div>
                        </a>
                        @endforeach
                        @if($group['remaining'] > 0)
                        <a href="{!! esc_url($group['term_url']) !!}" class="inline-flex items-center gap-1 text-[12px] font-semibold text-[#0f808a] hover:underline pt-0.5 group leading-none">
                          <span>{{ $nb_more_text((int) $group['remaining']) }}</span>
                          <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 6h12v12"/>
                            <path d="M6 18 18 6"/>
                          </svg>
                        </a>
                        @endif
                      </div>
                    </div>
                    @endif
                  @endforeach

                </div>

                <!-- Column 4: Ekosistem & Standar (Col 3) -->
                <div class="col-span-3 flex flex-col justify-between">
                  <div>
                    <p class="text-[12.5px] font-semibold text-[#5c5e63] mb-4">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_heading'] ?? 'Ekosistem & Standar Mutu')) }}</p>
                    
                    <div class="space-y-3.5">
                      <div>
                        <div class="text-[14px] font-semibold text-[#1d1d1f] leading-tight">{{ $fds_nav_clean(str_ireplace('FDS STATION', 'FDS Station', (string) ($nb_brand['menu_prod_item1_title'] ?? 'FDS Station GCS'))) }}</div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_item1_desc'] ?? 'Software Ground Control Bahasa Indonesia')) }}</div>
                      </div>

                      <div>
                        <div class="text-[14px] font-semibold text-[#1d1d1f] leading-tight">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_item2_title'] ?? 'TKDN + BMP 60,74%')) }}</div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_item2_desc'] ?? 'Berlaku resmi untuk seluruh lini seri FERTO')) }}</div>
                      </div>

                      <div>
                        <div class="text-[14px] font-semibold text-[#1d1d1f] leading-tight">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_item3_title'] ?? 'Standar SNI 9199:2023')) }}</div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_item3_desc'] ?? 'Teruji resmi pada FERTO 15 & FERTO 22')) }}</div>
                      </div>
                    </div>
                  </div>

                  <div class="pt-5 border-t border-black/[0.06] space-y-2.5">
                    <a href="{!! esc_url(home_url('/produk/')) !!}" class="inline-flex items-center text-[#1d1d1f] hover:text-[#0f808a] text-[13px] font-semibold hover:underline gap-1.5 leading-none group">
                      <span class="leading-none">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_all_label'] ?? 'Lihat Semua Produk')) }}</span>
                      <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 6h12v12"/>
                        <path d="M6 18 18 6"/>
                      </svg>
                    </a>
                    <div>
                      <a href="{!! esc_url($compare_href) !!}" class="inline-flex items-center text-[#0f808a] text-[13px] font-semibold hover:underline gap-1.5 leading-none group">
                        <span class="leading-none">{{ $fds_nav_clean((string) ($nb_brand['menu_prod_compare_text'] ?? 'Bandingkan Spesifikasi Produk')) }}</span>
                        <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <path d="M6 6h12v12"/>
                          <path d="M6 18 18 6"/>
                        </svg>
                      </a>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <!-- 2. PANE LAYANAN (Single Source of Truth: Hub, 6 Sektor Industri & 3 Kategori Layanan) -->
            <div id="mega-pane-layanan" class="mega-pane transition-opacity duration-150 opacity-0 hidden">
              <div class="grid grid-cols-12 gap-10">

                <!-- Column 1: Solusi Industri (6 Sektor) (Col 6 — identik proporsi Produk) -->
                <div class="col-span-6 border-r border-black/[0.06] pr-10">
                  <div class="mb-3">
                    <a href="{!! esc_url(home_url('/layanan/#solusi-industri')) !!}" class="text-[12.5px] font-semibold text-[#5c5e63] hover:text-[#0f808a] transition-colors">
                      {{ $fds_nav_clean((string) ($menu_ui['menu_industries_heading'] ?? 'Solusi Industri (6 Sektor)')) }}
                    </a>
                  </div>

                  <div class="grid grid-cols-2 gap-x-8 gap-y-3">
                    @foreach($menu_sectors as $sec)
                      @php
                        $sec_slug_key = (string) ($sec['slug'] ?? '');
                        $sec_menu_sub = $menu_sector_short_sub[$sec_slug_key] ?? $fds_nav_clean((string) ($sec['subtitle'] ?? ''));
                      @endphp
                      <a href="{!! esc_url($sec['url']) !!}" class="group py-0.5 block transition-colors">
                        <div class="text-[15px] font-semibold text-[#1d1d1f] group-hover:text-[#0f808a] transition-colors leading-tight">
                          {{ $fds_nav_clean((string) $sec['card_title']) }}
                        </div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">
                          {{ $sec_menu_sub }}
                        </div>
                      </a>
                    @endforeach
                  </div>
                </div>

                <!-- Column 2: Layanan Spesialis & Pelatihan (3 Kategori) (Col 3) -->
                <div class="col-span-3 border-r border-black/[0.06] pr-8">
                  <p class="text-[12.5px] font-semibold text-[#5c5e63] mb-3">{{ $fds_nav_clean((string) ($menu_ui['menu_categories_heading'] ?? 'Layanan Spesialis & Pelatihan')) }}</p>
                  <div class="space-y-3.5">
                    @foreach($menu_categories as $cat)
                      @php
                        $cat_slug_key = (string) ($cat['slug'] ?? '');
                        $cat_menu_sub = $menu_cat_short_sub[$cat_slug_key] ?? wp_trim_words($fds_nav_clean((string) ($cat['hero_summary'] ?? '')), 6, '');
                      @endphp
                      <a href="{!! esc_url($cat['url']) !!}" class="group py-0.5 block transition-colors">
                        <div class="text-[14px] font-semibold text-[#1d1d1f] group-hover:text-[#0f808a] transition-colors leading-tight">
                          {{ $fds_nav_clean((string) $cat['short_title']) }}
                        </div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">
                          {{ $cat_menu_sub }}
                        </div>
                      </a>
                    @endforeach
                  </div>
                </div>

                <!-- Column 3: Hubungi Spesialis Layanan (Col 3) -->
                <div class="col-span-3 flex flex-col justify-between">
                  <div>
                    <p class="text-[12.5px] font-semibold text-[#5c5e63] mb-3">{{ $fds_nav_clean((string) ($nb_brand['menu_layanan_heading'] ?? 'Dukungan Teknis Langsung')) }}</p>

                    <div class="space-y-3.5">
                      <div>
                        <div class="text-[14px] font-semibold text-[#1d1d1f] leading-tight">{{ $fds_nav_clean((string) ($nb_brand['menu_layanan_item1_title'] ?? 'Pilot Bersertifikat Resmi')) }}</div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">{{ $fds_nav_clean((string) ($nb_brand['menu_layanan_item1_desc'] ?? 'Tim Operasional & Pemetaan Berpengalaman')) }}</div>
                      </div>

                      <div>
                        <div class="text-[14px] font-semibold text-[#1d1d1f] leading-tight">{{ $fds_nav_clean((string) ($nb_brand['menu_layanan_item2_title'] ?? 'Workshop Sleman Yogyakarta')) }}</div>
                        <div class="text-[12.5px] text-[#5c5e63] mt-0.5 font-normal leading-[1.45]">{{ $fds_nav_clean((string) ($nb_brand['menu_layanan_item2_desc'] ?? 'Pusat Perakitan, Riset, & Suku Cadang Asli')) }}</div>
                      </div>
                    </div>
                  </div>

                  <div class="pt-5 border-t border-black/[0.06] space-y-2.5">
                    <a href="{!! esc_url(home_url('/layanan/')) !!}" class="inline-flex items-center text-[#1d1d1f] hover:text-[#0f808a] text-[13px] font-semibold hover:underline gap-1.5 leading-none group">
                      <span class="leading-none">{{ $fds_nav_clean((string) ($menu_ui['menu_all_services_text'] ?? 'Lihat Semua Layanan')) }}</span>
                      <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 6h12v12"/>
                        <path d="M6 18 18 6"/>
                      </svg>
                    </a>
                    <div>
                      <a href="{!! esc_url($menu_layanan_cta_href) !!}" class="inline-flex items-center text-[#0f808a] text-[13px] font-semibold hover:underline gap-1.5 leading-none group">
                        <span class="leading-none">{{ $fds_nav_clean((string) ($nb_brand['menu_layanan_cta_text'] ?? 'Jadwalkan Demo & Konsultasi')) }}</span>
                        <svg class="w-[17px] h-[17px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <path d="M6 6h12v12"/>
                          <path d="M6 18 18 6"/>
                        </svg>
                      </a>
                    </div>
                  </div>
                </div>

              </div>
            </div>

          </div>
        </div>
