@extends('hub.layouts.app')

@section('title', 'Capaian — BPKS Sabang')

@section('meta-desc', 'Capaian IKSS dan kinerja terukur BPKS Sabang — data target vs realisasi indikator strategis.')

@section('breadcrumb')
<a href="{{ route('hub.home') }}" class="hover:text-primary">Beranda</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-primary font-semibold">Capaian</span>
@endsection

@push('styles')
<style>.capaian-track { transition: transform 0.5s ease-in-out; }</style>
@endpush

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative py-20 lg:py-28 bg-primary text-white overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="text-center">
      <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
        <span class="material-symbols-outlined text-secondary-fixed text-sm">emoji_events</span>
        <span class="text-white/90 text-xs font-semibold">Capaian IKSS</span>
      </div>
      <h1 class="text-3xl md:text-5xl font-extrabold tracking-tighter mb-6 max-w-3xl mx-auto leading-tight">Mewujudkan Sasaran Strategis Melalui Capaian yang Terukur</h1>
      <p class="text-primary-fixed-dim text-lg max-w-2xl mx-auto leading-relaxed mb-10">
        IKSS (Indikator Kinerja Sasaran Strategis) menjadi bukti bahwa setiap langkah kami dibangun di atas data, progres, dan nilai keberlanjutan.
      </p>
    </div>
    {{-- Hero stat counters --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-3xl mx-auto">
      <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10 text-center">
        <div class="text-2xl font-extrabold text-white" data-counter data-target="104" data-suffix="%">0%</div>
        <span class="text-primary-fixed-dim text-xs">Skor IKSS</span>
      </div>
      <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10 text-center">
        <div class="text-2xl font-extrabold text-white">Rp 1,2 T</div>
        <span class="text-primary-fixed-dim text-xs">Investasi 2024</span>
      </div>
      <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10 text-center">
        <div class="text-2xl font-extrabold text-white" data-counter data-target="276" data-suffix="">0</div>
        <span class="text-primary-fixed-dim text-xs">Layanan Pelabuhan</span>
      </div>
      <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10 text-center">
        <div class="text-2xl font-extrabold text-white" data-counter data-target="366" data-suffix=" rb">0 rb</div>
        <span class="text-primary-fixed-dim text-xs">Wisatawan</span>
      </div>
    </div>
  </div>
</section>

{{-- ===== CAPAIAN IKSS (Carousel) ===== --}}
<section class="py-20 lg:py-28 bg-surface" x-data="capaianCarousel()">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 reveal">
      <div>
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Capaian IKSS
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter">Indikator Kinerja Sasaran Strategis</h2>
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
            <li class="flex items-start gap-3"><span class="w-6 h-6 bg-primary-fixed rounded-lg flex items-center justify-center shrink-0 text-xs font-bold text-primary mt-0.5">3</span><div><span class="font-bold">SDM Lokal — 1.200 Orang</span><br/><span class="text-on-surface-variant">Pelatihan vokasi maritim untuk tenaga kerja kawasan.</span></div></li>
          </ol>
        </div>

      </div>
    </div>
  </div>
</section>

{{-- ===== TABEL TARGET VS REALISASI ===== --}}
<section class="py-20 lg:py-28 bg-surface-container-low">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-12 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Data Terukur <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Target vs Realisasi IKSS</h2>
      <p class="text-on-surface-variant max-w-xl mx-auto">Perbandingan target dan capaian aktual berdasarkan indikator kinerja strategis.</p>
    </div>

    <div class="bg-white rounded-3xl border border-outline-variant/10 shadow-sm overflow-hidden reveal">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-primary text-on-primary">
              <th class="px-6 py-4 text-left font-bold">Indikator</th>
              <th class="px-6 py-4 text-center font-bold">Target</th>
              <th class="px-6 py-4 text-center font-bold">Realisasi</th>
              <th class="px-6 py-4 text-center font-bold">Capaian</th>
              <th class="px-6 py-4 text-center font-bold">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/10">
            @php
              $rows = [
                ['name' => 'Indeks Kinerja Sabang Strategis', 'target' => '75', 'real' => '78', 'pct' => '104%', 'ok' => true],
                ['name' => 'Realisasi Investasi', 'target' => 'Rp 1,55 T', 'real' => 'Rp 1,2 T', 'pct' => '77,3%', 'ok' => false],
                ['name' => 'Jasa Kepelabuhanan', 'target' => '120 layanan', 'real' => '276 layanan', 'pct' => '230%', 'ok' => true],
                ['name' => 'Pemanfaatan Aset BMN', 'target' => '50%', 'real' => '42,11%', 'pct' => '84,2%', 'ok' => false],
                ['name' => 'Kunjungan Wisatawan', 'target' => '300.000', 'real' => '366.000', 'pct' => '122%', 'ok' => true],
              ];
            @endphp
            @foreach($rows as $r)
            <tr class="hover:bg-surface-container-low transition-colors">
              <td class="px-6 py-4 font-medium text-on-surface">{{ $r['name'] }}</td>
              <td class="px-6 py-4 text-center text-on-surface-variant">{{ $r['target'] }}</td>
              <td class="px-6 py-4 text-center font-bold text-primary">{{ $r['real'] }}</td>
              <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center gap-1.5">
                  <span class="font-bold {{ $r['ok'] ? 'text-secondary' : 'text-on-surface-variant' }}">{{ $r['pct'] }}</span>
                  @if($r['ok'])
                  <span class="material-symbols-outlined text-secondary text-sm">trending_up</span>
                  @endif
                </div>
              </td>
              <td class="px-6 py-4 text-center">
                @if($r['ok'])
                <span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-xs font-bold">Tercapai</span>
                @else
                <span class="bg-primary-fixed text-primary px-3 py-1 rounded-full text-xs font-bold">Progres</span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    {{-- Visual bars summary --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mt-8 reveal">
      @foreach($rows as $r)
      <div class="bg-white rounded-2xl p-5 border border-outline-variant/10 text-center">
        <span class="text-xs text-on-surface-variant block mb-2">{{ Str::limit($r['name'], 20) }}</span>
        <span class="text-xl font-extrabold {{ $r['ok'] ? 'text-secondary' : 'text-primary' }} block mb-2">{{ $r['pct'] }}</span>
        <div class="w-full bg-surface-container rounded-full h-2">
          <div class="h-2 rounded-full {{ $r['ok'] ? 'bg-secondary' : 'bg-primary' }}" style="width: min(100%, {{ (float) filter_var($r['pct'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) }}%)"></div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ===== CTA ===== --}}
<section class="py-16 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 reveal">
    <div class="bg-primary-fixed rounded-3xl p-10 text-center">
      <h3 class="text-2xl font-extrabold text-primary mb-3">Lihat Data Statistik Lengkap</h3>
      <p class="text-on-surface-variant max-w-lg mx-auto mb-6">Akses data investasi, jasa kepelabuhanan, dan pemanfaatan aset BMN secara detail dan terbuka.</p>
      <div class="flex flex-wrap justify-center gap-3">
        <a href="{{ route('hub.stat.investasi') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-xl font-bold text-sm hover:bg-primary-container transition-all">
          <span class="material-symbols-outlined text-base">trending_up</span> Investasi
        </a>
        <a href="{{ route('hub.stat.jasa-pelabuhan') }}" class="inline-flex items-center gap-2 bg-white text-primary px-6 py-3 rounded-xl font-bold text-sm hover:bg-surface-container transition-all border border-outline-variant/20">
          <span class="material-symbols-outlined text-base">directions_boat</span> Kepelabuhanan
        </a>
        <a href="{{ route('hub.stat.jasa-aset') }}" class="inline-flex items-center gap-2 bg-white text-primary px-6 py-3 rounded-xl font-bold text-sm hover:bg-surface-container transition-all border border-outline-variant/20">
          <span class="material-symbols-outlined text-base">account_balance</span> Aset BMN
        </a>
      </div>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
function capaianCarousel() {
  return {
    current: 0, total: 3,
    get visibleCount() { return window.innerWidth >= 768 ? 2 : 1; },
    get maxIndex() { return Math.max(0, this.total - this.visibleCount); },
    next() { this.current = this.current < this.maxIndex ? this.current + 1 : 0; },
    prev() { this.current = this.current > 0 ? this.current - 1 : this.maxIndex; }
  }
}
</script>
@endsection
