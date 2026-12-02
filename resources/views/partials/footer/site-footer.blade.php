      <!-- FOOTER -->
      <footer class="bg-[#f5f5f7] border-t border-black/[0.08] pt-14 pb-8">
        <h2 class="sr-only">Tautan & Informasi Footer</h2>
        <div class="max-w-[1400px] mx-auto px-6 lg:px-8">

          <!-- Link columns -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-10 pb-10 border-b border-black/[0.08]">
            <div>
              <h3 class="text-[13px] font-semibold text-[#1d1d1f] mb-4 tracking-wide">{{ $f_col1_title }}</h3>
              <ul class="space-y-1 text-[13px] text-[#515154]">
                <li><a href="{!! esc_url(home_url('/produk/')) !!}" class="inline-block py-1 font-semibold text-[#1d1d1f] hover:text-[#0f808a] hover:underline">{{ $f_col1_all }}</a></li>
                @foreach($footer_drones as $d)
                <li><a href="{!! esc_url($d['url']) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $fds_nav_clean((string) $d['name']) }}</a></li>
                @endforeach
              </ul>
            </div>
            <div>
              <h3 class="text-[13px] font-semibold text-[#1d1d1f] mb-4 tracking-wide">{{ $f_col2_title }}</h3>
              <ul class="space-y-1 text-[13px] text-[#515154]">
                <li><a href="{!! esc_url(home_url('/layanan/')) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_col2_all }}</a></li>
                @foreach($menu_categories as $cat)
                  <li><a href="{!! esc_url($cat['url']) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $fds_nav_clean((string) $cat['short_title']) }}</a></li>
                @endforeach
                @if(!empty($menu_sectors['pertambangan']))
                  <li><a href="{!! esc_url($menu_sectors['pertambangan']['url']) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_sector_prefix . $fds_nav_clean((string) $menu_sectors['pertambangan']['card_title']) }}</a></li>
                @endif
              </ul>
            </div>
            <div>
              <h3 class="text-[13px] font-semibold text-[#1d1d1f] mb-4 tracking-wide">{{ $f_col3_title }}</h3>
              <ul class="space-y-1 text-[13px] text-[#515154]">
                <li><a href="{!! esc_url(home_url('/tentang-kami/')) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_about_lbl }}</a></li>
                @if(!empty($menu_sectors['perkebunan-pertanian']))
                  <li><a href="{!! esc_url($menu_sectors['perkebunan-pertanian']['url']) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_sector_prefix . $fds_nav_clean((string) $menu_sectors['perkebunan-pertanian']['card_title']) }}</a></li>
                @endif
                @if(!empty($menu_sectors['energi-infrastruktur']))
                  <li><a href="{!! esc_url($menu_sectors['energi-infrastruktur']['url']) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_sector_prefix . $fds_nav_clean((string) $menu_sectors['energi-infrastruktur']['card_title']) }}</a></li>
                @endif
                <li><a href="{!! esc_url(home_url('/blog/')) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_blog_lbl }}</a></li>
                <li><a href="{!! esc_url(home_url('/kontak/')) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_govt_lbl }}</a></li>
              </ul>
            </div>
            <div class="relative flex flex-col justify-between h-full min-h-[160px] pb-10 md:pb-12">
              <div>
                <h3 class="text-[13px] font-semibold text-[#1d1d1f] mb-4 tracking-wide">{{ $f_col4_title }}</h3>
                <ul class="space-y-1 text-[13px] text-[#515154]">
                  <li><a href="{!! esc_url(home_url('/kontak/')) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_kontak_lbl }}</a></li>
                  <li><a href="{!! esc_url(home_url('/kontak/#lokasi-workshop')) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_workshop_lbl }}</a></li>
                  <li><a href="{!! esc_url(home_url('/kontak/#hubungi-form')) !!}" class="inline-block py-1 hover:text-[#1d1d1f] hover:underline">{{ $f_rfp_lbl }}</a></li>
                </ul>
              </div>

              @if(!empty($footer_logos))
              <!-- Tablet & Desktop: Pinned absolute right-0 bottom-0 (dimulai dari KANAN, memanjang ke KIRI tanpa offside ke kanan) -->
              <div class="hidden md:flex flex-nowrap items-center gap-4 sm:gap-5 absolute right-0 bottom-0 w-max max-w-none">
                @foreach($footer_logos as $logo)
                  @if(!empty($logo['img']))
                    @php
                      $mw = !empty($logo['max_width']) ? intval($logo['max_width']) : 120;
                      $logo_name = $fds_nav_clean((string) ($logo['name'] ?? 'Logo Partner'));
                      $style_attr = "height: {$footer_logo_height}px; max-width: {$mw}px; mix-blend-mode: multiply !important; background-color: transparent !important;";
                    @endphp
                    @if(!empty($logo['url']) && $logo['url'] !== '#')
                      <a href="{!! esc_url($logo['url']) !!}" target="_blank" rel="noopener" class="inline-flex items-center flex-shrink-0" title="{{ $logo_name }}">
                        <img src="{!! esc_url($logo['img']) !!}" alt="{{ $logo_name }}" width="{{ $mw }}" height="{{ $footer_logo_height }}" loading="lazy" decoding="async" class="w-auto object-contain mix-blend-multiply flex-shrink-0" style="{{ $style_attr }}">
                      </a>
                    @else
                      <div class="inline-flex items-center flex-shrink-0" title="{{ $logo_name }}">
                        <img src="{!! esc_url($logo['img']) !!}" alt="{{ $logo_name }}" width="{{ $mw }}" height="{{ $footer_logo_height }}" loading="lazy" decoding="async" class="w-auto object-contain mix-blend-multiply flex-shrink-0" style="{{ $style_attr }}">
                      </div>
                    @endif
                  @endif
                @endforeach
              </div>
              @endif
            </div>

            @if(!empty($footer_logos))
            <!-- Mobile: Dimulai dari KIRI (col-span-2 md:hidden), 1 baris utuh tidak terpotong -->
            <div class="col-span-2 md:hidden pt-2">
              <div class="flex flex-nowrap items-center gap-4 justify-start overflow-x-auto no-scrollbar py-1" style="scrollbar-width: none; -ms-overflow-style: none;">
                @foreach($footer_logos as $logo)
                  @if(!empty($logo['img']))
                    @php
                      $mw = !empty($logo['max_width']) ? intval($logo['max_width']) : 120;
                      $logo_name = $fds_nav_clean((string) ($logo['name'] ?? 'Logo Partner'));
                      $style_attr = "height: {$footer_logo_height}px; max-width: {$mw}px; mix-blend-mode: multiply !important; background-color: transparent !important;";
                    @endphp
                    @if(!empty($logo['url']) && $logo['url'] !== '#')
                      <a href="{!! esc_url($logo['url']) !!}" target="_blank" rel="noopener" class="inline-flex items-center flex-shrink-0" title="{{ $logo_name }}">
                        <img src="{!! esc_url($logo['img']) !!}" alt="{{ $logo_name }}" width="{{ $mw }}" height="{{ $footer_logo_height }}" loading="lazy" decoding="async" class="w-auto object-contain mix-blend-multiply flex-shrink-0" style="{{ $style_attr }}">
                      </a>
                    @else
                      <div class="inline-flex items-center flex-shrink-0" title="{{ $logo_name }}">
                        <img src="{!! esc_url($logo['img']) !!}" alt="{{ $logo_name }}" width="{{ $mw }}" height="{{ $footer_logo_height }}" loading="lazy" decoding="async" class="w-auto object-contain mix-blend-multiply flex-shrink-0" style="{{ $style_attr }}">
                      </div>
                    @endif
                  @endif
                @endforeach
              </div>
            </div>
            @endif
          </div>

          <!-- Middle Row: Company Info (Left) & Social Media (Right) -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 py-8 border-b border-black/[0.08] items-center">
            <!-- Left Side: Company Information -->
            <div class="lg:col-span-8 flex flex-col justify-center">
              <div>
                <p class="text-[14px] font-semibold text-[#1d1d1f]">{{ $f_company }}</p>
                <p class="text-[13px] text-[#515154] mt-1.5 max-w-2xl leading-[1.6]">
                  {!! nl2br(e($f_address)) !!}
                </p>
              </div>
              <div class="flex flex-wrap items-center gap-4 mt-3 text-[13px] text-[#515154]">
                @if(!empty($f_phone))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $f_phone) }}" class="hover:text-[#0f808a] font-medium transition-colors">{{ $f_tel_prefix . $f_phone }}</a>
                @endif
                @if(!empty($f_phone) && !empty($f_email))
                <span class="text-black/20">&middot;</span>
                @endif
                @if(!empty($f_email))
                <a href="mailto:{{ $f_email }}" class="hover:text-[#0f808a] font-medium transition-colors">{{ $f_email_prefix . $f_email }}</a>
                @endif
              </div>
            </div>

            <!-- Right Side: Social Media Icons -->
            <div class="lg:col-span-4 flex items-center justify-start lg:justify-end">
              <div class="flex items-center gap-2.5 flex-wrap">
                @if(!empty($footer_data['instagram']) && !empty($footer_data['instagram_active']))
                <!-- Instagram -->
                <a href="{!! esc_url($footer_data['instagram']) !!}" target="_blank" rel="noopener" aria-label="Instagram FDS"
                   class="w-11 h-11 rounded-full bg-white hover:bg-[#0f808a] text-[#515154] hover:text-white border border-black/[0.08] hover:border-[#0f808a] flex items-center justify-center transition-all duration-200 shadow-sm hover:scale-105 group">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
                @endif

                @if(!empty($footer_data['youtube']) && !empty($footer_data['youtube_active']))
                <!-- YouTube -->
                <a href="{!! esc_url($footer_data['youtube']) !!}" target="_blank" rel="noopener" aria-label="YouTube FDS"
                   class="w-11 h-11 rounded-full bg-white hover:bg-[#FF0000] text-[#515154] hover:text-white border border-black/[0.08] hover:border-[#FF0000] flex items-center justify-center transition-all duration-200 shadow-sm hover:scale-105 group">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
                @endif

                @if(!empty($footer_data['linkedin']) && !empty($footer_data['linkedin_active']))
                <!-- LinkedIn -->
                <a href="{!! esc_url($footer_data['linkedin']) !!}" target="_blank" rel="noopener" aria-label="LinkedIn FDS"
                   class="w-11 h-11 rounded-full bg-white hover:bg-[#0077B5] text-[#515154] hover:text-white border border-black/[0.08] hover:border-[#0077B5] flex items-center justify-center transition-all duration-200 shadow-sm hover:scale-105 group">
                  <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
                @endif

                @if(!empty($footer_data['tiktok']) && !empty($footer_data['tiktok_active']))
                <!-- TikTok -->
                <a href="{!! esc_url($footer_data['tiktok']) !!}" target="_blank" rel="noopener" aria-label="TikTok FDS"
                   class="w-11 h-11 rounded-full bg-white hover:bg-[#000000] text-[#515154] hover:text-white border border-black/[0.08] hover:border-black flex items-center justify-center transition-all duration-200 shadow-sm hover:scale-105 group">
                  <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                </a>
                @endif

                @if(!empty($footer_data['twitter']) && !empty($footer_data['twitter_active']))
                <!-- Twitter / X -->
                <a href="{!! esc_url($footer_data['twitter']) !!}" target="_blank" rel="noopener" aria-label="Twitter / X FDS"
                   class="w-11 h-11 rounded-full bg-white hover:bg-black text-[#515154] hover:text-white border border-black/[0.08] hover:border-black flex items-center justify-center transition-all duration-200 shadow-sm hover:scale-105 group">
                  <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                @endif

                @if(!empty($footer_data['whatsapp']) && !empty($footer_data['whatsapp_active']))
                <!-- WhatsApp Direct -->
                <a href="{!! esc_url($footer_data['whatsapp']) !!}" target="_blank" rel="noopener" aria-label="WhatsApp FDS"
                   class="w-11 h-11 rounded-full bg-white hover:bg-[#25D366] text-[#515154] hover:text-white border border-black/[0.08] hover:border-[#25D366] flex items-center justify-center transition-all duration-200 shadow-sm hover:scale-105 group">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                </a>
                @endif
              </div>
            </div>
          </div>

        </div>

        <div class="max-w-[1400px] mx-auto px-6 lg:px-8">
          <!-- Bottom bar (Copyright & Links) -->
          <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 text-[12px] text-[#5c5e63]">
            <span>{{ $f_copyright }}</span>
            <div class="flex items-center gap-4">
              <a href="{!! esc_url(!empty($footer_data['privacy_url']) && $footer_data['privacy_url'] !== '#' ? $footer_data['privacy_url'] : home_url('/privacy-policy/')) !!}" class="hover:text-[#1d1d1f] hover:underline">{{ $f_privacy_lbl }}</a>
              <span class="h-3 w-px bg-black/10"></span>
              <a href="{!! esc_url(!empty($footer_data['terms_url']) && $footer_data['terms_url'] !== '#' ? $footer_data['terms_url'] : home_url('/disclaimer/')) !!}" class="hover:text-[#1d1d1f] hover:underline">{{ $f_terms_lbl }}</a>
            </div>
          </div>
        </div>
      </footer>
