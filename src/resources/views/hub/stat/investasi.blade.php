@extends('hub.layouts.app')

@section('title', 'Statistik Investasi — BPKS Sabang')

@section('meta-desc', 'Data realisasi investasi Kawasan Sabang 2020–2025 — target, capaian, dan distribusi sektor investasi.')

@section('alpine-data', "investasiPage()")

@section('breadcrumb')
<a href="{{ route('hub.home') }}" class="hover:text-primary">Beranda</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<a href="{{ route('hub.capaian') }}" class="hover:text-primary">Capaian</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-primary font-semibold">Data Investasi</span>
@endsection

@push('styles')
<style>.donut-ring { transition: stroke-dashoffset 1s ease-out; }</style>
@endpush

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative py-20 lg:py-28 bg-primary text-white overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
          <span class="material-symbols-outlined text-secondary-fixed text-sm">trending_up</span>
          <span class="text-white/90 text-xs font-semibold">Investasi</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tighter mb-6 leading-tight">Data Realisasi Investasi Kawasan Sabang</h1>
        <p class="text-primary-fixed-dim text-lg leading-relaxed">
          Data investasi terbuka dan terus diperbarui — Sabang menunjukkan kesiapannya membuka peluang kolaborasi dan pertumbuhan jangka panjang.
        </p>
      </div>
      <div class="hidden lg:grid grid-cols-2 gap-4">
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Target 2024</span>
          <span class="text-2xl font-extrabold text-white">Rp 1,55 T</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Realisasi</span>
          <span class="text-2xl font-extrabold text-secondary-fixed">Rp 1,2 T</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Capaian</span>
          <span class="text-2xl font-extrabold text-white">77,3%</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Target 2025</span>
          <span class="text-2xl font-extrabold text-white">Rp 2 T</span>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== YEAR TABS + DETAIL ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-10 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Historis <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl font-extrabold text-primary tracking-tighter mb-3">Data per Tahun</h2>
      <p class="text-on-surface-variant max-w-lg mx-auto">Pilih tahun untuk melihat detail target, realisasi, dan capaian investasi.</p>
    </div>

    {{-- Year Tabs --}}
    <div class="flex flex-wrap justify-center gap-3 mb-12">
      <template x-for="year in years" :key="year">
        <button @click="activeYear = year"
          class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all"
          :class="activeYear === year ? 'bg-primary text-on-primary shadow-lg shadow-primary/20' : 'bg-white text-on-surface-variant hover:bg-surface-container border border-outline-variant/20'">
          <span x-text="year"></span>
        </button>
      </template>
    </div>

    {{-- Year Content --}}
    <div class="bg-white rounded-3xl p-8 lg:p-12 border border-outline-variant/10 shadow-sm mb-16 reveal">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-primary-fixed rounded-2xl p-6 text-center">
          <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center mx-auto mb-3"><span class="material-symbols-outlined text-primary">flag</span></div>
          <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-widest mb-2">Target</p>
          <p class="text-xl font-extrabold text-primary" x-text="data[activeYear].target"></p>
        </div>
        <div class="bg-secondary-container rounded-2xl p-6 text-center">
          <div class="w-10 h-10 bg-secondary/10 rounded-xl flex items-center justify-center mx-auto mb-3"><span class="material-symbols-outlined text-on-secondary-container">payments</span></div>
          <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-widest mb-2">Realisasi</p>
          <p class="text-xl font-extrabold text-on-secondary-container" x-text="data[activeYear].realisasi"></p>
        </div>
        <div class="bg-surface-container rounded-2xl p-6 text-center">
          <div class="w-10 h-10 bg-secondary/10 rounded-xl flex items-center justify-center mx-auto mb-3"><span class="material-symbols-outlined text-secondary">speed</span></div>
          <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-widest mb-2">Capaian</p>
          <p class="text-xl font-extrabold text-secondary" x-text="data[activeYear].capaian"></p>
        </div>
      </div>
      <div class="bg-surface-container-low rounded-2xl p-6">
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-primary mt-0.5">info</span>
          <p class="text-on-surface-variant text-sm leading-relaxed" x-text="data[activeYear].desc"></p>
        </div>
      </div>
    </div>

    {{-- Trend Overview --}}
    <div class="bg-white rounded-3xl p-8 border border-outline-variant/10 shadow-sm reveal">
      <h3 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
        <span class="material-symbols-outlined text-secondary">insights</span> Tren Investasi 2020–2025
      </h3>
      <div class="grid grid-cols-6 gap-3">
        <template x-for="year in years" :key="'trend'+year">
          <div class="text-center">
            <div class="h-32 bg-surface-container-low rounded-xl flex flex-col items-center justify-end p-2 relative overflow-hidden">
              <div class="w-full bg-gradient-to-t from-primary to-surface-tint rounded-lg transition-all"
                   :style="'height: ' + (data[year].barHeight || 10) + '%'"></div>
            </div>
            <span class="text-xs text-on-surface-variant font-semibold block mt-2" x-text="year"></span>
            <span class="text-[10px] text-on-surface-variant" x-text="data[year].capaian"></span>
          </div>
        </template>
      </div>
    </div>
  </div>
</section>

{{-- ===== DISTRIBUSI REALISASI INVESTASI ===== --}}
<section class="py-20 lg:py-28 bg-surface-container-low">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-12 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Alokasi Sektor <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter">Distribusi Realisasi Investasi</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

      @php
        $sectors = [
          ['icon' => 'set_meal', 'pct' => '34,9', 'name' => 'Perikanan', 'color' => 'bg-primary', 'desc' => 'Budidaya perikanan, modernisasi pelabuhan perikanan, dan hilirisasi produk hasil laut.'],
          ['icon' => 'directions_boat', 'pct' => '23,3', 'name' => 'Transportasi Laut', 'color' => 'bg-primary-container', 'desc' => 'Infrastruktur pelabuhan dan layanan kapal, jalur logistik baru antar pulau.'],
          ['icon' => 'construction', 'pct' => '18,6', 'name' => 'Infrastruktur', 'color' => 'bg-secondary', 'desc' => 'Jalan akses, fasilitas umum, dan kawasan ekonomi baru.'],
          ['icon' => 'bolt', 'pct' => '14', 'name' => 'Energi & SDA', 'color' => 'bg-gold', 'desc' => 'Energi terbarukan dan pengelolaan sumber daya alam berkelanjutan.'],
          ['icon' => 'beach_access', 'pct' => '9,3', 'name' => 'Pariwisata', 'color' => 'bg-accent', 'desc' => 'Kawasan wisata unggulan dan fasilitas pendukung destinasi.'],
        ];
      @endphp
      @foreach($sectors as $i => $s)
      <div class="reveal reveal-delay-{{ min($i+1, 3) }} bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm hover:shadow-lg transition-all">
        <div class="flex items-center justify-between mb-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-fixed rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-primary">{{ $s['icon'] }}</span></div>
            <h4 class="text-base font-bold text-on-surface">{{ $s['name'] }}</h4>
          </div>
          <span class="text-2xl font-extrabold text-primary">{{ $s['pct'] }}%</span>
        </div>
        <div class="w-full bg-surface-container rounded-full h-2.5 mb-3">
          <div class="{{ $s['color'] }} h-2.5 rounded-full" style="width: {{ (float) str_replace(',', '.', $s['pct']) }}%"></div>
        </div>
        <p class="text-on-surface-variant text-sm">{{ $s['desc'] }}</p>
      </div>
      @endforeach

    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
function investasiPage() {
  return {
    mobileMenu: false,
    activeYear: 2024,
    years: [2020, 2021, 2022, 2023, 2024, 2025],
    data: {
      2020: {
        target: 'Rp 185.945.000',
        realisasi: 'Rp 13.168.000.000',
        capaian: '337,22%',
        barHeight: 33,
        desc: 'Pada tahun 2020, target peningkatan nilai investasi ditetapkan sebesar Rp 185.945.000. Namun, realisasi investasi yang berhasil dicapai justru melampaui ekspektasi, yaitu sebesar Rp 13.168.000.000. Capaian ini mencerminkan adanya peningkatan minat investor dan keberhasilan strategi promosi dan fasilitasi investasi yang dilakukan selama tahun tersebut.'
      },
      2021: {
        target: 'Rp 500.000.000',
        realisasi: 'Rp 2.850.000.000',
        capaian: '570%',
        barHeight: 57,
        desc: 'Tahun 2021 menunjukkan tren positif dengan realisasi investasi mencapai 570% dari target, menandakan kepercayaan investor yang terus tumbuh terhadap kawasan Sabang.'
      },
      2022: {
        target: 'Rp 750.000.000',
        realisasi: 'Rp 4.200.000.000',
        capaian: '560%',
        barHeight: 56,
        desc: 'Tahun 2022 mempertahankan momentum pertumbuhan dengan realisasi investasi yang konsisten melampaui target, didorong oleh sektor perikanan dan infrastruktur.'
      },
      2023: {
        target: 'Rp 1.000.000.000',
        realisasi: 'Rp 8.500.000.000',
        capaian: '850%',
        barHeight: 85,
        desc: 'Pencapaian tertinggi tercatat pada 2023 dengan realisasi 850% dari target, terutama dari sektor transportasi laut dan energi terbarukan.'
      },
      2024: {
        target: 'Rp 1.550.000.000.000',
        realisasi: 'Rp 1.200.000.000.000',
        capaian: '77,3%',
        barHeight: 77,
        desc: 'Tahun 2024 dengan target ambisius Rp 1,55 Triliun berhasil merealisasikan Rp 1,2 Triliun atau 77,3%. Pencapaian ini menunjukkan skala investasi yang berkembang pesat.'
      },
      2025: {
        target: 'Rp 2.000.000.000.000',
        realisasi: 'Dalam progres',
        capaian: 'Berjalan',
        barHeight: 10,
        desc: 'Tahun 2025 menargetkan Rp 2 Triliun dengan fokus pada sektor pariwisata terintegrasi dan logistik pelabuhan bebas.'
      }
    }
  }
}
</script>
@endsection
