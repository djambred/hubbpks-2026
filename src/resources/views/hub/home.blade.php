@extends('hub.layouts.app')

@section('title', 'BPKS Sabang — Kawasan Perdagangan Bebas dan Pelabuhan Bebas Sabang')

@section('alpine-data', "bpksApp()")

@section('main-class', '')

@section('content')

{{-- ===== HERO CAROUSEL ===== --}}
<section class="relative min-h-[100vh] flex items-center overflow-hidden" x-data="heroCarousel()">
  <template x-for="(slide, i) in slides" :key="i">
    <div class="absolute inset-0 hero-slide" :class="current === i ? 'opacity-100 z-10' : 'opacity-0 z-0'">
      <img :alt="slide.alt" class="w-full h-full object-cover scale-105" :src="slide.img" :style="current === i && 'animation: slowZoom 8s ease-out forwards'" />
      <div class="absolute inset-0 bg-gradient-to-r from-primary/90 via-primary/50 to-primary/20"></div>
    </div>
  </template>

  <div class="relative z-20 max-w-[1440px] mx-auto px-6 lg:px-12 w-full pt-32 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
          <span class="w-2 h-2 bg-secondary-fixed rounded-full animate-pulse"></span>
          <span class="text-white/90 text-xs font-semibold">Titik Nol Indonesia — Gerbang Barat Nusantara</span>
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-display font-extrabold text-white leading-[1.08] tracking-tighter mb-6">
          Kawasan Perdagangan Bebas <span class="text-secondary-fixed">&amp; Pelabuhan Bebas</span> Sabang
        </h1>
        <p class="text-lg text-white/75 mb-8 leading-relaxed max-w-lg">
          Mengakselerasi potensi maritim, pariwisata, dan kepelabuhanan melalui tiga pilar strategis pengembangan kawasan.
        </p>
        <div class="flex flex-wrap gap-3">
          <a href="{{ route('hub.kegiatanutama') }}" class="inline-flex items-center gap-2 bg-white text-primary px-6 py-3.5 rounded-xl font-bold text-sm hover:bg-primary-fixed transition-all shadow-lg shadow-black/10">
            Kegiatan Utama <span class="material-symbols-outlined text-base">arrow_forward</span>
          </a>
          <a href="{{ route('hub.capaian') }}" class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white border border-white/20 px-6 py-3.5 rounded-xl font-bold text-sm hover:bg-white/20 transition-all">
            Lihat Capaian
          </a>
        </div>
      </div>

      {{-- Hero Stat Cards --}}
      <div class="hidden lg:grid grid-cols-2 gap-4">
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-secondary-fixed text-lg">trending_up</span></div>
            <span class="text-white/60 text-xs font-semibold uppercase tracking-wider">Investasi</span>
          </div>
          <div class="text-2xl font-extrabold text-white mb-0.5">Rp 1,2 T</div>
          <p class="text-white/50 text-xs">Realisasi 2024 — 77,3%</p>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-secondary-fixed text-lg">directions_boat</span></div>
            <span class="text-white/60 text-xs font-semibold uppercase tracking-wider">Pelabuhan</span>
          </div>
          <div class="text-2xl font-extrabold text-white mb-0.5">276</div>
          <p class="text-white/50 text-xs">Layanan 2024 — 230%</p>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-secondary-fixed text-lg">groups</span></div>
            <span class="text-white/60 text-xs font-semibold uppercase tracking-wider">Wisatawan</span>
          </div>
          <div class="text-2xl font-extrabold text-white mb-0.5">366 rb</div>
          <p class="text-white/50 text-xs">Kunjungan — 122%</p>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-secondary-fixed text-lg">account_balance</span></div>
            <span class="text-white/60 text-xs font-semibold uppercase tracking-wider">Aset BMN</span>
          </div>
          <div class="text-2xl font-extrabold text-white mb-0.5">40</div>
          <p class="text-white/50 text-xs">Dikerjasamakan — 42,11%</p>
        </div>
      </div>
    </div>
  </div>

  {{-- Hero controls --}}
  <div class="absolute bottom-8 left-6 lg:left-12 z-20 flex items-center gap-3">
    <div class="flex gap-2">
      <template x-for="(s,i) in slides" :key="'dot'+i">
        <button @click="current = i" class="h-1.5 rounded-full transition-all" :class="current === i ? 'bg-white w-10' : 'bg-white/30 w-6'"></button>
      </template>
    </div>
  </div>
  <div class="absolute bottom-8 right-6 lg:right-12 z-20 flex items-center gap-2">
    <button @click="prev()" class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-sm border border-white/15 flex items-center justify-center text-white hover:bg-white/20 transition-all">
      <span class="material-symbols-outlined text-lg">chevron_left</span>
    </button>
    <button @click="next()" class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-sm border border-white/15 flex items-center justify-center text-white hover:bg-white/20 transition-all">
      <span class="material-symbols-outlined text-lg">chevron_right</span>
    </button>
  </div>
</section>

{{-- ===== SEKILAS BPKS — Quick Numbers ===== --}}
<section class="py-6 bg-white border-b border-outline-variant/10 relative -mt-1 z-30">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-4 text-center">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-primary-fixed rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-primary text-lg">flag</span></div>
        <div class="text-left">
          <span class="text-xs text-on-surface-variant">Didirikan</span>
          <span class="block text-sm font-bold text-primary">2000</span>
        </div>
      </div>
      <div class="w-px h-8 bg-outline-variant/20 hidden md:block"></div>
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-secondary-container rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-on-secondary-container text-lg">public</span></div>
        <div class="text-left">
          <span class="text-xs text-on-surface-variant">Luas Kawasan</span>
          <span class="block text-sm font-bold text-primary">393 km²</span>
        </div>
      </div>
      <div class="w-px h-8 bg-outline-variant/20 hidden md:block"></div>
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gold-light rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-gold text-lg">apartment</span></div>
        <div class="text-left">
          <span class="text-xs text-on-surface-variant">Proyek Aktif</span>
          <span class="block text-sm font-bold text-primary">3 Pilar</span>
        </div>
      </div>
      <div class="w-px h-8 bg-outline-variant/20 hidden md:block"></div>
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-accent-light rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-accent text-lg">verified</span></div>
        <div class="text-left">
          <span class="text-xs text-on-surface-variant">IKSS 2024</span>
          <span class="block text-sm font-bold text-secondary">104% Tercapai</span>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== EXECUTIVE SUMMARY — DASHBOARD MANAJEMEN ===== --}}
<section class="py-16 lg:py-20 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4 reveal">
      <div>
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-2 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Dashboard Eksekutif
        </p>
        <h2 class="text-2xl md:text-3xl font-extrabold text-primary tracking-tighter">Ringkasan Kinerja Kawasan</h2>
      </div>
      <span class="text-xs text-on-surface-variant bg-surface-container px-3 py-1.5 rounded-full">Data per Q4 2024</span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 reveal">
      {{-- KPI 1 --}}
      <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <div class="w-9 h-9 bg-primary-fixed rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-primary text-lg">speed</span></div>
          <span class="text-xs font-bold text-secondary bg-secondary-container px-2 py-0.5 rounded-full flex items-center gap-0.5"><span class="material-symbols-outlined text-[10px]">arrow_upward</span>104%</span>
        </div>
        <span class="text-2xl font-extrabold text-primary block">78</span>
        <span class="text-xs text-on-surface-variant">Skor IKSS <span class="text-on-surface-variant/50">/ target 75</span></span>
      </div>
      {{-- KPI 2 --}}
      <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <div class="w-9 h-9 bg-secondary-container rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-on-secondary-container text-lg">trending_up</span></div>
          <span class="text-xs font-bold text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">77,3%</span>
        </div>
        <span class="text-2xl font-extrabold text-primary block">Rp 1,2 T</span>
        <span class="text-xs text-on-surface-variant">Investasi <span class="text-on-surface-variant/50">/ Rp 1,55 T</span></span>
      </div>
      {{-- KPI 3 --}}
      <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <div class="w-9 h-9 bg-secondary-container rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-on-secondary-container text-lg">directions_boat</span></div>
          <span class="text-xs font-bold text-secondary bg-secondary-container px-2 py-0.5 rounded-full flex items-center gap-0.5"><span class="material-symbols-outlined text-[10px]">arrow_upward</span>230%</span>
        </div>
        <span class="text-2xl font-extrabold text-primary block">276</span>
        <span class="text-xs text-on-surface-variant">Layanan Pelabuhan <span class="text-on-surface-variant/50">/ 120</span></span>
      </div>
      {{-- KPI 4 --}}
      <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <div class="w-9 h-9 bg-gold-light rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-gold text-lg">account_balance</span></div>
          <span class="text-xs font-bold text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">42,11%</span>
        </div>
        <span class="text-2xl font-extrabold text-primary block">40 <span class="text-base font-bold text-on-surface-variant">/ 95</span></span>
        <span class="text-xs text-on-surface-variant">Aset BMN Aktif <span class="text-on-surface-variant/50">/ target 50%</span></span>
      </div>
    </div>

    {{-- Quick comparison row --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 reveal">
      <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-secondary-container rounded-xl flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-secondary-container">groups</span></div>
        <div>
          <span class="text-lg font-extrabold text-primary">366 rb</span>
          <span class="text-xs text-on-surface-variant block">Wisatawan 2024 — <span class="text-secondary font-bold">122%</span></span>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-primary-fixed rounded-xl flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-primary">payments</span></div>
        <div>
          <span class="text-lg font-extrabold text-primary">80,2%</span>
          <span class="text-xs text-on-surface-variant block">Pagu Anggaran Terserap</span>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-accent-light rounded-xl flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-accent">construction</span></div>
        <div>
          <span class="text-lg font-extrabold text-primary">3 Pilar</span>
          <span class="text-xs text-on-surface-variant block">Proyek Aktif — Renstra 2025–2029</span>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== MENGAPA SABANG? ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      <div class="reveal">
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Tentang Kawasan
        </p>
        <h2 class="text-3xl md:text-4xl lg:text-display-sm font-extrabold text-primary tracking-tighter mb-6">Mengapa Sabang?</h2>
        <p class="text-on-surface-variant text-lg leading-relaxed mb-8">
          Sabang memegang peran strategis sebagai titik nol Indonesia dan jalur penting di lintasan perdagangan dunia. Dengan posisi geografis yang unik serta kekayaan potensi maritim dan pariwisata, pengembangan kawasan ini menjadi langkah penting dalam pemerataan pembangunan nasional.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
          <div class="flex items-start gap-3 p-4 bg-surface-container-low rounded-xl">
            <span class="material-symbols-outlined text-secondary mt-0.5">check_circle</span>
            <div><span class="text-sm font-bold text-on-surface block">Posisi Strategis</span><span class="text-xs text-on-surface-variant">Pintu gerbang Selat Malaka &amp; jalur pelayaran internasional</span></div>
          </div>
          <div class="flex items-start gap-3 p-4 bg-surface-container-low rounded-xl">
            <span class="material-symbols-outlined text-secondary mt-0.5">check_circle</span>
            <div><span class="text-sm font-bold text-on-surface block">Kawasan Khusus</span><span class="text-xs text-on-surface-variant">Status perdagangan &amp; pelabuhan bebas berdasarkan UU</span></div>
          </div>
          <div class="flex items-start gap-3 p-4 bg-surface-container-low rounded-xl">
            <span class="material-symbols-outlined text-secondary mt-0.5">check_circle</span>
            <div><span class="text-sm font-bold text-on-surface block">Potensi Maritim</span><span class="text-xs text-on-surface-variant">Kekayaan laut, terumbu karang, dan budidaya perikanan</span></div>
          </div>
          <div class="flex items-start gap-3 p-4 bg-surface-container-low rounded-xl">
            <span class="material-symbols-outlined text-secondary mt-0.5">check_circle</span>
            <div><span class="text-sm font-bold text-on-surface block">Destinasi Wisata</span><span class="text-xs text-on-surface-variant">Wisata bahari, sejarah, dan eco-tourism berkelas dunia</span></div>
          </div>
        </div>
        <a href="{{ route('hub.kegiatanutama') }}" class="inline-flex items-center gap-2 text-primary font-bold text-sm hover:underline">
          Pelajari kegiatan kami <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
      </div>
      <div class="reveal reveal-delay-2 relative">
        <div class="relative rounded-3xl overflow-hidden shadow-2xl h-[480px]">
          <img alt="Sabang aerial view" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZ1wdjcEy_GI74-D22T0oQTCazHM7f6pYOUfT1KUxIw9FbDhGqufHLvMbLeHubxrp0U-ys9G6Gm3LnhFZ0OEausLtZwmKtBlie-Zf21wHqQKib1B8aK2uorz7R1bQyu4kgeO9mtRtPebFqGumyndXCTXfZDl1QXM0Bq2dRKurVxrDgY6udM-yB36eWt3MP1DXn2uz4x6nzWfJiGoYWikJ70sZ07Z5MkOZTzXuhUv6B5aheT4FWYR2FeGFiPPNKOQQD7xSBU2D1vug"/>
          <div class="absolute inset-0 bg-gradient-to-t from-primary/40 to-transparent"></div>
        </div>
        {{-- Floating badge --}}
        <div class="absolute -bottom-4 -left-4 lg:-left-8 bg-white rounded-2xl p-5 shadow-xl border border-outline-variant/10">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-secondary-container rounded-xl flex items-center justify-center">
              <span class="material-symbols-outlined text-on-secondary-container text-2xl filled">eco</span>
            </div>
            <div>
              <span class="text-xs text-on-surface-variant">Renstra 2025–2029</span>
              <span class="block text-lg font-extrabold text-primary">5 Tahap</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== KEGIATAN UTAMA (Tiga Pilar) ===== --}}
<section id="kegiatan" class="py-20 lg:py-28 bg-surface-container-low">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-16 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Fokus Pengembangan <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Tiga Pilar Kegiatan Utama</h2>
      <p class="text-on-surface-variant max-w-xl mx-auto">Program strategis yang saling terintegrasi untuk pertumbuhan kawasan Sabang yang inklusif dan berkelanjutan.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

      <a href="/ptks" class="reveal reveal-delay-1 group relative h-[520px] overflow-hidden rounded-3xl shadow-lg transition-all hover:-translate-y-2 hover:shadow-2xl">
        <img alt="Pariwisata Sabang" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJOVQzTgTEL7EXAGMzIh-wFlTGu_ZQ9dLvZ562LOewoFXhSfsm8lFqjOYOxWctAJt8RyhVLi2LNxEKHfgE7RhC9_YRXg0jb46gomTsQG-dRV7uExJOjz94jECzmy9ilO5cj9N5on6AGv84q-eEIU0kCHaCAKaw2N_GUWcKh2W64lDiJyqFExn5Dxd2d8jGsVFTQjDhwmW9_gF5yZeug15QjKistrkhL-6FyD4cZf32Mg-Tsr3W9RXGHcqbTz2u3Z0gn2G2F558O8E"/>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/95 via-primary/40 to-transparent"></div>
        <div class="absolute top-6 left-6"><span class="bg-white/20 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/10">01 — Pariwisata</span></div>
        <div class="absolute bottom-0 p-8 w-full">
          <span class="material-symbols-outlined text-secondary-fixed text-3xl mb-3">beach_access</span>
          <h3 class="text-xl font-bold text-white mb-2">Pengembangan Pariwisata Terintegrasi (PTKS)</h3>
          <p class="text-white/70 text-sm mb-4">Destinasi wisata kelas dunia — konservasi terumbu karang, resort ramah lingkungan, dan eco-tourism.</p>
          <div class="flex items-center justify-between">
            <span class="inline-flex items-center gap-1 text-secondary-fixed font-semibold text-sm group-hover:underline">Selengkapnya <span class="material-symbols-outlined text-base">arrow_forward</span></span>
            <span class="text-white/40 text-xs">366 rb wisatawan</span>
          </div>
        </div>
      </a>

      <a href="/pks" class="reveal reveal-delay-2 group relative h-[520px] overflow-hidden rounded-3xl shadow-lg transition-all hover:-translate-y-2 hover:shadow-2xl">
        <img alt="Kepelabuhanan Sabang" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCdpDvtBo3CSaDCPlnjTBIRDbH6s7Ikf9UfSm49cGPDNjoGmH2vCOlPzKSvDI59HHrtzuarjQzc39Ri2spFlNEc_a5Bug29lVh2t2ILcZ-ORa4F3hYJJpOHQVwUDXvLTIwM-j5542r8txqqdlxdu4A_OGggUUjGhes3UJFbMfG8fOATRVit6ihP9LagJGWXHC_i3QK4YLZFDMEQerQtlnP2znWQd9isALx8J3-275FK5lA8IVNahDjQI_pvrAgajt_M3-1WZpRJDWY"/>
        <div class="absolute inset-0 bg-gradient-to-t from-primary-container/95 via-primary/40 to-transparent"></div>
        <div class="absolute top-6 left-6"><span class="bg-white/20 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/10">02 — Kepelabuhanan</span></div>
        <div class="absolute bottom-0 p-8 w-full">
          <span class="material-symbols-outlined text-secondary-fixed text-3xl mb-3">directions_boat</span>
          <h3 class="text-xl font-bold text-white mb-2">Pengembangan Kepelabuhanan (PKS)</h3>
          <p class="text-white/70 text-sm mb-4">Transformasi Teluk Sabang menjadi pusat logistik internasional di rute pelayaran Selat Malaka.</p>
          <div class="flex items-center justify-between">
            <span class="inline-flex items-center gap-1 text-secondary-fixed font-semibold text-sm group-hover:underline">Selengkapnya <span class="material-symbols-outlined text-base">arrow_forward</span></span>
            <span class="text-white/40 text-xs">276 layanan</span>
          </div>
        </div>
      </a>

      <a href="/ppbk" class="reveal reveal-delay-3 group relative h-[520px] overflow-hidden rounded-3xl shadow-lg transition-all hover:-translate-y-2 hover:shadow-2xl">
        <img alt="Perikanan Sabang" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBImZ1cUlna1eSRCktwCAiPe2kPYRMtMY51cBXGBjbiaUD0Viv8ss5EHoJJ1x_4OKWgecmpfn7PkwYnvxqD_EhjkymUfc7zqAsjpns4NZLRSe-wuPCRlhWfvreDKxp1aSt14QWkHt3Sc6yxZ22FbZjLmoDTM2YqTxfiiXG2x_Q3gIqnhpq-ESHVrD-TkPRxZpQeGF0FEmAxMRDF7hnD2jOrOEWVhMHjGqqmEGngtQBZelXjhOQb42cHv_6zKqMdG62AXusJ2P943zE"/>
        <div class="absolute inset-0 bg-gradient-to-t from-on-primary-fixed-variant/95 via-primary/40 to-transparent"></div>
        <div class="absolute top-6 left-6"><span class="bg-white/20 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/10">03 — Perikanan</span></div>
        <div class="absolute bottom-0 p-8 w-full">
          <span class="material-symbols-outlined text-secondary-fixed text-3xl mb-3">set_meal</span>
          <h3 class="text-xl font-bold text-white mb-2">Pelabuhan Perikanan &amp; Budidaya Kelautan (PPBK)</h3>
          <p class="text-white/70 text-sm mb-4">Modernisasi industri perikanan melalui Integrated Cold Storage dan tata kelola nelayan lokal.</p>
          <div class="flex items-center justify-between">
            <span class="inline-flex items-center gap-1 text-secondary-fixed font-semibold text-sm group-hover:underline">Selengkapnya <span class="material-symbols-outlined text-base">arrow_forward</span></span>
            <span class="text-white/40 text-xs">500 ton cold storage</span>
          </div>
        </div>
      </a>

    </div>
  </div>
</section>

{{-- ===== PETA PROYEK STRATEGIS ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      {{-- Left: info --}}
      <div class="reveal">
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Lokasi Proyek
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-6">Peta Proyek Strategis</h2>
        <p class="text-on-surface-variant text-base leading-relaxed mb-8">Sebaran proyek pengembangan kawasan di Pulau Weh, Pulau Breuh, Pulau Nasi, dan sekitarnya.</p>

        <div class="space-y-3">
          <div class="flex items-start gap-3 p-3 bg-white rounded-xl border border-outline-variant/10 shadow-sm">
            <div class="w-4 h-4 bg-[#22c55e] rounded-full mt-0.5 shrink-0"></div>
            <div>
              <span class="text-sm font-bold text-on-surface block">Pariwisata</span>
              <span class="text-xs text-on-surface-variant">Eco-tourism, resort, konservasi terumbu karang</span>
            </div>
          </div>
          <div class="flex items-start gap-3 p-3 bg-white rounded-xl border border-outline-variant/10 shadow-sm">
            <div class="w-4 h-4 bg-[#3b82f6] rounded-full mt-0.5 shrink-0"></div>
            <div>
              <span class="text-sm font-bold text-on-surface block">Kepelabuhanan</span>
              <span class="text-xs text-on-surface-variant">Logistik, terminal cruise, dermaga modern</span>
            </div>
          </div>
          <div class="flex items-start gap-3 p-3 bg-white rounded-xl border border-outline-variant/10 shadow-sm">
            <div class="w-4 h-4 bg-[#ef4444] rounded-full mt-0.5 shrink-0"></div>
            <div>
              <span class="text-sm font-bold text-on-surface block">Perikanan &amp; Kelautan</span>
              <span class="text-xs text-on-surface-variant">Cold storage, pelabuhan perikanan, budidaya</span>
            </div>
          </div>
          <div class="flex items-start gap-3 p-3 bg-white rounded-xl border border-outline-variant/10 shadow-sm">
            <div class="w-4 h-4 bg-[#f59e0b] rounded-full mt-0.5 shrink-0"></div>
            <div>
              <span class="text-sm font-bold text-on-surface block">Infrastruktur Penunjang</span>
              <span class="text-xs text-on-surface-variant">Jalan, jembatan, utilitas kawasan</span>
            </div>
          </div>
        </div>

        <div class="mt-6 p-3 bg-surface-container-low rounded-xl">
          <span class="text-[10px] text-on-surface-variant font-semibold uppercase tracking-widest block mb-1">Cakupan Kawasan</span>
          <span class="text-xs text-on-surface-variant">Pulau Weh · Pulau Breuh · Pulau Nasi · perairan sekitar</span>
        </div>
      </div>

      {{-- Right: map --}}
      <div class="lg:col-span-2 reveal reveal-delay-2">
        <div id="project-map" class="w-full h-[500px] rounded-3xl border border-outline-variant/10 shadow-lg z-0"></div>
      </div>
    </div>
  </div>
</section>

{{-- ===== REALISASI KEUANGAN ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 items-center">
      <div class="lg:col-span-2 reveal">
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Transparansi Data
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-6">Realisasi Keuangan</h2>
        <p class="text-on-surface-variant text-base leading-relaxed mb-6">
          Kami berkomitmen terhadap transparansi pengelolaan anggaran. Data ini menunjukkan progres penyerapan anggaran kawasan Sabang tahun berjalan.
        </p>
        <div class="p-4 bg-accent-light rounded-xl border border-accent/10 flex items-start gap-3">
          <span class="material-symbols-outlined text-accent mt-0.5">info</span>
          <p class="text-xs text-on-surface-variant leading-relaxed">Data diperbarui secara berkala berdasarkan laporan realisasi anggaran resmi BPKS Sabang.</p>
        </div>
      </div>
      <div class="lg:col-span-3 reveal reveal-delay-2">
        <div class="bg-white rounded-3xl p-8 shadow-lg border border-outline-variant/10">
          <div class="space-y-8">
            <div>
              <div class="flex items-center justify-between mb-3">
                <div>
                  <span class="text-sm font-bold text-on-surface">Pagu Anggaran</span>
                  <span class="text-xs text-on-surface-variant ml-2">Total alokasi tersedia</span>
                </div>
                <span class="text-3xl font-extrabold text-primary" data-counter data-target="80.2" data-suffix="%">0%</span>
              </div>
              <div class="w-full bg-surface-container rounded-full h-5 overflow-hidden">
                <div class="bg-gradient-to-r from-primary to-surface-tint h-5 rounded-full animate-bar relative" style="width: 80.2%">
                  <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-white">80,2%</span>
                </div>
              </div>
            </div>
            <div>
              <div class="flex items-center justify-between mb-3">
                <div>
                  <span class="text-sm font-bold text-on-surface">Realisasi Belanja</span>
                  <span class="text-xs text-on-surface-variant ml-2">Anggaran terserap</span>
                </div>
                <span class="text-3xl font-extrabold text-secondary" data-counter data-target="19.8" data-suffix="%">0%</span>
              </div>
              <div class="w-full bg-surface-container rounded-full h-5 overflow-hidden">
                <div class="bg-gradient-to-r from-secondary to-on-secondary-container h-5 rounded-full animate-bar relative" style="width: 19.8%">
                  <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-white">19,8%</span>
                </div>
              </div>
            </div>
          </div>
          <div class="mt-8 pt-6 border-t border-outline-variant/10 grid grid-cols-3 gap-4 text-center">
            <div>
              <span class="text-xs text-on-surface-variant block">Sisa Pagu</span>
              <span class="text-lg font-extrabold text-on-surface">60,4%</span>
            </div>
            <div>
              <span class="text-xs text-on-surface-variant block">Tahun Anggaran</span>
              <span class="text-lg font-extrabold text-on-surface">2025</span>
            </div>
            <div>
              <span class="text-xs text-on-surface-variant block">Status</span>
              <span class="text-lg font-extrabold text-secondary">Berjalan</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== CAPAIAN TERKINI (Carousel) ===== --}}
<section class="py-20 lg:py-28 bg-surface-container-low overflow-hidden">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12" x-data="capaianCarousel()">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 reveal">
      <div>
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Pencapaian
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Capaian Terkini IKSS</h2>
        <p class="text-on-surface-variant max-w-lg">Indikator Kinerja Sasaran Strategis menunjukkan progres nyata dan terukur dalam pengembangan Kawasan Sabang.</p>
      </div>
      <div class="flex items-center gap-3">
        <button @click="prev()" class="w-11 h-11 rounded-xl border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:border-primary transition-all">
          <span class="material-symbols-outlined text-lg">chevron_left</span>
        </button>
        <button @click="next()" class="w-11 h-11 rounded-xl border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:border-primary transition-all">
          <span class="material-symbols-outlined text-lg">chevron_right</span>
        </button>
      </div>
    </div>

    <div class="overflow-hidden">
      <div class="flex gap-6 capaian-track" :style="'transform: translateX(-' + (current * (100 / visibleCount)) + '%)'">

        <div class="min-w-full md:min-w-[calc(50%-12px)] bg-white rounded-3xl p-8 border border-outline-variant/10 shadow-sm shrink-0">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-primary">Capaian I</h3>
            <span class="bg-secondary-container text-on-secondary-container text-xs font-bold px-3 py-1 rounded-full">3 Indikator</span>
          </div>
          <ol class="space-y-5 text-sm text-on-surface">
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">1</span><div><span class="font-bold">IKSS — Skor 78</span><br/><span class="text-on-surface-variant">Meningkat dari target 75, percepatan progres lintas sektor.</span></div></li>
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">2</span><div><span class="font-bold">Infrastruktur Pelabuhan +35%</span><br/><span class="text-on-surface-variant">Penambahan fasilitas bongkar muat modern di dermaga.</span></div></li>
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">3</span><div><span class="font-bold">Wisatawan Mancanegara +22%</span><br/><span class="text-on-surface-variant">Kunjungan naik signifikan dibanding periode sebelumnya.</span></div></li>
          </ol>
        </div>

        <div class="min-w-full md:min-w-[calc(50%-12px)] bg-white rounded-3xl p-8 border border-outline-variant/10 shadow-sm shrink-0">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-primary">Capaian II</h3>
            <span class="bg-secondary-container text-on-secondary-container text-xs font-bold px-3 py-1 rounded-full">3 Indikator</span>
          </div>
          <ol class="space-y-5 text-sm text-on-surface">
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">1</span><div><span class="font-bold">Investasi Rp 1,2 T — 77,3%</span><br/><span class="text-on-surface-variant">Realisasi dari berbagai sektor unggulan kawasan.</span></div></li>
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">2</span><div><span class="font-bold">Cold Storage 500 Ton</span><br/><span class="text-on-surface-variant">Beroperasi penuh mendukung ekspor hasil perikanan.</span></div></li>
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">3</span><div><span class="font-bold">3 Sertifikasi Eco-Tourism</span><br/><span class="text-on-surface-variant">Destinasi wisata bersertifikat ramah lingkungan internasional.</span></div></li>
          </ol>
        </div>

        <div class="min-w-full md:min-w-[calc(50%-12px)] bg-white rounded-3xl p-8 border border-outline-variant/10 shadow-sm shrink-0">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-primary">Capaian III</h3>
            <span class="bg-secondary-container text-on-secondary-container text-xs font-bold px-3 py-1 rounded-full">3 Indikator</span>
          </div>
          <ol class="space-y-5 text-sm text-on-surface">
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">1</span><div><span class="font-bold">Kepelabuhanan 230%</span><br/><span class="text-on-surface-variant">276 layanan terealisasi dari target 120 layanan.</span></div></li>
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">2</span><div><span class="font-bold">Aset BMN — 42,11%</span><br/><span class="text-on-surface-variant">40 dari 95 aset potensial telah dikerjasamakan.</span></div></li>
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">3</span><div><span class="font-bold">SDM Lokal — 1.200 Orang</span><br/><span class="text-on-surface-variant">Pelatihan vokasi maritim untuk tenaga kerja di kawasan.</span></div></li>
          </ol>
        </div>

      </div>
    </div>

    <div class="text-center mt-10 reveal">
      <a href="{{ route('hub.capaian') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary px-7 py-3.5 rounded-xl font-bold text-sm hover:bg-primary-container transition-all shadow-lg shadow-primary/20">
        Lihat Detail Capaian <span class="material-symbols-outlined text-base">arrow_forward</span>
      </a>
    </div>
  </div>
</section>

{{-- ===== STATISTIK KINERJA TERKINI ===== --}}
<section id="statistik" class="py-20 lg:py-28 bg-primary text-white overflow-hidden relative">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="text-center mb-16 reveal">
      <p class="text-secondary-fixed font-bold text-xs uppercase tracking-widest mb-3">Data Terbuka</p>
      <h2 class="text-3xl md:text-4xl font-extrabold tracking-tighter mb-3">Statistik Kinerja Terkini</h2>
      <p class="text-white/60 max-w-lg mx-auto">Akses data kinerja kawasan secara terbuka dan transparan. Klik untuk melihat detail masing-masing indikator.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      <a href="{{ route('hub.stat.investasi') }}" class="stat-card bg-white/8 backdrop-blur-xl rounded-3xl p-8 border border-white/10 group block reveal reveal-delay-1">
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-primary-fixed-dim">trending_up</span></div>
            <span class="text-white/50 text-xs font-semibold uppercase tracking-wider">2024</span>
          </div>
          <span class="material-symbols-outlined text-white/30 group-hover:text-secondary-fixed group-hover:translate-x-1 transition-all">arrow_forward</span>
        </div>
        <div class="relative w-36 h-36 mx-auto mb-6">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="rgba(255,255,255,0.08)" stroke-width="10"/>
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="#a7c8ff" stroke-width="10" stroke-dasharray="326.73" stroke-dashoffset="74.17" stroke-linecap="round" class="donut-ring"/>
          </svg>
          <div class="absolute inset-0 flex flex-col items-center justify-center">
            <span class="text-3xl font-extrabold">77,3%</span>
            <span class="text-xs text-white/40">capaian</span>
          </div>
        </div>
        <h3 class="text-lg font-bold text-center mb-1">Data Realisasi Investasi</h3>
        <p class="text-white/40 text-xs text-center">Rp 1,2 T dari target Rp 1,55 T</p>
      </a>

      <a href="{{ route('hub.stat.jasa-pelabuhan') }}" class="stat-card bg-white/8 backdrop-blur-xl rounded-3xl p-8 border border-white/10 group block reveal reveal-delay-2">
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-secondary-fixed-dim">directions_boat</span></div>
            <span class="text-white/50 text-xs font-semibold uppercase tracking-wider">2024</span>
          </div>
          <span class="material-symbols-outlined text-white/30 group-hover:text-secondary-fixed group-hover:translate-x-1 transition-all">arrow_forward</span>
        </div>
        <div class="relative w-36 h-36 mx-auto mb-6">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="rgba(255,255,255,0.08)" stroke-width="10"/>
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="#66df75" stroke-width="10" stroke-dasharray="326.73" stroke-dashoffset="0" stroke-linecap="round" class="donut-ring"/>
          </svg>
          <div class="absolute inset-0 flex flex-col items-center justify-center">
            <span class="text-3xl font-extrabold">230%</span>
            <span class="text-xs text-white/40">capaian</span>
          </div>
        </div>
        <h3 class="text-lg font-bold text-center mb-1">Jasa Kepelabuhanan</h3>
        <p class="text-white/40 text-xs text-center">276 layanan dari target 120</p>
      </a>

      <a href="{{ route('hub.stat.jasa-aset') }}" class="stat-card bg-white/8 backdrop-blur-xl rounded-3xl p-8 border border-white/10 group block reveal reveal-delay-3">
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-secondary-fixed">account_balance</span></div>
            <span class="text-white/50 text-xs font-semibold uppercase tracking-wider">2024</span>
          </div>
          <span class="material-symbols-outlined text-white/30 group-hover:text-secondary-fixed group-hover:translate-x-1 transition-all">arrow_forward</span>
        </div>
        <div class="relative w-36 h-36 mx-auto mb-6">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="rgba(255,255,255,0.08)" stroke-width="10"/>
            <circle cx="60" cy="60" r="52" fill="transparent" stroke="#83fc8e" stroke-width="10" stroke-dasharray="326.73" stroke-dashoffset="189.5" stroke-linecap="round" class="donut-ring"/>
          </svg>
          <div class="absolute inset-0 flex flex-col items-center justify-center">
            <span class="text-3xl font-extrabold">42,1%</span>
            <span class="text-xs text-white/40">realisasi</span>
          </div>
        </div>
        <h3 class="text-lg font-bold text-center mb-1">Pemanfaatan Aset BMN</h3>
        <p class="text-white/40 text-xs text-center">40 dari 95 aset dikerjasamakan</p>
      </a>

    </div>
  </div>
</section>

{{-- ===== BERITA & PENGUMUMAN (Placeholder) ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 reveal">
      <div>
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Informasi
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter">Berita &amp; Pengumuman</h2>
      </div>
      <a href="#" class="text-sm font-bold text-primary hover:underline flex items-center gap-1 mt-4 md:mt-0">
        Lihat semua <span class="material-symbols-outlined text-base">arrow_forward</span>
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @php
        $news = [
          ['date' => '15 Apr 2026', 'cat' => 'Proyek', 'title' => 'Terminal Cruise Sabang Capai 60% — Progres Pembangunan Jetty', 'desc' => 'Pembangunan fasilitas Yacht Club dan Yacht Repairing Service terus berjalan sesuai target timeline.'],
          ['date' => '08 Apr 2026', 'cat' => 'Investasi', 'title' => 'Target Investasi 2026: Rp 2 Triliun untuk Pariwisata & Logistik', 'desc' => 'BPKS menetapkan target ambisius dengan fokus pada sektor pariwisata terintegrasi dan pelabuhan bebas.'],
          ['date' => '01 Apr 2026', 'cat' => 'Capaian', 'title' => 'IKSS Triwulan I: Skor 78 — Melampaui Target Tahunan', 'desc' => 'Indeks Kinerja Sasaran Strategis menunjukkan percepatan progres di seluruh sektor kawasan.'],
        ];
      @endphp
      @foreach($news as $i => $item)
      <article class="reveal reveal-delay-{{ $i+1 }} bg-white rounded-2xl border border-outline-variant/10 overflow-hidden shadow-sm hover:shadow-lg transition-all group">
        <div class="h-48 bg-surface-container flex items-center justify-center">
          <span class="material-symbols-outlined text-5xl text-outline-variant/30">article</span>
        </div>
        <div class="p-6">
          <div class="flex items-center gap-3 mb-3">
            <span class="text-xs text-on-surface-variant">{{ $item['date'] }}</span>
            <span class="w-1 h-1 bg-outline-variant rounded-full"></span>
            <span class="text-xs font-bold text-secondary">{{ $item['cat'] }}</span>
          </div>
          <h3 class="text-base font-bold text-on-surface mb-2 group-hover:text-primary transition-colors line-clamp-2">{{ $item['title'] }}</h3>
          <p class="text-sm text-on-surface-variant line-clamp-2">{{ $item['desc'] }}</p>
        </div>
      </article>
      @endforeach
    </div>
  </div>
</section>

@endsection

@push('styles')
<style>
@keyframes slowZoom { from { transform: scale(1.05); } to { transform: scale(1); } }
</style>
@endpush

@section('scripts')
<script>
function bpksApp() {
  return { lang: 'ID', mobileMenu: false }
}

function heroCarousel() {
  return {
    current: 0,
    slides: [
      { img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAZ1wdjcEy_GI74-D22T0oQTCazHM7f6pYOUfT1KUxIw9FbDhGqufHLvMbLeHubxrp0U-ys9G6Gm3LnhFZ0OEausLtZwmKtBlie-Zf21wHqQKib1B8aK2uorz7R1bQyu4kgeO9mtRtPebFqGumyndXCTXfZDl1QXM0Bq2dRKurVxrDgY6udM-yB36eWt3MP1DXn2uz4x6nzWfJiGoYWikJ70sZ07Z5MkOZTzXuhUv6B5aheT4FWYR2FeGFiPPNKOQQD7xSBU2D1vug', alt: 'Teluk Sabang aerial view' },
      { img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBJOVQzTgTEL7EXAGMzIh-wFlTGu_ZQ9dLvZ562LOewoFXhSfsm8lFqjOYOxWctAJt8RyhVLi2LNxEKHfgE7RhC9_YRXg0jb46gomTsQG-dRV7uExJOjz94jECzmy9ilO5cj9N5on6AGv84q-eEIU0kCHaCAKaw2N_GUWcKh2W64lDiJyqFExn5Dxd2d8jGsVFTQjDhwmW9_gF5yZeug15QjKistrkhL-6FyD4cZf32Mg-Tsr3W9RXGHcqbTz2u3Z0gn2G2F558O8E', alt: 'Pantai Gapang Sabang' },
      { img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCdpDvtBo3CSaDCPlnjTBIRDbH6s7Ikf9UfSm49cGPDNjoGmH2vCOlPzKSvDI59HHrtzuarjQzc39Ri2spFlNEc_a5Bug29lVh2t2ILcZ-ORa4F3hYJJpOHQVwUDXvLTIwM-j5542r8txqqdlxdu4A_OGggUUjGhes3UJFbMfG8fOATRVit6ihP9LagJGWXHC_i3QK4YLZFDMEQerQtlnP2znWQd9isALx8J3-275FK5lA8IVNahDjQI_pvrAgajt_M3-1WZpRJDWY', alt: 'Pelabuhan Sabang' }
    ],
    timer: null,
    init() { this.timer = setInterval(() => this.next(), 7000); },
    next() { this.current = (this.current + 1) % this.slides.length; },
    prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length; }
  }
}

function capaianCarousel() {
  return {
    current: 0, total: 3,
    get visibleCount() { return window.innerWidth >= 768 ? 2 : 1; },
    get maxIndex() { return Math.max(0, this.total - this.visibleCount); },
    next() { this.current = this.current < this.maxIndex ? this.current + 1 : 0; },
    prev() { this.current = this.current > 0 ? this.current - 1 : this.maxIndex; }
  }
}

// === Leaflet Map ===
document.addEventListener('DOMContentLoaded', function () {
  const mapEl = document.getElementById('project-map');
  if (!mapEl || typeof L === 'undefined') return;

  const map = L.map('project-map', {
    center: [5.76, 95.17],
    zoom: 10,
    scrollWheelZoom: false,
    attributionControl: true
  });

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 18
  }).addTo(map);

  function pinIcon(color) {
    return L.divIcon({
      className: '',
      iconSize: [28, 40],
      iconAnchor: [14, 40],
      popupAnchor: [0, -42],
      html: '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="40" viewBox="0 0 28 40">' +
            '<path d="M14 0C6.27 0 0 6.27 0 14c0 10.5 14 26 14 26s14-15.5 14-26C28 6.27 21.73 0 14 0z" fill="' + color + '"/>' +
            '<circle cx="14" cy="14" r="6" fill="#fff"/></svg>'
    });
  }

  var projects = [
    // ============================
    // === PULAU WEH (SABANG) =====
    // ============================
    // Pulau Weh: ~5.83-5.91°N, 95.22-95.34°E
    // -- Pantai utara/barat laut: kluster pariwisata (hijau) --
    { lat: 5.9040, lng: 95.2580, color: '#22c55e', title: 'Pariwisata — Km 0 Indonesia', desc: 'Tugu Km Nol — ikon wisata paling utara Indonesia.', stat: 'Destinasi unggulan' },
    { lat: 5.8960, lng: 95.2430, color: '#22c55e', title: 'Pariwisata — Iboih', desc: 'Kawasan Iboih — snorkeling, diving, penginapan eco-resort.', stat: '366 rb wisatawan · 122%' },
    { lat: 5.8910, lng: 95.2340, color: '#22c55e', title: 'Pariwisata — Pulau Rubiah', desc: 'Taman Laut Rubiah — konservasi terumbu karang & wisata bawah air.', stat: 'Kawasan konservasi' },
    { lat: 5.8870, lng: 95.2490, color: '#22c55e', title: 'Pariwisata — Gapang', desc: 'Pantai Gapang — resort, diving center, wisata pantai.', stat: 'Resort area' },
    { lat: 5.8830, lng: 95.2600, color: '#22c55e', title: 'Pariwisata — Jaboi', desc: 'Sumber air panas Jaboi & wisata alam gunung berapi.', stat: 'Geo-tourism' },
    { lat: 5.8780, lng: 95.2700, color: '#22c55e', title: 'Pariwisata — Anoi Itam', desc: 'Pantai Anoi Itam — wisata pantai pasir hitam, memorial tsunami.', stat: 'Wisata sejarah' },
    { lat: 5.8950, lng: 95.2700, color: '#22c55e', title: 'Pariwisata — Sumur Tiga', desc: 'Pantai Sumur Tiga — wisata keluarga & eco-resort.', stat: 'Family destination' },
    // -- Timur laut: kluster Sabang kota (merah + biru) --
    { lat: 5.8960, lng: 95.3170, color: '#ef4444', title: 'Perikanan — Sabang', desc: 'Pusat perikanan kota Sabang — pasar ikan & distribusi hasil laut.', stat: 'Pusat distribusi' },
    { lat: 5.8920, lng: 95.3230, color: '#ef4444', title: 'Perikanan — PPI Sabang', desc: 'Pangkalan Pendaratan Ikan Sabang — modernisasi fasilitas.', stat: 'Cold storage 500 ton' },
    { lat: 5.8990, lng: 95.3280, color: '#3b82f6', title: 'Kepelabuhanan — Pelabuhan Sabang', desc: 'Pelabuhan bebas Sabang — hub logistik internasional, terminal cruise.', stat: '276 layanan · 230%' },
    // -- Tenggara: pin merah --
    { lat: 5.8420, lng: 95.3350, color: '#ef4444', title: 'Perikanan — Pantai Timur', desc: 'Kawasan budidaya perikanan pantai timur Pulau Weh.', stat: 'Budidaya laut' },

    // ===============================================
    // === PULAU BREUH (5°42'N, 95°04'E) ============
    // ===============================================
    // Rentang: 5°35'-5°46'N (5.583-5.767), 95°00'-95°12'E (95.000-95.200)
    // -- Barat: pin hijau (pariwisata) --
    { lat: 5.7200, lng: 95.0250, color: '#22c55e', title: 'Pariwisata — Breuh Barat', desc: 'Wisata bahari pantai barat Pulau Breuh — potensi diving & snorkeling.', stat: 'Potensi wisata' },
    { lat: 5.7050, lng: 95.0150, color: '#22c55e', title: 'Pariwisata — Breuh Selatan', desc: 'Pantai alami Breuh selatan — eco-tourism & konservasi.', stat: 'Eco-tourism' },
    // -- Barat laut: pin merah (perikanan) --
    { lat: 5.7300, lng: 95.0400, color: '#ef4444', title: 'Perikanan — Breuh', desc: 'Perikanan tangkap & budidaya kelautan di perairan Pulau Breuh.', stat: 'Perikanan tangkap' },
    // -- Tenggara: pin biru (kepelabuhanan) --
    { lat: 5.6900, lng: 95.0900, color: '#3b82f6', title: 'Kepelabuhanan — Breuh', desc: 'Dermaga penghubung Pulau Breuh — konektivitas antar pulau.', stat: 'Dermaga konektivitas' },
    // -- Dekat selat Breuh-Nasi: pin kuning (infrastruktur) --
    { lat: 5.6950, lng: 95.1100, color: '#f59e0b', title: 'Infrastruktur — Selat Breuh', desc: 'Infrastruktur penunjang jembatan & utilitas kawasan selat.', stat: 'Infrastruktur kawasan' },

    // ===============================================
    // === PULAU NASI (5°37'N, 95°07'E) =============
    // ===============================================
    // Rentang: 5°35'32"-5°45'24"N (5.592-5.757), 95°00'32"-95°11'21"E (95.009-95.189)
    { lat: 5.6200, lng: 95.1000, color: '#22c55e', title: 'Pariwisata — Pulau Nasi', desc: 'Wisata bahari Pulau Nasi — snorkeling, diving, konservasi laut.', stat: 'Kawasan wisata terintegrasi' }
  ];

  projects.forEach(function (p) {
    L.marker([p.lat, p.lng], { icon: pinIcon(p.color) })
      .addTo(map)
      .bindPopup(
        '<div style="font-family:Plus Jakarta Sans,sans-serif;min-width:200px">' +
        '<div style="display:flex;align-items:center;gap:6px;margin-bottom:6px">' +
        '<span style="width:10px;height:10px;border-radius:50%;background:' + p.color + ';display:inline-block"></span>' +
        '<strong style="font-size:13px;color:#001e40">' + p.title + '</strong></div>' +
        '<p style="font-size:12px;color:#555;margin:0 0 6px">' + p.desc + '</p>' +
        '<span style="font-size:11px;font-weight:600;color:#006e25">' + p.stat + '</span></div>'
      );
  });
});
</script>
@endsection
