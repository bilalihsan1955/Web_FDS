{{-- ========================================================== --}}
{{-- 4. KEUNGGULAN ΓÇö Bento grid (Masonry Reference Architecture) --}}
{{-- ========================================================== --}}
<section id="keunggulan" class="bg-[#f5f5f7] pt-20 pb-24 sm:pt-28 sm:pb-32">
  <div class="max-w-[1400px] mx-auto px-6 lg:px-12">

    {{-- Section header --}}
    <x-reveal class="mb-12 sm:mb-14">
      <p class="text-[13px] font-semibold text-[#0f808a] tracking-wide mb-4">
        {{ $fds_hp_scrub($hp['keunggulan_badge'] ?? 'Keunggulan Manufaktur FDS') }}
      </p>
      <h2 class="text-[36px] sm:text-[48px] font-semibold tracking-[-0.03em] text-[#1d1d1f] leading-[1.1] max-w-[700px]">
        {{ $fds_hp_scrub($hp['keunggulan_title'] ?? 'Mengapa Memilih Produsen Drone Lokal?') }}
      </h2>
    </x-reveal>

    {{-- Bento Grid (Sesuai Referensi: Kiri Atas Lebar, Kanan Tinggi 2 Baris TKDN, Tengah 2 Kotak, & Bawah Lebar) --}}
    <x-reveal-group :step="90" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

      {{-- Card 1: Kiri Atas Lebar (md:col-span-2 lg:col-span-2) ΓÇö Manufaktur Sleman --}}
      <div class="md:col-span-2 lg:col-span-2 bg-[#0d1117] rounded-3xl overflow-hidden relative min-h-[340px] sm:min-h-[280px] lg:min-h-[240px] group flex flex-col justify-end p-5 sm:p-7 shadow-[0_8px_30px_rgba(0,0,0,0.04)]">
        <div class="absolute inset-0 z-0">
          <img src="{!! esc_url(fds_optimized_img_url($card1_final_img, 'large')) !!}"
               alt="Pabrik &amp; Workshop FDS"
               width="1200"
               height="675"
               loading="lazy"
               decoding="async"
               class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
          {{-- Gradasi Halus Terkalibrasi: Gelap Mantap di Area Teks Bawah (~45%) Agar Teks Sangat Kontras & Tajam di Mobile, Tablet, dan Desktop --}}
          <div class="absolute inset-0 bg-gradient-to-t from-[#070b14]/95 via-[#070b14]/65 via-45% to-transparent sm:from-[#070b14]/90 sm:via-[#070b14]/55 sm:via-45% lg:from-[#070b14]/90 lg:via-[#070b14]/50 lg:via-45% lg:to-transparent"></div>
        </div>
        <div class="relative z-10">
          <span class="text-[12.5px] font-medium text-white/85 block mb-1 drop-shadow-sm">{{ $fds_hp_scrub($hp['keunggulan_card1_badge'] ?? 'Riset & Perakitan Sleman') }}</span>
          <h3 class="text-[20px] sm:text-[24px] font-semibold text-white tracking-[-0.02em] leading-snug mb-2 max-w-[600px] drop-shadow-[0_2px_8px_rgba(0,0,0,0.6)]">
            {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_hp_scrub($hp['keunggulan_card1_title'] ?? "Desain Aerodinamis & Avionik In-House.")))) !!}
          </h3>
          <p class="text-[13.5px] sm:text-[14px] text-white/90 max-w-[560px] leading-[1.6] drop-shadow-[0_1px_4px_rgba(0,0,0,0.6)]">
            {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_hp_scrub($hp['keunggulan_card1_desc'] ?? 'Rangka karbon komposit lokal, avionik in-house, dan integrasi payload kustom di workshop PT Karya Solusi Angkasa (FDS).')))) !!}
          </p>
        </div>
      </div>

      {{-- Card 2: Kolom Kanan Tinggi Gabung 2 Baris di Desktop (md:col-span-2 lg:col-span-1 lg:row-span-2) ΓÇö TKDN & Bangga Buatan Indonesia --}}
      <div class="md:col-span-2 lg:col-span-1 lg:row-span-2 bg-gradient-to-b md:bg-gradient-to-r lg:bg-gradient-to-b from-[#0f808a] via-[#0a555c] to-[#052b2e] rounded-3xl p-6 sm:p-7 flex flex-col md:flex-row lg:flex-col justify-between md:items-center lg:items-stretch gap-6 min-h-[300px] md:min-h-[220px] lg:min-h-full relative overflow-hidden group shadow-[0_8px_30px_rgba(15,128,138,0.12)]">
        
        {{-- Concentric Wave Circles (Teal Sistem #0f808a) --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
          <svg class="absolute -bottom-10 -left-10 w-[550px] h-[550px]" viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Lingkaran 5 (Paling Luar) -->
            <circle cx="40" cy="460" r="440" fill="#ffffff" fill-opacity="0.04" />
            <!-- Lingkaran 4 -->
            <circle cx="40" cy="460" r="330" fill="#ffffff" fill-opacity="0.06" />
            <!-- Lingkaran 3 -->
            <circle cx="40" cy="460" r="230" fill="#ffffff" fill-opacity="0.09" />
            <!-- Lingkaran 2 -->
            <circle cx="40" cy="460" r="140" fill="#ffffff" fill-opacity="0.14" />
            <!-- Lingkaran 1 (Dalam) -->
            <circle cx="40" cy="460" r="70" fill="#ffffff" fill-opacity="0.20" />
          </svg>
        </div>

        {{-- Bottom Dark Gradient Overlay --}}
        <div class="absolute inset-x-0 bottom-0 h-56 bg-gradient-to-t from-[#031e20]/90 via-[#052b2e]/45 to-transparent pointer-events-none z-0"></div>

        {{-- Bagian Atas / Kiri: Stat & Teks Deskripsi (Di Mobile & Tablet: Deskripsi Langsung di Samping/Bawah Stat Tanpa Divider) --}}
        <div class="relative z-10 flex-1 md:max-w-[58%] lg:max-w-full">
          <span class="text-[12.5px] font-medium text-white/85 block mb-2">{{ $fds_hp_scrub($hp['keunggulan_card2_badge'] ?? 'Legalitas Pengadaan') }}</span>
          
          {{-- Persentase TKDN --}}
          <div class="my-1.5">
            <p class="font-display tabular-nums text-[48px] sm:text-[56px] font-semibold text-white tracking-[-0.03em] leading-none">{{ $fds_hp_scrub($hp['keunggulan_card2_stat'] ?? '60,74%') }}</p>
            <p class="text-[13px] font-medium text-white/90 mt-1.5">{{ $fds_hp_scrub($hp['keunggulan_card2_substat'] ?? 'TKDN + BMP Seri FERTO Kemenperin RI') }}</p>
          </div>

          {{-- Teks Deskripsi Khusus Mobile & Tablet (Tanpa Garis Divider) --}}
          <p class="block lg:hidden text-[13.5px] sm:text-[14px] text-white/90 leading-[1.6] mt-2.5">
            {{ $card2_desc_text }}
          </p>
        </div>

        {{-- Logo Bangga Buatan Indonesia (Tengah pada Layar Besar) --}}
        <div class="relative z-10 my-auto py-2 flex justify-center items-center flex-shrink-0 md:max-w-[38%] lg:max-w-full">
          <img src="{!! esc_url(fds_optimized_img_url($card2_img, 'medium')) !!}" 
               alt="Bangga Buatan Indonesia" 
               width="320"
               height="180"
               loading="lazy"
               decoding="async"
               class="w-auto max-w-[95%] sm:max-w-full max-h-[140px] md:max-h-[160px] lg:max-h-[205px] object-contain drop-shadow-md group-hover:scale-105 transition-transform duration-500">
        </div>

        {{-- Teks Deskripsi Khusus Layar Besar / Desktop (Posisi di Bawah Gambar Logo dengan Divider) --}}
        <div class="hidden lg:block relative z-10 pt-3 border-t border-white/15">
          <p class="text-[13.5px] text-white/90 leading-[1.6]">
            {{ $card2_desc_text }}
          </p>
        </div>
      </div>

      {{-- Card 3: Tengah Kiri (md:col-span-1 lg:col-span-1) ΓÇö Pure Organic Wave Curves (Teal Palette) --}}
      <div class="md:col-span-1 lg:col-span-1 bg-gradient-to-br from-[#0f808a] via-[#0a555c] to-[#052b2e] rounded-3xl p-6 sm:p-7 flex flex-col justify-between min-h-[185px] sm:min-h-[200px] relative overflow-hidden group transition-all duration-300 shadow-[0_8px_30px_rgba(15,128,138,0.12)]">
        
        {{-- Vector Background: Pure Organic Wave Fills (Teal Palette) --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
          <svg class="w-full h-full" viewBox="0 0 320 200" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
            <defs>
              <linearGradient id="gcs-wave-fill1" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.25" />
                <stop offset="60%" stop-color="#75e6f0" stop-opacity="0.16" />
                <stop offset="100%" stop-color="#0a555c" stop-opacity="0.0" />
              </linearGradient>
              <linearGradient id="gcs-wave-fill2" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#a3eef5" stop-opacity="0.22" />
                <stop offset="70%" stop-color="#46deec" stop-opacity="0.12" />
                <stop offset="100%" stop-color="#052b2e" stop-opacity="0.0" />
              </linearGradient>
              <linearGradient id="gcs-wave-fill3" x1="100%" y1="100%" x2="0%" y2="0%">
                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.20" />
                <stop offset="50%" stop-color="#18d6e7" stop-opacity="0.15" />
                <stop offset="100%" stop-color="#052b2e" stop-opacity="0.0" />
              </linearGradient>
            </defs>

            <!-- Pure Fluid Wave Fills -->
            <path d="M0,170 C90,160 150,110 250,75 C290,60 310,50 320,40 L320,200 L0,200 Z" fill="url(#gcs-wave-fill1)" />
            <path d="M0,195 C120,190 190,140 280,95 C305,80 315,70 320,60 L320,200 L0,200 Z" fill="url(#gcs-wave-fill2)" />
            <path d="M140,200 C190,170 250,150 320,110 L320,200 Z" fill="url(#gcs-wave-fill3)" />
          </svg>
        </div>

        <div class="relative z-10">
          <span class="text-[12.5px] font-medium text-white/90 block mb-1">{{ $fds_hp_scrub($hp['keunggulan_card3_badge'] ?? 'Software Kendali') }}</span>
          
          <h3 class="text-[22px] sm:text-[25px] lg:text-[27px] font-semibold text-white tracking-[-0.025em] leading-snug my-2">
            {!! nl2br(e(preg_replace('/(?<!\s)\R/u', " \n", $fds_hp_scrub($hp['keunggulan_card3_title'] ?? "FDS Station GCS\nBahasa Indonesia.")))) !!}
          </h3>
          
          <p class="text-[13.5px] sm:text-[14px] text-white/90 leading-[1.6]">
            {{ $fds_hp_scrub($hp['keunggulan_card3_desc'] ?? 'Misi otomatis & telemetri Bahasa Indonesia.') }}
          </p>
        </div>
      </div>

      {{-- Card 4: Tengah Kanan (md:col-span-1 lg:col-span-1) ΓÇö Lingkaran Konsentris Terbalik (Natural Inverted Circles) --}}
      <div class="md:col-span-1 lg:col-span-1 bg-gradient-to-br from-[#1c1f26] via-[#13151b] to-[#0a0c10] rounded-3xl p-6 sm:p-7 flex flex-col justify-end min-h-[185px] sm:min-h-[200px] relative overflow-hidden group transition-all duration-300 shadow-[0_8px_30px_rgba(0,0,0,0.06)]">
        
        {{-- Vector Background: Lingkaran Konsentris Terbalik (Proporsi Sedang / Golden Ratio di Pojok Kanan Atas, Teal Sistem #0f808a) --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
          <svg class="absolute -top-6 -right-6 w-[400px] sm:w-[440px] h-[400px] sm:h-[440px]" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Lingkaran 4 (Luar) ΓÇö Teal Sistem #0f808a -->
            <circle cx="370" cy="30" r="320" fill="#0f808a" fill-opacity="0.06" />
            <!-- Lingkaran 3 (Sedang) ΓÇö Teal Sistem #0f808a -->
            <circle cx="370" cy="30" r="220" fill="#0f808a" fill-opacity="0.12" />
            <!-- Lingkaran 2 (Tengah) ΓÇö Teal Sistem #0f808a -->
            <circle cx="370" cy="30" r="130" fill="#0f808a" fill-opacity="0.20" />
            <!-- Lingkaran 1 (Inti) ΓÇö Teal Sistem #0f808a -->
            <circle cx="370" cy="30" r="60" fill="#0f808a" fill-opacity="0.35" />
          </svg>
        </div>

        <div class="relative z-10">
          <p class="font-display tabular-nums text-[50px] sm:text-[60px] lg:text-[66px] xl:text-[72px] font-semibold text-white tracking-[-0.025em] leading-[0.94] mb-2.5">{{ $fds_hp_scrub($hp['keunggulan_card4_stat'] ?? 'ISO & SNI') }}</p>
          <p class="text-[13.5px] sm:text-[14px] text-white/90 leading-[1.6] max-w-[380px]">
            {{ $fds_hp_scrub($hp['keunggulan_card4_desc'] ?? 'Sistem manajemen mutu perusahaan ISO 9001:2015 serta standar keselamatan produk SNI 9199:2023 pada FERTO 15 dan FERTO 22.') }}
          </p>
        </div>
      </div>

      {{-- Card 6: Bawah Kiri (md:col-span-1 lg:col-span-1) ΓÇö Akademi Pilot & Regulasi DKPPU --}}
      <div class="md:col-span-1 lg:col-span-1 bg-[#0a0c10] rounded-3xl overflow-hidden relative min-h-[185px] sm:min-h-[200px] group flex flex-col justify-end p-6 sm:p-7 shadow-[0_8px_30px_rgba(0,0,0,0.06)]">
        {{-- Background Image Foto Pilot/Operasional --}}
        <div class="absolute inset-0 z-0">
          <img src="{!! esc_url(fds_optimized_img_url($card6_img, 'large')) !!}" 
               alt="Tim Engineer &amp; Workshop PT Karya Solusi Angkasa (FDS)" 
               width="800"
               height="500"
               loading="lazy"
               decoding="async"
               class="w-full h-full object-cover brightness-[0.95] group-hover:scale-105 group-hover:brightness-105 transition-all duration-700">
          {{-- Vignette Halus Terkalibrasi (Cukup Gelap di Bagian Teks Bawah) --}}
          <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/10"></div>
        </div>

        <div class="relative z-10">
          <p class="font-display tabular-nums text-[64px] sm:text-[76px] lg:text-[88px] xl:text-[96px] font-semibold text-white tracking-[-0.03em] leading-[0.9] mb-3 drop-shadow-md">{{ $card6_stat }}</p>
          <p class="text-[13.5px] sm:text-[14px] text-white/95 leading-[1.6] drop-shadow-sm max-w-[380px]">
            {{ $card6_desc }}
          </p>
        </div>
      </div>

      {{-- Card 5: Bawah Kanan (md:col-span-1 lg:col-span-2) ΓÇö 100% Exact Math Geometry from CONTOH.svg --}}
      <div class="md:col-span-1 lg:col-span-2 bg-[#0c1018] rounded-3xl p-6 sm:p-7 min-h-[185px] sm:min-h-[200px] flex flex-col lg:flex-row lg:items-center justify-between gap-5 relative overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.12)] group">
        
        {{-- Exact 100% Math Paths from CONTOH.svg (Figma Export) --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
          <svg class="w-full h-full" viewBox="0 0 398 96" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
            <g>
              <rect width="398" height="96" fill="url(#paint0_dark_eko)"/>
              <path d="M-18.2893 -6.32697C-136.964 10.9814 -24.6036 35.4983 -46.9639 64.4209C-70.1751 94.444 4.76287 155.377 4.76287 155.377L406.77 160.338L455.686 19.5816C455.686 19.5816 486.61 10.9501 346.048 50.0886C205.485 89.2271 100.385 -23.6353 -18.2893 -6.32697Z" fill="url(#paint1_dark_eko)"/>
              <path d="M-87.4837 43.4736C-65.1233 14.551 -71.703 -9.63438 27.815 2.49305C127.333 14.6205 180.184 94.5513 338.738 73.6039C402.333 65.2021 433.365 58.4269 447.725 53.3251L453.437 41.8199C453.437 41.8199 469.167 45.7069 447.725 53.3251L389.303 171L-53.1488 161.803C-53.1488 161.803 -110.695 73.4967 -87.4837 43.4736Z" fill="url(#paint2_dark_eko)"/>
              <path d="M52.5537 76.3607C17.9455 66.8521 -56.751 53.9736 -56.751 53.9736L-46.402 162.355L187.493 166.765C187.493 166.765 114.012 93.2462 52.5537 76.3607Z" fill="url(#paint3_dark_eko)"/>
            </g>
            <defs>
              <linearGradient id="paint0_dark_eko" x1="199" y1="0" x2="199" y2="96" gradientUnits="userSpaceOnUse">
                <stop stop-color="#0a555c" stop-opacity="0.30"/>
                <stop offset="0.915" stop-color="#052b2e"/>
              </linearGradient>
              <linearGradient id="paint1_dark_eko" x1="192.438" y1="-8.14648" x2="192.438" y2="160.338" gradientUnits="userSpaceOnUse">
                <stop stop-color="#13abb9" stop-opacity="0.40"/>
                <stop offset="0.915" stop-color="#0f808a" stop-opacity="0.15"/>
              </linearGradient>
              <linearGradient id="paint2_dark_eko" x1="183" y1="-0.710449" x2="183" y2="171" gradientUnits="userSpaceOnUse">
                <stop stop-color="#46deec" stop-opacity="0.35"/>
                <stop offset="0.49" stop-color="#0f808a" stop-opacity="0.22"/>
                <stop offset="0.9999" stop-color="#031e20"/>
              </linearGradient>
              <linearGradient id="paint3_dark_eko" x1="65.3711" y1="53.9736" x2="65.3711" y2="166.765" gradientUnits="userSpaceOnUse">
                <stop stop-color="#75e6f0" stop-opacity="0.40"/>
                <stop offset="0.49" stop-color="#13abb9" stop-opacity="0.25"/>
                <stop offset="0.9999" stop-color="#031e20"/>
              </linearGradient>
            </defs>
          </svg>
        </div>

        {{-- Left: Content Heading & Description (Tanpa Badge) --}}
        <div class="flex-1 relative z-10">
          <h3 class="text-[20px] sm:text-[24px] lg:text-[26px] font-semibold text-white tracking-[-0.02em] leading-snug mb-1.5">
            {{ $fds_hp_scrub($hp['keunggulan_card7_title'] ?? 'Satu ekosistem. Banyak solusi.') }}
          </h3>
          <p class="text-[13.5px] sm:text-[14px] text-white/90 leading-[1.6] max-w-[500px]">
            {{ $fds_hp_scrub($hp['keunggulan_card7_desc'] ?? 'Agrikultur, pemetaan topografi, inspeksi infrastruktur, kehutanan, dan pertambangan.') }}
          </p>
        </div>

        {{-- Right: Sector Badges (Wrap Rapi Tanpa Terpotong) --}}
        <div class="flex flex-wrap gap-2 max-w-full sm:max-w-[340px] flex-shrink-0 relative z-10">
          @foreach($chips_arr as $sector)
            <span class="bg-white/10 hover:bg-white/20 text-white rounded-full px-3.5 py-1 text-[12.5px] font-medium border border-white/15 hover:border-[#46deec]/40 transition-all backdrop-blur-md cursor-default shadow-sm">
              {{ $fds_hp_scrub($sector) }}
            </span>
          @endforeach
        </div>
      </div>

    </x-reveal-group>
  </div>
</section>
