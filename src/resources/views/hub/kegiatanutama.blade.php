@extends('hub.layouts.app')

@section('title', 'Kegiatan Utama — BPKS Sabang')

@section('meta-desc', 'Tiga pilar strategis pengembangan Kawasan Sabang: Pariwisata, Kepelabuhanan, dan Perikanan & Kelautan.')

@section('breadcrumb')
<a href="{{ route('hub.home') }}" class="hover:text-primary">Beranda</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-primary font-semibold">Kegiatan Utama</span>
@endsection

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative py-20 lg:py-28 bg-gradient-to-br from-primary via-primary-container to-primary overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 text-center relative z-10">
    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
      <span class="material-symbols-outlined text-secondary-fixed text-sm">construction</span>
      <span class="text-white/90 text-xs font-semibold">Kegiatan Utama</span>
    </div>
    <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tighter mb-6 max-w-3xl mx-auto leading-tight">Tiga Pilar Utama Menuju Peningkatan Ekonomi dan Infrastruktur Kawasan</h1>
    <p class="text-primary-fixed-dim text-lg max-w-2xl mx-auto leading-relaxed">
      Tiga proyek strategis yang saling terintegrasi — dirancang untuk menciptakan dampak ekonomi nyata, menarik investor, dan mendorong pertumbuhan yang inklusif.
    </p>
    <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto mt-10">
      <div class="bg-white/10 backdrop-blur-md rounded-xl p-3 border border-white/10">
        <span class="text-xl font-extrabold text-white block">3</span>
        <span class="text-primary-fixed-dim text-[10px] uppercase tracking-wider">Pilar</span>
      </div>
      <div class="bg-white/10 backdrop-blur-md rounded-xl p-3 border border-white/10">
        <span class="text-xl font-extrabold text-white block">5+</span>
        <span class="text-primary-fixed-dim text-[10px] uppercase tracking-wider">Proyek Aktif</span>
      </div>
      <div class="bg-white/10 backdrop-blur-md rounded-xl p-3 border border-white/10">
        <span class="text-xl font-extrabold text-white block">2029</span>
        <span class="text-primary-fixed-dim text-[10px] uppercase tracking-wider">Target Renstra</span>
      </div>
    </div>
  </div>
</section>

{{-- ===== TIGA PILAR CARDS ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-16 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Fokus Pengembangan <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter">Tiga Pilar Strategis</h2>
    </div>

    <div class="space-y-12">

      {{-- Pilar 1 --}}
      <div class="reveal grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div class="relative rounded-3xl overflow-hidden h-[380px] shadow-xl group">
          <img alt="Pariwisata Sabang" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJOVQzTgTEL7EXAGMzIh-wFlTGu_ZQ9dLvZ562LOewoFXhSfsm8lFqjOYOxWctAJt8RyhVLi2LNxEKHfgE7RhC9_YRXg0jb46gomTsQG-dRV7uExJOjz94jECzmy9ilO5cj9N5on6AGv84q-eEIU0kCHaCAKaw2N_GUWcKh2W64lDiJyqFExn5Dxd2d8jGsVFTQjDhwmW9_gF5yZeug15QjKistrkhL-6FyD4cZf32Mg-Tsr3W9RXGHcqbTz2u3Z0gn2G2F558O8E"/>
          <div class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent"></div>
          <span class="absolute top-5 left-5 bg-white/20 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/10">01 — Pariwisata</span>
        </div>
        <div>
          <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-primary-fixed rounded-2xl flex items-center justify-center"><span class="material-symbols-outlined text-primary text-xl">beach_access</span></div>
            <h3 class="text-2xl font-extrabold text-primary">Pengembangan Pariwisata Terintegrasi (PTKS)</h3>
          </div>
          <p class="text-on-surface-variant leading-relaxed mb-6">
            Pengembangan destinasi wisata kelas dunia dengan fokus pada konservasi terumbu karang, resort ramah lingkungan, dan eco-tourism. Menjadikan Sabang sebagai destinasi bahari internasional terdepan di Indonesia.
          </p>
          <div class="grid grid-cols-2 gap-3 mb-6">
            <div class="bg-surface-container-low rounded-xl p-4">
              <span class="text-2xl font-extrabold text-primary block">366 rb</span>
              <span class="text-xs text-on-surface-variant">Wisatawan 2024</span>
            </div>
            <div class="bg-surface-container-low rounded-xl p-4">
              <span class="text-2xl font-extrabold text-secondary block">122%</span>
              <span class="text-xs text-on-surface-variant">Capaian Target</span>
            </div>
          </div>
          <a href="/ptks" class="inline-flex items-center gap-2 text-primary font-bold text-sm hover:underline">Detail PTKS <span class="material-symbols-outlined text-base">arrow_forward</span></a>
        </div>
      </div>

      {{-- Pilar 2 --}}
      <div class="reveal grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div class="order-2 lg:order-1">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-secondary-container rounded-2xl flex items-center justify-center"><span class="material-symbols-outlined text-on-secondary-container text-xl">directions_boat</span></div>
            <h3 class="text-2xl font-extrabold text-primary">Pengembangan Kepelabuhanan (PKS)</h3>
          </div>
          <p class="text-on-surface-variant leading-relaxed mb-6">
            Transformasi Teluk Sabang menjadi pusat logistik internasional yang menghubungkan rute pelayaran Selat Malaka. Modernisasi infrastruktur dermaga dan layanan bongkar muat kargo.
          </p>
          <div class="grid grid-cols-2 gap-3 mb-6">
            <div class="bg-surface-container-low rounded-xl p-4">
              <span class="text-2xl font-extrabold text-primary block">276</span>
              <span class="text-xs text-on-surface-variant">Layanan 2024</span>
            </div>
            <div class="bg-surface-container-low rounded-xl p-4">
              <span class="text-2xl font-extrabold text-secondary block">230%</span>
              <span class="text-xs text-on-surface-variant">Capaian Target</span>
            </div>
          </div>
          <a href="/pks" class="inline-flex items-center gap-2 text-primary font-bold text-sm hover:underline">Detail PKS <span class="material-symbols-outlined text-base">arrow_forward</span></a>
        </div>
        <div class="relative rounded-3xl overflow-hidden h-[380px] shadow-xl group order-1 lg:order-2">
          <img alt="Kepelabuhanan Sabang" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCdpDvtBo3CSaDCPlnjTBIRDbH6s7Ikf9UfSm49cGPDNjoGmH2vCOlPzKSvDI59HHrtzuarjQzc39Ri2spFlNEc_a5Bug29lVh2t2ILcZ-ORa4F3hYJJpOHQVwUDXvLTIwM-j5542r8txqqdlxdu4A_OGggUUjGhes3UJFbMfG8fOATRVit6ihP9LagJGWXHC_i3QK4YLZFDMEQerQtlnP2znWQd9isALx8J3-275FK5lA8IVNahDjQI_pvrAgajt_M3-1WZpRJDWY"/>
          <div class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent"></div>
          <span class="absolute top-5 left-5 bg-white/20 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/10">02 — Kepelabuhanan</span>
        </div>
      </div>

      {{-- Pilar 3 --}}
      <div class="reveal grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div class="relative rounded-3xl overflow-hidden h-[380px] shadow-xl group">
          <img alt="Perikanan Sabang" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBImZ1cUlna1eSRCktwCAiPe2kPYRMtMY51cBXGBjbiaUD0Viv8ss5EHoJJ1x_4OKWgecmpfn7PkwYnvxqD_EhjkymUfc7zqAsjpns4NZLRSe-wuPCRlhWfvreDKxp1aSt14QWkHt3Sc6yxZ22FbZjLmoDTM2YqTxfiiXG2x_Q3gIqnhpq-ESHVrD-TkPRxZpQeGF0FEmAxMRDF7hnD2jOrOEWVhMHjGqqmEGngtQBZelXjhOQb42cHv_6zKqMdG62AXusJ2P943zE"/>
          <div class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent"></div>
          <span class="absolute top-5 left-5 bg-white/20 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/10">03 — Perikanan</span>
        </div>
        <div>
          <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-gold-light rounded-2xl flex items-center justify-center"><span class="material-symbols-outlined text-gold text-xl">set_meal</span></div>
            <h3 class="text-2xl font-extrabold text-primary">Pelabuhan Perikanan &amp; Budidaya Kelautan (PPBK)</h3>
          </div>
          <p class="text-on-surface-variant leading-relaxed mb-6">
            Modernisasi industri perikanan melalui Integrated Cold Storage berkapasitas 500 ton, tata kelola nelayan lokal, dan hilirisasi produk hasil laut untuk peningkatan nilai ekspor.
          </p>
          <div class="grid grid-cols-2 gap-3 mb-6">
            <div class="bg-surface-container-low rounded-xl p-4">
              <span class="text-2xl font-extrabold text-primary block">500 T</span>
              <span class="text-xs text-on-surface-variant">Cold Storage</span>
            </div>
            <div class="bg-surface-container-low rounded-xl p-4">
              <span class="text-2xl font-extrabold text-secondary block">34,9%</span>
              <span class="text-xs text-on-surface-variant">Share Investasi</span>
            </div>
          </div>
          <a href="/ppbk" class="inline-flex items-center gap-2 text-primary font-bold text-sm hover:underline">Detail PPBK <span class="material-symbols-outlined text-base">arrow_forward</span></a>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ===== PROGRESS NYATA (Carousel) ===== --}}
<section class="py-20 lg:py-28 bg-surface-container-low" x-data="progressCarousel()">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 reveal">
      <div>
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Progress Nyata
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter">Status Proyek Terkini</h2>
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
      <div class="flex gap-6 carousel-track" :style="'transform: translateX(-' + (current * cardWidth) + '%)'">

        <div class="min-w-full md:min-w-[calc(50%-12px)] lg:min-w-[calc(33.333%-16px)] bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm shrink-0 reveal reveal-delay-1">
          <div class="flex items-center justify-between mb-4">
            <span class="bg-secondary-container text-on-secondary-container px-3 py-1.5 rounded-full text-xs font-bold flex items-center gap-1"><span class="material-symbols-outlined text-xs">engineering</span> Aktif</span>
            <span class="text-2xl font-extrabold text-secondary">60%</span>
          </div>
          <h4 class="text-lg font-bold text-primary mb-2">Terminal Cruise: Yacht Club &amp; Yacht Repairing Service</h4>
          <p class="text-on-surface-variant text-sm mb-5">Pembangunan Jetty & Fasilitas Docking untuk mendukung pariwisata bahari kelas internasional.</p>
          <div class="w-full bg-surface-container rounded-full h-3 mb-2">
            <div class="bg-gradient-to-r from-secondary to-on-secondary-container h-3 rounded-full animate-bar" style="width: 60%"></div>
          </div>
          <span class="text-xs text-on-surface-variant">Pembangunan Jetty & Fasilitas Docking</span>
        </div>

        <div class="min-w-full md:min-w-[calc(50%-12px)] lg:min-w-[calc(33.333%-16px)] bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm shrink-0 reveal reveal-delay-2">
          <div class="flex items-center justify-between mb-4">
            <span class="bg-primary-fixed text-primary px-3 py-1.5 rounded-full text-xs font-bold flex items-center gap-1"><span class="material-symbols-outlined text-xs">schedule</span> Perencanaan</span>
            <span class="text-2xl font-extrabold text-outline">10%</span>
          </div>
          <h4 class="text-lg font-bold text-primary mb-2">Pelabuhan Perikanan Tangkap Pulo Aceh</h4>
          <p class="text-on-surface-variant text-sm mb-5">TCT — Pengembangan Budidaya Lobster dan Rumput Laut untuk meningkatkan nilai komoditas lokal.</p>
          <div class="w-full bg-surface-container rounded-full h-3 mb-2">
            <div class="bg-outline h-3 rounded-full animate-bar" style="width: 10%"></div>
          </div>
          <span class="text-xs text-on-surface-variant">Dalam tahap perencanaan teknis</span>
        </div>

        <div class="min-w-full md:min-w-[calc(50%-12px)] lg:min-w-[calc(33.333%-16px)] bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm shrink-0 reveal reveal-delay-3">
          <div class="flex items-center justify-between mb-4">
            <span class="bg-primary-fixed text-primary px-3 py-1.5 rounded-full text-xs font-bold flex items-center gap-1"><span class="material-symbols-outlined text-xs">schedule</span> Perencanaan</span>
            <span class="text-2xl font-extrabold text-outline">5%</span>
          </div>
          <h4 class="text-lg font-bold text-primary mb-2">Marina Lhok Weng</h4>
          <p class="text-on-surface-variant text-sm mb-5">Finalisasi dokumen proyek untuk eksekusi tahap awal pengembangan marina modern.</p>
          <div class="w-full bg-surface-container rounded-full h-3 mb-2">
            <div class="bg-outline h-3 rounded-full animate-bar" style="width: 5%"></div>
          </div>
          <span class="text-xs text-on-surface-variant">Finalisasi dokumen proyek</span>
        </div>

      </div>
    </div>
  </div>
</section>

{{-- ===== CAPAIAN CTA ===== --}}
<section class="py-20 lg:py-28 bg-primary text-white relative overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 text-center relative z-10 reveal">
    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
      <span class="material-symbols-outlined text-secondary-fixed text-3xl">emoji_events</span>
    </div>
    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tighter mb-4">Capaian Terkini</h2>
    <p class="text-primary-fixed-dim max-w-xl mx-auto mb-8">Selama periode berjalan, pengembangan Kawasan Sabang menunjukkan progres yang nyata dan terukur di seluruh pilar strategis.</p>
    <a href="{{ route('hub.capaian') }}" class="inline-flex items-center gap-2 bg-white text-primary px-7 py-3.5 rounded-xl font-bold text-sm hover:bg-primary-fixed transition-all shadow-lg shadow-black/10">
      Lihat Selengkapnya <span class="material-symbols-outlined text-base">arrow_forward</span>
    </a>
  </div>
</section>

{{-- ===== PETA JALAN RENSTRA ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-16 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Roadmap <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Peta Jalan Renstra BPKS</h2>
      <p class="text-on-surface-variant">Pentahapan Rencana Strategis 2025 – 2029</p>
    </div>

    <div class="relative">
      <div class="absolute top-8 left-0 right-0 h-1 bg-surface-container rounded-full hidden md:block"></div>
      <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
        @php
          $timeline = [
            ['year' => '2025', 'icon' => 'flag', 'color' => 'bg-primary', 'textColor' => 'text-on-primary', 'title' => 'Fondasi', 'desc' => 'Penyiapan regulasi, studi kelayakan, dan sinkronisasi lintas sektor.'],
            ['year' => '2026', 'icon' => 'construction', 'color' => 'bg-primary-container', 'textColor' => 'text-on-primary', 'title' => 'Tahap I', 'desc' => 'Eksekusi proyek prioritas: jetty, cold storage, infrastruktur dasar.'],
            ['year' => '2027', 'icon' => 'domain_add', 'color' => 'bg-primary-container', 'textColor' => 'text-on-primary', 'title' => 'Tahap II', 'desc' => 'Perluasan terminal, pengembangan marina, dan zona wisata terintegrasi.'],
            ['year' => '2028', 'icon' => 'play_circle', 'color' => 'bg-secondary-container', 'textColor' => 'text-on-secondary', 'title' => 'Operasional', 'desc' => 'Pengoperasian fasilitas, uji coba layanan, dan onboarding investor.'],
            ['year' => '2029', 'icon' => 'verified', 'color' => 'bg-secondary', 'textColor' => 'text-on-secondary', 'title' => 'Evaluasi', 'desc' => 'Review capaian, optimalisasi aset, dan persiapan Renstra berikutnya.'],
          ];
        @endphp
        @foreach($timeline as $i => $item)
        <div class="reveal reveal-delay-{{ min($i+1, 3) }} relative text-center">
          <div class="w-16 h-16 {{ $item['color'] }} rounded-2xl flex flex-col items-center justify-center mx-auto mb-4 relative z-10 {{ $item['textColor'] }} shadow-lg">
            <span class="material-symbols-outlined text-lg">{{ $item['icon'] }}</span>
            <span class="text-[10px] font-bold leading-none mt-0.5">{{ $item['year'] }}</span>
          </div>
          <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 shadow-sm">
            <h4 class="text-sm font-bold text-primary mb-2">{{ $item['title'] }}</h4>
            <p class="text-xs text-on-surface-variant leading-relaxed">{{ $item['desc'] }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
function progressCarousel() {
  return {
    current: 0, total: 3,
    get cardWidth() {
      if (window.innerWidth >= 1024) return 33.333;
      if (window.innerWidth >= 768) return 50;
      return 100;
    },
    get maxIndex() {
      const visible = window.innerWidth >= 1024 ? 3 : window.innerWidth >= 768 ? 2 : 1;
      return Math.max(0, this.total - visible);
    },
    next() { this.current = this.current < this.maxIndex ? this.current + 1 : 0; },
    prev() { this.current = this.current > 0 ? this.current - 1 : this.maxIndex; }
  }
}
</script>
@endsection
