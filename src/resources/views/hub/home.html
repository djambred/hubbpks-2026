<!DOCTYPE html>
<html class="light" lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>BPKS Sabang — Kawasan Perdagangan Bebas dan Pelabuhan Bebas Sabang</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "on-primary-fixed-variant": "#1f477b",
          "inverse-surface": "#2e3038",
          "on-secondary-fixed-variant": "#00531a",
          "tertiary-container": "#6e0009",
          "secondary-fixed-dim": "#66df75",
          "on-primary-container": "#799dd6",
          "primary-fixed-dim": "#a7c8ff",
          "on-primary": "#ffffff",
          "on-tertiary-fixed-variant": "#930010",
          "on-tertiary-fixed": "#410003",
          "error-container": "#ffdad6",
          "tertiary-fixed": "#ffdad6",
          "primary-container": "#003366",
          "surface-dim": "#d9d9e3",
          "surface-container": "#ededf7",
          "inverse-on-surface": "#f0f0fa",
          "surface-variant": "#e1e2ec",
          "on-surface": "#191b22",
          "surface-container-highest": "#e1e2ec",
          "surface-bright": "#faf8ff",
          "on-background": "#191b22",
          "tertiary": "#460003",
          "inverse-primary": "#a7c8ff",
          "primary-fixed": "#d5e3ff",
          "on-tertiary-container": "#ff6c63",
          "error": "#ba1a1a",
          "on-surface-variant": "#43474f",
          "on-error": "#ffffff",
          "on-tertiary": "#ffffff",
          "background": "#faf8ff",
          "secondary": "#006e25",
          "secondary-container": "#80f98b",
          "outline-variant": "#c3c6d1",
          "surface-container-lowest": "#ffffff",
          "surface": "#faf8ff",
          "surface-container-low": "#f2f3fd",
          "on-error-container": "#93000a",
          "primary": "#001e40",
          "secondary-fixed": "#83fc8e",
          "on-secondary-container": "#007327",
          "surface-tint": "#3a5f94",
          "on-primary-fixed": "#001b3c",
          "outline": "#737780",
          "on-secondary-fixed": "#002106"
        },
        borderRadius: {
          DEFAULT: "0.125rem",
          lg: "0.25rem",
          xl: "0.5rem",
          full: "0.75rem"
        },
        fontFamily: {
          headline: ["Inter"],
          body: ["Inter"],
          label: ["Inter"]
        }
      }
    }
  }
</script>
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
  }
  .glass-effect {
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
  }
  /* Hero carousel transition */
  .hero-slide { transition: opacity 0.8s ease-in-out; }
  /* Capaian carousel */
  .capaian-track { transition: transform 0.5s ease-in-out; }
  /* Animated progress bar */
  @keyframes growBar { from { width: 0%; } }
  .animate-bar { animation: growBar 1.2s ease-out forwards; }
  /* Donut chart */
  .donut-ring { transition: stroke-dashoffset 1s ease-out; }
</style>
<!-- Alpine.js -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-surface font-body text-on-surface" x-data="bpksApp()">

<!-- ===== HEADER / NAVBAR ===== -->
<nav class="fixed top-0 w-full z-50 bg-white/90 backdrop-blur-lg border-b border-outline-variant/10">
  <div class="flex items-center justify-between px-6 lg:px-12 py-4 max-w-[1440px] mx-auto">
    <!-- Logo -->
    <a href="/" class="flex items-center gap-3">
      <img src="https://framerusercontent.com/images/GT61SoLS3ACLwFAecmmLn113rM.png" alt="Logo BPKS Sabang" class="h-9 w-auto" />
      <span class="text-lg font-extrabold tracking-tight text-primary uppercase">BPKS</span>
    </a>

    <!-- Desktop Nav -->
    <div class="hidden lg:flex items-center space-x-8 text-sm font-medium">
      <a class="text-primary font-bold" href="/">Beranda</a>
      <a class="text-on-surface-variant hover:text-primary transition-colors" href="/kegiatanutama">Kegiatan Utama</a>
      <a class="text-on-surface-variant hover:text-primary transition-colors" href="/capaian">Capaian</a>
    </div>

    <!-- Right side -->
    <div class="flex items-center gap-3">
      <!-- Language -->
      <div x-data="{ open: false }" class="relative hidden sm:block">
        <button @click="open = !open" class="flex items-center gap-1 text-xs font-semibold text-on-surface-variant hover:text-primary px-2 py-1.5 rounded-lg hover:bg-surface-container transition-colors">
          <span x-text="lang"></span>
          <span class="material-symbols-outlined text-sm">expand_more</span>
        </button>
        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-1 bg-white rounded-xl shadow-xl border border-outline-variant/20 overflow-hidden min-w-[80px] text-xs">
          <button @click="lang = 'ID'; open = false" class="block w-full text-left px-3 py-2 hover:bg-surface-container transition-colors">🇮🇩 ID</button>
          <button @click="lang = 'EN'; open = false" class="block w-full text-left px-3 py-2 hover:bg-surface-container transition-colors">🇬🇧 EN</button>
        </div>
      </div>
      <!-- Mobile Hamburger -->
      <button @click="mobileMenu = !mobileMenu" class="lg:hidden material-symbols-outlined text-on-surface-variant p-2">menu</button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div x-show="mobileMenu" x-transition class="lg:hidden bg-white border-t border-outline-variant/10 px-6 py-4 space-y-3 text-sm">
    <a class="block text-primary font-bold" href="/">Beranda</a>
    <a class="block text-on-surface-variant" href="/kegiatanutama">Kegiatan Utama</a>
    <a class="block text-on-surface-variant" href="/capaian">Capaian</a>
  </div>
</nav>

<main>

<!-- ===== HERO CAROUSEL ===== -->
<section class="relative min-h-[90vh] flex items-center pt-16 overflow-hidden" x-data="heroCarousel()">
  <!-- Slides -->
  <template x-for="(slide, i) in slides" :key="i">
    <div class="absolute inset-0 hero-slide" :class="current === i ? 'opacity-100 z-10' : 'opacity-0 z-0'">
      <img :alt="slide.alt" class="w-full h-full object-cover" :src="slide.img"/>
      <div class="absolute inset-0 bg-gradient-to-r from-primary/85 via-primary/40 to-transparent"></div>
    </div>
  </template>

  <!-- Content overlay -->
  <div class="relative z-20 max-w-[1440px] mx-auto px-6 lg:px-12 w-full">
    <div class="max-w-xl">
      <h1 class="text-4xl md:text-6xl lg:text-7xl font-black text-white leading-[1.08] tracking-tighter mb-5">
        Kawasan Perdagangan Bebas <span class="text-secondary-fixed">&amp; Pelabuhan Bebas</span> Sabang
      </h1>
      <p class="text-lg text-white/80 mb-8 leading-relaxed font-light max-w-md">
        Titik nol Indonesia — mengakselerasi potensi maritim, pariwisata, dan kepelabuhanan di gerbang barat Nusantara.
      </p>
    </div>
  </div>

  <!-- Carousel Arrows -->
  <div class="absolute bottom-10 right-6 lg:right-12 z-20 flex items-center gap-3">
    <button @click="prev()" class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-all">
      <span class="material-symbols-outlined">chevron_left</span>
    </button>
    <button @click="next()" class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-all">
      <span class="material-symbols-outlined">chevron_right</span>
    </button>
  </div>

  <!-- Dots -->
  <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-20 flex gap-2">
    <template x-for="(s,i) in slides" :key="'dot'+i">
      <button @click="current = i" class="w-2.5 h-2.5 rounded-full transition-all" :class="current === i ? 'bg-white w-8' : 'bg-white/40'"></button>
    </template>
  </div>
</section>

<!-- ===== MENGAPA SABANG? ===== -->
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      <div>
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-primary tracking-tighter mb-6">Mengapa Sabang?</h2>
        <p class="text-on-surface-variant text-lg leading-relaxed mb-6">
          Sabang memegang peran strategis sebagai titik nol Indonesia dan jalur penting di lintasan perdagangan dunia. Dengan posisi geografis yang unik serta kekayaan potensi maritim dan pariwisata, pengembangan kawasan ini menjadi langkah penting dalam pemerataan pembangunan nasional, penguatan konektivitas logistik, dan pemanfaatan sumber daya pesisir secara berkelanjutan.
        </p>
        <p class="text-on-surface-variant leading-relaxed">
          Selama periode berjalan, pengembangan Kawasan Sabang menunjukkan progres yang nyata dan terukur.
        </p>
      </div>
      <div class="relative rounded-2xl overflow-hidden shadow-xl h-[400px]">
        <img alt="Sabang aerial view" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZ1wdjcEy_GI74-D22T0oQTCazHM7f6pYOUfT1KUxIw9FbDhGqufHLvMbLeHubxrp0U-ys9G6Gm3LnhFZ0OEausLtZwmKtBlie-Zf21wHqQKib1B8aK2uorz7R1bQyu4kgeO9mtRtPebFqGumyndXCTXfZDl1QXM0Bq2dRKurVxrDgY6udM-yB36eWt3MP1DXn2uz4x6nzWfJiGoYWikJ70sZ07Z5MkOZTzXuhUv6B5aheT4FWYR2FeGFiPPNKOQQD7xSBU2D1vug"/>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/30 to-transparent"></div>
      </div>
    </div>
  </div>
</section>

<!-- ===== KEGIATAN UTAMA (Tiga Pilar) ===== -->
<section id="kegiatan" class="py-20 lg:py-28 bg-surface-container-low">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-black text-primary tracking-tighter mb-3">Kegiatan Utama</h2>
      <p class="text-on-surface-variant max-w-xl mx-auto">Tiga pilar strategis pengembangan Kawasan Sabang</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

      <!-- PTKS -->
      <a href="/ptks" class="group relative h-[480px] overflow-hidden rounded-2xl shadow-lg transition-all hover:-translate-y-1 hover:shadow-xl">
        <img alt="Pariwisata Sabang" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJOVQzTgTEL7EXAGMzIh-wFlTGu_ZQ9dLvZ562LOewoFXhSfsm8lFqjOYOxWctAJt8RyhVLi2LNxEKHfgE7RhC9_YRXg0jb46gomTsQG-dRV7uExJOjz94jECzmy9ilO5cj9N5on6AGv84q-eEIU0kCHaCAKaw2N_GUWcKh2W64lDiJyqFExn5Dxd2d8jGsVFTQjDhwmW9_gF5yZeug15QjKistrkhL-6FyD4cZf32Mg-Tsr3W9RXGHcqbTz2u3Z0gn2G2F558O8E"/>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent"></div>
        <div class="absolute bottom-0 p-8 w-full">
          <span class="material-symbols-outlined text-secondary-fixed text-3xl mb-3">beach_access</span>
          <h3 class="text-xl font-bold text-white mb-2">Pengembangan Pariwisata Terintegrasi (PTKS)</h3>
          <p class="text-white/70 text-sm line-clamp-2 mb-4">Pengembangan destinasi wisata kelas dunia dengan fokus pada konservasi terumbu karang dan resort ramah lingkungan.</p>
          <span class="inline-flex items-center gap-1 text-secondary-fixed font-semibold text-sm group-hover:underline">
            Selengkapnya <span class="material-symbols-outlined text-base">chevron_right</span>
          </span>
        </div>
      </a>

      <!-- PKS -->
      <a href="/pks" class="group relative h-[480px] overflow-hidden rounded-2xl shadow-lg transition-all hover:-translate-y-1 hover:shadow-xl">
        <img alt="Kepelabuhanan Sabang" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCdpDvtBo3CSaDCPlnjTBIRDbH6s7Ikf9UfSm49cGPDNjoGmH2vCOlPzKSvDI59HHrtzuarjQzc39Ri2spFlNEc_a5Bug29lVh2t2ILcZ-ORa4F3hYJJpOHQVwUDXvLTIwM-j5542r8txqqdlxdu4A_OGggUUjGhes3UJFbMfG8fOATRVit6ihP9LagJGWXHC_i3QK4YLZFDMEQerQtlnP2znWQd9isALx8J3-275FK5lA8IVNahDjQI_pvrAgajt_M3-1WZpRJDWY"/>
        <div class="absolute inset-0 bg-gradient-to-t from-primary-container/90 via-primary/30 to-transparent"></div>
        <div class="absolute bottom-0 p-8 w-full">
          <span class="material-symbols-outlined text-secondary-fixed text-3xl mb-3">directions_boat</span>
          <h3 class="text-xl font-bold text-white mb-2">Pengembangan Kepelabuhanan (PKS)</h3>
          <p class="text-white/70 text-sm line-clamp-2 mb-4">Transformasi Teluk Sabang menjadi pusat logistik internasional yang menghubungkan rute pelayaran Selat Malaka.</p>
          <span class="inline-flex items-center gap-1 text-secondary-fixed font-semibold text-sm group-hover:underline">
            Selengkapnya <span class="material-symbols-outlined text-base">chevron_right</span>
          </span>
        </div>
      </a>

      <!-- PPBK -->
      <a href="/ppbk" class="group relative h-[480px] overflow-hidden rounded-2xl shadow-lg transition-all hover:-translate-y-1 hover:shadow-xl">
        <img alt="Perikanan Sabang" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBImZ1cUlna1eSRCktwCAiPe2kPYRMtMY51cBXGBjbiaUD0Viv8ss5EHoJJ1x_4OKWgecmpfn7PkwYnvxqD_EhjkymUfc7zqAsjpns4NZLRSe-wuPCRlhWfvreDKxp1aSt14QWkHt3Sc6yxZ22FbZjLmoDTM2YqTxfiiXG2x_Q3gIqnhpq-ESHVrD-TkPRxZpQeGF0FEmAxMRDF7hnD2jOrOEWVhMHjGqqmEGngtQBZelXjhOQb42cHv_6zKqMdG62AXusJ2P943zE"/>
        <div class="absolute inset-0 bg-gradient-to-t from-on-primary-fixed-variant/90 via-primary/30 to-transparent"></div>
        <div class="absolute bottom-0 p-8 w-full">
          <span class="material-symbols-outlined text-secondary-fixed text-3xl mb-3">set_meal</span>
          <h3 class="text-xl font-bold text-white mb-2">Pelabuhan Perikanan &amp; Budidaya Kelautan (PPBK)</h3>
          <p class="text-white/70 text-sm line-clamp-2 mb-4">Modernisasi industri perikanan melalui Integrated Cold Storage dan tata kelola nelayan lokal.</p>
          <span class="inline-flex items-center gap-1 text-secondary-fixed font-semibold text-sm group-hover:underline">
            Selengkapnya <span class="material-symbols-outlined text-base">chevron_right</span>
          </span>
        </div>
      </a>

    </div>
  </div>
</section>

<!-- ===== REALISASI KEUANGAN ===== -->
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      <!-- Left: Text -->
      <div>
        <p class="text-secondary font-bold text-sm uppercase tracking-widest mb-3">Melihat Progres Lewat Data</p>
        <h2 class="text-3xl md:text-4xl font-black text-primary tracking-tighter mb-6">Realisasi Keuangan</h2>
        <p class="text-on-surface-variant text-lg leading-relaxed">
          Dengan lebih dari 80% pagu tersedia dan hampir 20% telah terserap, proyek di Sabang menunjukkan langkah awal yang nyata dan terukur.
        </p>
      </div>
      <!-- Right: Bars -->
      <div class="space-y-8">
        <!-- Pagu -->
        <div>
          <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-semibold text-on-surface">Pagu</span>
            <span class="text-2xl font-black text-primary">80,2%</span>
          </div>
          <div class="w-full bg-surface-container rounded-full h-4">
            <div class="bg-primary h-4 rounded-full animate-bar" style="width: 80.2%"></div>
          </div>
        </div>
        <!-- Realisasi -->
        <div>
          <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-semibold text-on-surface">Realisasi</span>
            <span class="text-2xl font-black text-secondary">19,8%</span>
          </div>
          <div class="w-full bg-surface-container rounded-full h-4">
            <div class="bg-secondary h-4 rounded-full animate-bar" style="width: 19.8%"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== CAPAIAN TERKINI (Carousel) ===== -->
<section class="py-20 lg:py-28 bg-surface-container-low overflow-hidden">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12" x-data="capaianCarousel()">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6">
      <div>
        <h2 class="text-3xl md:text-4xl font-black text-primary tracking-tighter mb-3">Capaian Terkini</h2>
        <p class="text-on-surface-variant max-w-lg">Selama periode berjalan, pengembangan Kawasan Sabang menunjukkan progres yang nyata dan terukur.</p>
      </div>
      <div class="flex items-center gap-3">
        <button @click="prev()" class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-all">
          <span class="material-symbols-outlined text-lg">chevron_left</span>
        </button>
        <button @click="next()" class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-all">
          <span class="material-symbols-outlined text-lg">chevron_right</span>
        </button>
      </div>
    </div>

    <!-- Carousel Track -->
    <div class="overflow-hidden">
      <div class="flex gap-6 capaian-track" :style="'transform: translateX(-' + (current * (100 / visibleCount)) + '%)'">

        <!-- Capaian I -->
        <div class="min-w-full md:min-w-[calc(50%-12px)] bg-surface-container-lowest rounded-2xl p-8 border border-outline-variant/10 shadow-sm shrink-0">
          <h3 class="text-xl font-bold text-primary mb-6">Capaian I</h3>
          <ol class="space-y-5 list-decimal list-inside text-sm text-on-surface">
            <li>
              <span class="font-bold">Indeks Kinerja Sabang Strategis (IKSS)</span><br/>
              <span class="text-on-surface-variant">Meningkat ke skor 78 dari target tahunan 75, menunjukkan percepatan progres lintas sektor.</span>
            </li>
            <li>
              <span class="font-bold">Peningkatan Infrastruktur Pelabuhan</span><br/>
              <span class="text-on-surface-variant">Kapasitas dermaga meningkat 35% dengan penambahan fasilitas bongkar muat modern.</span>
            </li>
            <li>
              <span class="font-bold">Pertumbuhan Wisatawan</span><br/>
              <span class="text-on-surface-variant">Kunjungan wisatawan mancanegara naik 22% dibanding periode sebelumnya.</span>
            </li>
          </ol>
        </div>

        <!-- Capaian II -->
        <div class="min-w-full md:min-w-[calc(50%-12px)] bg-surface-container-lowest rounded-2xl p-8 border border-outline-variant/10 shadow-sm shrink-0">
          <h3 class="text-xl font-bold text-primary mb-6">Capaian II</h3>
          <ol class="space-y-5 list-decimal list-inside text-sm text-on-surface">
            <li>
              <span class="font-bold">Realisasi Investasi Kawasan</span><br/>
              <span class="text-on-surface-variant">Target investasi tercapai 77,3% senilai Rp 1,2 Triliun dari berbagai sektor unggulan.</span>
            </li>
            <li>
              <span class="font-bold">Modernisasi Cold Storage</span><br/>
              <span class="text-on-surface-variant">Fasilitas penyimpanan ikan berkapasitas 500 ton beroperasi penuh mendukung ekspor.</span>
            </li>
            <li>
              <span class="font-bold">Sertifikasi Eco-Tourism</span><br/>
              <span class="text-on-surface-variant">3 destinasi wisata mendapatkan sertifikasi ramah lingkungan internasional.</span>
            </li>
          </ol>
        </div>

        <!-- Capaian III -->
        <div class="min-w-full md:min-w-[calc(50%-12px)] bg-surface-container-lowest rounded-2xl p-8 border border-outline-variant/10 shadow-sm shrink-0">
          <h3 class="text-xl font-bold text-primary mb-6">Capaian III</h3>
          <ol class="space-y-5 list-decimal list-inside text-sm text-on-surface">
            <li>
              <span class="font-bold">Volume Jasa Kepelabuhanan</span><br/>
              <span class="text-on-surface-variant">Peningkatan 90% volume bongkar muat kargo internasional melalui Pelabuhan Sabang.</span>
            </li>
            <li>
              <span class="font-bold">Pemanfaatan Aset BMN</span><br/>
              <span class="text-on-surface-variant">Optimalisasi pemanfaatan aset Barang Milik Negara mencapai 90% dari target.</span>
            </li>
            <li>
              <span class="font-bold">Pengembangan SDM Lokal</span><br/>
              <span class="text-on-surface-variant">Pelatihan vokasi maritim untuk 1.200 tenaga kerja lokal di kawasan Sabang.</span>
            </li>
          </ol>
        </div>

      </div>
    </div>

    <div class="text-center mt-10">
      <a href="/capaian" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-xl font-bold text-sm hover:bg-primary-container transition-all">
        Lihat Selengkapnya
        <span class="material-symbols-outlined text-base">arrow_forward</span>
      </a>
    </div>
  </div>
</section>

<!-- ===== STATISTIK KINERJA TERKINI ===== -->
<section id="statistik" class="py-20 lg:py-28 bg-primary text-white overflow-hidden relative">
  <div class="absolute top-0 right-0 w-1/3 h-full bg-primary-container/20 -skew-x-12 translate-x-1/4"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="text-center mb-16">
      <p class="text-secondary-fixed font-bold text-sm uppercase tracking-widest mb-2">STATISTIK</p>
      <h2 class="text-3xl md:text-4xl font-black tracking-tighter">Kinerja Terkini</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

      <!-- Stat: Investasi -->
      <a href="/stat/investasi" class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:bg-white/15 transition-all group block">
        <div class="flex items-center justify-between mb-6">
          <span class="text-primary-fixed-dim text-sm font-medium">2024</span>
          <span class="material-symbols-outlined text-secondary-fixed opacity-0 group-hover:opacity-100 transition-opacity">arrow_forward</span>
        </div>
        <!-- Donut -->
        <div class="relative w-32 h-32 mx-auto mb-6">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="rgba(255,255,255,0.1)" stroke-width="12"/>
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="#a7c8ff" stroke-width="12" stroke-dasharray="326.73" stroke-dashoffset="74.17" stroke-linecap="round" class="donut-ring"/>
          </svg>
          <div class="absolute inset-0 flex items-center justify-center">
            <span class="text-3xl font-black">77,3%</span>
          </div>
        </div>
        <h3 class="text-lg font-bold text-center">Data Realisasi Investasi</h3>
      </a>

      <!-- Stat: Jasa Kepelabuhanan -->
      <a href="/stat/jasa-pelabuhan" class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:bg-white/15 transition-all group block">
        <div class="flex items-center justify-between mb-6">
          <span class="text-primary-fixed-dim text-sm font-medium">2025</span>
          <span class="material-symbols-outlined text-secondary-fixed opacity-0 group-hover:opacity-100 transition-opacity">arrow_forward</span>
        </div>
        <div class="relative w-32 h-32 mx-auto mb-6">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="rgba(255,255,255,0.1)" stroke-width="12"/>
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="#66df75" stroke-width="12" stroke-dasharray="326.73" stroke-dashoffset="32.67" stroke-linecap="round" class="donut-ring"/>
          </svg>
          <div class="absolute inset-0 flex items-center justify-center">
            <span class="text-3xl font-black">90%</span>
          </div>
        </div>
        <h3 class="text-lg font-bold text-center">Data Jasa Kepelabuhanan</h3>
      </a>

      <!-- Stat: Jasa Pemanfaatan Aset BMN -->
      <a href="/stat/jasa-aset" class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:bg-white/15 transition-all group block">
        <div class="flex items-center justify-between mb-6">
          <span class="text-primary-fixed-dim text-sm font-medium">2025</span>
          <span class="material-symbols-outlined text-secondary-fixed opacity-0 group-hover:opacity-100 transition-opacity">arrow_forward</span>
        </div>
        <div class="relative w-32 h-32 mx-auto mb-6">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="rgba(255,255,255,0.1)" stroke-width="12"/>
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="#83fc8e" stroke-width="12" stroke-dasharray="326.73" stroke-dashoffset="32.67" stroke-linecap="round" class="donut-ring"/>
          </svg>
          <div class="absolute inset-0 flex items-center justify-center">
            <span class="text-3xl font-black">90%</span>
          </div>
        </div>
        <h3 class="text-lg font-bold text-center">Data Jasa Pemanfaatan Aset BMN</h3>
      </a>

    </div>
  </div>
</section>

</main>

<!-- ===== FOOTER ===== -->
<footer class="bg-primary text-white">
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 px-6 lg:px-12 py-16 max-w-[1440px] mx-auto text-sm leading-relaxed">

    <!-- Instansi -->
    <div>
      <h5 class="font-bold text-white mb-5 uppercase tracking-widest text-xs">Instansi</h5>
      <ul class="space-y-3">
        <li><a class="text-primary-fixed-dim hover:text-white transition-colors" href="https://bpks.go.id/about">Tentang Kami</a></li>
      </ul>
      <p class="text-primary-fixed-dim mt-6 text-xs leading-relaxed">
        Jalan Panglima Polem, Nomor 1<br/>Kuta Bawah Barat, Sukakarya<br/>Sabang – 23512
      </p>
    </div>

    <!-- Kegiatan Utama -->
    <div>
      <h5 class="font-bold text-white mb-5 uppercase tracking-widest text-xs">Kegiatan Utama</h5>
      <ul class="space-y-3">
        <li><a class="text-primary-fixed-dim hover:text-white transition-colors" href="/ptks">Pengembangan Pariwisata Terintegrasi Di Kawasan Sabang (PTKS)</a></li>
        <li><a class="text-primary-fixed-dim hover:text-white transition-colors" href="/pks">Pengembangan Kepelabuhanan Di Kawasan Sabang (PKS)</a></li>
        <li><a class="text-primary-fixed-dim hover:text-white transition-colors" href="/ppbk">Pengembangan Pelabuhan Perikanan dan Budidaya Kelautan Di Kawasan Sabang (PPBK)</a></li>
      </ul>
    </div>

    <!-- Statistik -->
    <div>
      <h5 class="font-bold text-white mb-5 uppercase tracking-widest text-xs">Statistik</h5>
      <ul class="space-y-3">
        <li><a class="text-primary-fixed-dim hover:text-white transition-colors" href="/stat/investasi">Investasi</a></li>
        <li><a class="text-primary-fixed-dim hover:text-white transition-colors" href="/stat/jasa-pelabuhan">Jasa Kepelabuhanan</a></li>
        <li><a class="text-primary-fixed-dim hover:text-white transition-colors" href="/stat/jasa-aset">Jasa Pemanfaatan Aset BMN</a></li>
      </ul>
    </div>

    <!-- Kontak -->
    <div>
      <h5 class="font-bold text-white mb-5 uppercase tracking-widest text-xs">Kontak Kami</h5>
      <div class="space-y-3 text-primary-fixed-dim">
        <p class="flex items-center gap-2">
          <span class="material-symbols-outlined text-base">mail</span>
          info@bpks.go.id
        </p>
        <p class="flex items-center gap-2">
          <span class="material-symbols-outlined text-base">call</span>
          +62 652 22144
        </p>
      </div>
    </div>

  </div>

  <!-- Copyright -->
  <div class="px-6 lg:px-12 py-5 border-t border-white/10 text-center text-primary-fixed-dim text-xs">
    <p>&copy; 2026 BPKS Sabang. Seluruh Hak Cipta Dilindungi.</p>
  </div>
</footer>

<script>
/* ===== Alpine.js Components ===== */

function bpksApp() {
  return {
    lang: 'ID',
    mobileMenu: false
  }
}

function heroCarousel() {
  return {
    current: 0,
    slides: [
      {
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAZ1wdjcEy_GI74-D22T0oQTCazHM7f6pYOUfT1KUxIw9FbDhGqufHLvMbLeHubxrp0U-ys9G6Gm3LnhFZ0OEausLtZwmKtBlie-Zf21wHqQKib1B8aK2uorz7R1bQyu4kgeO9mtRtPebFqGumyndXCTXfZDl1QXM0Bq2dRKurVxrDgY6udM-yB36eWt3MP1DXn2uz4x6nzWfJiGoYWikJ70sZ07Z5MkOZTzXuhUv6B5aheT4FWYR2FeGFiPPNKOQQD7xSBU2D1vug',
        alt: 'Teluk Sabang aerial view'
      },
      {
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBJOVQzTgTEL7EXAGMzIh-wFlTGu_ZQ9dLvZ562LOewoFXhSfsm8lFqjOYOxWctAJt8RyhVLi2LNxEKHfgE7RhC9_YRXg0jb46gomTsQG-dRV7uExJOjz94jECzmy9ilO5cj9N5on6AGv84q-eEIU0kCHaCAKaw2N_GUWcKh2W64lDiJyqFExn5Dxd2d8jGsVFTQjDhwmW9_gF5yZeug15QjKistrkhL-6FyD4cZf32Mg-Tsr3W9RXGHcqbTz2u3Z0gn2G2F558O8E',
        alt: 'Pantai Gapang Sabang'
      },
      {
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCdpDvtBo3CSaDCPlnjTBIRDbH6s7Ikf9UfSm49cGPDNjoGmH2vCOlPzKSvDI59HHrtzuarjQzc39Ri2spFlNEc_a5Bug29lVh2t2ILcZ-ORa4F3hYJJpOHQVwUDXvLTIwM-j5542r8txqqdlxdu4A_OGggUUjGhes3UJFbMfG8fOATRVit6ihP9LagJGWXHC_i3QK4YLZFDMEQerQtlnP2znWQd9isALx8J3-275FK5lA8IVNahDjQI_pvrAgajt_M3-1WZpRJDWY',
        alt: 'Pelabuhan Sabang'
      }
    ],
    timer: null,
    init() {
      this.timer = setInterval(() => this.next(), 6000);
    },
    next() {
      this.current = (this.current + 1) % this.slides.length;
    },
    prev() {
      this.current = (this.current - 1 + this.slides.length) % this.slides.length;
    }
  }
}

function capaianCarousel() {
  return {
    current: 0,
    total: 3,
    get visibleCount() {
      return window.innerWidth >= 768 ? 2 : 1;
    },
    get maxIndex() {
      return Math.max(0, this.total - this.visibleCount);
    },
    next() {
      if (this.current < this.maxIndex) this.current++;
      else this.current = 0;
    },
    prev() {
      if (this.current > 0) this.current--;
      else this.current = this.maxIndex;
    }
  }
}
</script>

</body>
</html>
