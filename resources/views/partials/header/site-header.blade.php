      <!-- ============================================================ -->
      <!-- NAVBAR — Apple-style glassmorphism, light, refined           -->
      <!-- ============================================================ -->
      <header id="site-header" class="fixed top-0 inset-x-0 z-[9999] bg-white border-b border-black/[0.08]" style="transition: background 0.2s ease;">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-8">
          <div class="flex items-center justify-between h-[52px]">

            <!-- Dynamic Logo & Brand -->
            <a href="{!! esc_url(home_url('/')) !!}" class="nav-direct-link flex items-center gap-2.5 group flex-shrink-0">
              @if($nb_brand['display_mode'] !== 'text_only')
                @if($nb_brand['has_logo'])
                  <img src="{!! esc_url($nb_brand['logo_url']) !!}"
                       alt="{{ $nb_logo_alt }}"
                       @if($nb_logo_w > 0) width="{{ $nb_logo_w }}" @endif
                       height="{{ $nb_logo_h }}"
                       loading="eager"
                       decoding="sync"
                       fetchpriority="high"
                       data-no-lazy="1"
                       style="display: block; height: {{ $nb_logo_h }}px; width: auto; max-width: 220px; object-fit: contain;"
                       class="fds-navbar-logo no-lazy skip-lazy transition-transform duration-200 group-hover:scale-[1.03]">
                @else
                  <svg class="w-5 h-5 text-[#1d1d1f] group-hover:text-[#0f808a] transition-colors flex-shrink-0" viewBox="0 0 20 20" fill="currentColor" @if($nb_brand['display_mode'] !== 'logo_only' && $nb_brand_text !== '') aria-hidden="true" @else role="img" aria-label="{{ $nb_brand_text ?: 'Full Drone Solutions' }}" @endif>
                    <path d="M10 2L3 6l7 4 7-4-7-4zM3 14l7 4 7-4M3 10l7 4 7-4"/>
                  </svg>
                @endif
              @endif

              @if($nb_brand['display_mode'] !== 'logo_only' && $nb_brand_text !== '')
                <span class="text-[15px] font-semibold text-[#1d1d1f] group-hover:text-[#0f808a] transition-colors tracking-tight">
                  {{ $nb_brand_text }}
                </span>
              @endif
            </a>

            <!-- Nav links with Dynamic Active State -->
            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-7 text-[13px] font-medium text-[#515154]">
              <a href="{!! esc_url(home_url('/')) !!}" 
                 class="nav-direct-link transition-colors duration-150 py-2 relative {{ $is_active_home ? 'text-[#0f808a] font-semibold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-[2px] after:bg-[#0f808a] after:rounded-full' : 'hover:text-[#1d1d1f]' }}">
                {{ $nb_home_label }}
              </a>

              <!-- Produk link + accessible submenu trigger -->
              <div id="produk-trigger" class="relative flex items-center gap-1 group select-none py-2 {{ $is_active_produk ? 'text-[#0f808a] font-semibold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-[2px] after:bg-[#0f808a] after:rounded-full' : '' }}">
                <a href="{!! esc_url(home_url('/produk/')) !!}"
                   class="py-0.5 focus-visible:outline-2 focus-visible:outline-[#0f808a] focus-visible:outline-offset-4 rounded {{ $is_active_produk ? 'text-[#0f808a] font-semibold' : 'hover:text-[#1d1d1f] transition-colors duration-150' }}">
                  {{ $nb_produk_label }}
                </a>
                <button type="button"
                        id="produk-toggle-btn"
                        aria-expanded="false"
                        aria-controls="mega-pane-produk"
                        aria-label="Buka submenu {{ $nb_produk_label }}"
                        class="p-1 -my-1 -mr-1 rounded inline-flex items-center justify-center bg-transparent border-0 cursor-pointer focus-visible:outline-2 focus-visible:outline-[#0f808a] focus-visible:outline-offset-2">
                  <svg id="produk-chevron" class="w-3.5 h-3.5 flex-shrink-0 {{ $is_active_produk ? 'text-[#0f808a]' : 'text-[#6e6e73]' }} transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                  </svg>
                </button>
              </div>

              <!-- Layanan link + accessible submenu trigger -->
              <div id="layanan-trigger" class="relative flex items-center gap-1 group select-none py-2 {{ $is_active_layanan ? 'text-[#0f808a] font-semibold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-[2px] after:bg-[#0f808a] after:rounded-full' : '' }}">
                <a href="{!! esc_url(home_url('/layanan/')) !!}"
                   class="py-0.5 focus-visible:outline-2 focus-visible:outline-[#0f808a] focus-visible:outline-offset-4 rounded {{ $is_active_layanan ? 'text-[#0f808a] font-semibold' : 'hover:text-[#1d1d1f] transition-colors duration-150' }}">
                  {{ $nb_layanan_label }}
                </a>
                <button type="button"
                        id="layanan-toggle-btn"
                        aria-expanded="false"
                        aria-controls="mega-pane-layanan"
                        aria-label="Buka submenu {{ $nb_layanan_label }}"
                        class="p-1 -my-1 -mr-1 rounded inline-flex items-center justify-center bg-transparent border-0 cursor-pointer focus-visible:outline-2 focus-visible:outline-[#0f808a] focus-visible:outline-offset-2">
                  <svg id="layanan-chevron" class="w-3.5 h-3.5 flex-shrink-0 {{ $is_active_layanan ? 'text-[#0f808a]' : 'text-[#6e6e73]' }} transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                  </svg>
                </button>
              </div>

              <a href="{!! esc_url(home_url('/tentang-kami/')) !!}" 
                 class="nav-direct-link transition-colors duration-150 py-2 relative {{ $is_active_about ? 'text-[#0f808a] font-semibold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-[2px] after:bg-[#0f808a] after:rounded-full' : 'hover:text-[#1d1d1f]' }}">
                {{ $nb_about_label }}
              </a>
              <a href="{!! esc_url(home_url('/blog/')) !!}" 
                 class="nav-direct-link transition-colors duration-150 py-2 relative {{ $is_active_blog ? 'text-[#0f808a] font-semibold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-[2px] after:bg-[#0f808a] after:rounded-full' : 'hover:text-[#1d1d1f]' }}">
                {{ $nb_blog_label }}
              </a>
              <a href="{!! esc_url(home_url('/kontak/')) !!}" 
                 class="nav-direct-link transition-colors duration-150 py-2 relative {{ $is_active_kontak ? 'text-[#0f808a] font-semibold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-[2px] after:bg-[#0f808a] after:rounded-full' : 'hover:text-[#1d1d1f]' }}">
                {{ $nb_kontak_label }}
              </a>
            </nav>

            <!-- CTA -->
            <div class="flex items-center gap-4">
              <a href="{!! esc_url($nb_cta_href) !!}" class="nav-direct-link hidden sm:inline-flex items-center bg-[#0f808a] hover:bg-[#0a555c] active:scale-[0.97] text-white text-[13px] font-semibold px-4 py-2 rounded-full transition-all duration-150">
                {{ $nb_cta_text }}
              </a>
              <button id="mobile-menu-toggle" type="button" class="lg:hidden w-10 h-10 flex flex-col gap-1.5 items-center justify-center" aria-label="Menu">
                <span id="bar1" class="block w-5 h-[1.5px] bg-[#1d1d1f] transition-all duration-300 origin-center"></span>
                <span id="bar2" class="block w-5 h-[1.5px] bg-[#1d1d1f] transition-all duration-300"></span>
                <span id="bar3" class="block w-5 h-[1.5px] bg-[#1d1d1f] transition-all duration-300 origin-center"></span>
              </button>
            </div>

          </div>
        </div>

        @inline('partials.header.mega-menu')

        @inline('partials.header.mobile-nav')
      </header>
