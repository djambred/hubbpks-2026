@extends('hub.layouts.app')

@section('title', 'Jasa Pemanfaatan Aset BMN — BPKS Sabang')

@section('meta-desc', 'Data pemanfaatan aset Barang Milik Negara (BMN) Sabang 2021–2024 — target, realisasi, dan status kerja sama.')

@section('breadcrumb')
<a href="{{ route('hub.home') }}" class="hover:text-primary">Beranda</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<a href="{{ route('hub.capaian') }}" class="hover:text-primary">Capaian</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-primary font-semibold">Jasa Aset BMN</span>
@endsection

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative py-20 lg:py-28 bg-primary text-white overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
          <span class="material-symbols-outlined text-secondary-fixed text-sm">account_balance</span>
          <span class="text-white/90 text-xs font-semibold">Aset BMN</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tighter mb-6 leading-tight">Aktifkan Aset. Bangun Nilai. Tumbuhkan Potensi.</h1>
        <p class="text-primary-fixed-dim text-lg leading-relaxed">
          Dari sekadar aset menjadi peluang nyata — optimalisasi aset negara adalah bagian penting dari pembangunan. Jadikan aset BMN sebagai titik awal pertumbuhan bisnis Anda.
        </p>
      </div>
      <div class="hidden lg:grid grid-cols-2 gap-4">
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Aset Potensial</span>
          <span class="text-3xl font-extrabold text-white">95</span>
          <span class="text-white/70 text-sm block">unit aset</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Dikerjasamakan</span>
          <span class="text-3xl font-extrabold text-secondary-fixed">40</span>
          <span class="text-white/70 text-sm block">unit aktif</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Realisasi 2024</span>
          <span class="text-2xl font-extrabold text-white">42,11%</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Target 2024</span>
          <span class="text-2xl font-extrabold text-white/60">50%</span>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== DATA KINERJA ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-12 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Historis <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl font-extrabold text-primary tracking-tighter mb-3">Data Pemanfaatan Aset BMN</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto">Penggunaan layanan aset BMN 2021–2024</p>
    </div>

    @php
      $asetYears = [
        ['year' => 2021, 'target' => '5%', 'potensial' => 65, 'kerja' => 30, 'real' => '46,15%', 'ok' => true],
        ['year' => 2022, 'target' => '10%', 'potensial' => 93, 'kerja' => 11, 'real' => '11,83%', 'ok' => true],
        ['year' => 2023, 'target' => '15%', 'potensial' => 95, 'kerja' => 40, 'real' => '42,11%', 'ok' => true],
        ['year' => 2024, 'target' => '50%', 'potensial' => 95, 'kerja' => 40, 'real' => '42,11%', 'ok' => false],
      ];
    @endphp

    {{-- Year Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
      @foreach($asetYears as $i => $a)
      <div class="reveal reveal-delay-{{ min($i+1, 3) }} bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm hover:shadow-lg transition-all">
        <div class="flex items-center justify-between mb-4">
          <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-widest">Tahun {{ $a['year'] }}</p>
          @if($a['ok'])
          <span class="bg-secondary-container text-on-secondary-container text-[10px] font-bold px-2 py-0.5 rounded-full">Tercapai</span>
          @else
          <span class="bg-primary-fixed text-primary text-[10px] font-bold px-2 py-0.5 rounded-full">Progres</span>
          @endif
        </div>
        <div class="flex items-end gap-2 mb-1">
          <span class="text-3xl font-extrabold text-primary">{{ $a['kerja'] }}</span>
          <span class="text-on-surface-variant text-sm mb-1">/ {{ $a['potensial'] }} potensial</span>
        </div>
        <p class="text-xs text-on-surface-variant mb-3">Target: {{ $a['target'] }}</p>
        <div class="w-full bg-surface-container rounded-full h-2.5 mb-2">
          <div class="{{ $a['ok'] ? 'bg-secondary' : 'bg-primary-container' }} h-2.5 rounded-full" style="width: {{ (float) str_replace(',', '.', str_replace('%', '', $a['real'])) }}%"></div>
        </div>
        <p class="{{ $a['ok'] ? 'text-secondary' : 'text-on-surface-variant' }} font-bold text-sm">Realisasi: {{ $a['real'] }}</p>
      </div>
      @endforeach
    </div>

    {{-- Summary Table --}}
    <div class="bg-white rounded-3xl border border-outline-variant/10 shadow-sm overflow-hidden reveal">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-primary text-on-primary">
              <th class="px-6 py-4 text-left font-bold">Tahun</th>
              <th class="px-6 py-4 text-center font-bold">Target</th>
              <th class="px-6 py-4 text-center font-bold">Aset Potensial</th>
              <th class="px-6 py-4 text-center font-bold">Dikerjasamakan</th>
              <th class="px-6 py-4 text-center font-bold">Realisasi</th>
              <th class="px-6 py-4 text-center font-bold">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/10">
            @foreach($asetYears as $a)
            <tr class="hover:bg-surface-container-low transition-colors">
              <td class="px-6 py-4 font-bold text-primary">{{ $a['year'] }}</td>
              <td class="px-6 py-4 text-center text-on-surface-variant">{{ $a['target'] }}</td>
              <td class="px-6 py-4 text-center">{{ $a['potensial'] }}</td>
              <td class="px-6 py-4 text-center font-bold text-primary">{{ $a['kerja'] }}</td>
              <td class="px-6 py-4 text-center">
                <span class="font-bold {{ $a['ok'] ? 'text-secondary' : 'text-on-surface-variant' }}">{{ $a['real'] }}</span>
                @if($a['ok'])<span class="material-symbols-outlined text-secondary text-sm align-middle ml-1">trending_up</span>@endif
              </td>
              <td class="px-6 py-4 text-center">
                @if($a['ok'])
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
  </div>
</section>

{{-- ===== VISUAL TREND ===== --}}
<section class="py-20 lg:py-28 bg-surface-container-low">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-12 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Visualisasi <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl font-extrabold text-primary tracking-tighter">Tren Pemanfaatan Aset</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 reveal">
      {{-- Bar chart: Target vs Realisasi --}}
      <div class="bg-white rounded-3xl p-8 border border-outline-variant/10 shadow-sm">
        <h4 class="text-sm font-bold text-on-surface-variant uppercase tracking-widest mb-6 flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-base">bar_chart</span> Target vs Realisasi
        </h4>
        <div class="space-y-5">
          @foreach($asetYears as $a)
          <div>
            <div class="flex justify-between text-xs mb-1.5">
              <span class="font-bold text-on-surface">{{ $a['year'] }}</span>
              <span class="text-on-surface-variant">Target {{ $a['target'] }} · Realisasi {{ $a['real'] }}</span>
            </div>
            <div class="w-full bg-surface-container rounded-full h-3 relative">
              <div class="absolute inset-y-0 left-0 bg-primary-fixed rounded-full" style="width: {{ (float) str_replace(',', '.', str_replace('%', '', $a['target'])) }}%"></div>
              <div class="absolute inset-y-0 left-0 {{ $a['ok'] ? 'bg-secondary/70' : 'bg-primary-container/70' }} rounded-full" style="width: {{ (float) str_replace(',', '.', str_replace('%', '', $a['real'])) }}%"></div>
            </div>
          </div>
          @endforeach
        </div>
        <div class="flex gap-6 mt-6 text-xs">
          <div class="flex items-center gap-2"><div class="w-3 h-3 bg-primary-fixed rounded-sm"></div> Target</div>
          <div class="flex items-center gap-2"><div class="w-3 h-3 bg-secondary/70 rounded-sm"></div> Realisasi</div>
        </div>
      </div>

      {{-- Summary metrics --}}
      <div class="bg-white rounded-3xl p-8 border border-outline-variant/10 shadow-sm flex flex-col justify-center">
        <h4 class="text-sm font-bold text-on-surface-variant uppercase tracking-widest mb-6 flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-base">analytics</span> Ringkasan
        </h4>
        <div class="space-y-6">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary-fixed rounded-2xl flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-primary">domain</span></div>
            <div>
              <span class="text-2xl font-extrabold text-primary">95</span>
              <span class="text-on-surface-variant text-sm block">Total Aset Potensial (2024)</span>
            </div>
          </div>
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-secondary-container rounded-2xl flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-secondary-container">handshake</span></div>
            <div>
              <span class="text-2xl font-extrabold text-secondary">40</span>
              <span class="text-on-surface-variant text-sm block">Aset Dikerjasamakan</span>
            </div>
          </div>
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-surface-container rounded-2xl flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-surface-variant">pending</span></div>
            <div>
              <span class="text-2xl font-extrabold text-on-surface-variant">55</span>
              <span class="text-on-surface-variant text-sm block">Aset Belum Dimanfaatkan</span>
            </div>
          </div>
          <div class="bg-primary-fixed rounded-2xl p-4">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-sm">info</span>
              <span class="text-primary text-sm font-semibold">Peluang optimalisasi 57,89% aset masih terbuka</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
