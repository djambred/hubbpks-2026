@extends('hub.layouts.app')

@section('title', 'Jasa Kepelabuhanan — BPKS Sabang')

@section('meta-desc', 'Data kinerja jasa kepelabuhanan Sabang 2021–2024 — target, realisasi, dan pertumbuhan layanan pelabuhan.')

@section('breadcrumb')
<a href="{{ route('hub.home') }}" class="hover:text-primary">Beranda</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<a href="{{ route('hub.capaian') }}" class="hover:text-primary">Capaian</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-primary font-semibold">Jasa Kepelabuhanan</span>
@endsection

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative py-20 lg:py-28 bg-primary text-white overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
          <span class="material-symbols-outlined text-secondary-fixed text-sm">directions_boat</span>
          <span class="text-white/90 text-xs font-semibold">Kepelabuhanan</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tighter mb-6 leading-tight">Melayani Laut, Menghubungkan Dunia</h1>
        <p class="text-primary-fixed-dim text-lg leading-relaxed">
          Setiap kapal dan kargo yang masuk atau keluar dari pelabuhan Sabang mendapat pelayanan terbaik, cepat, dan transparan.
        </p>
      </div>
      <div class="hidden lg:grid grid-cols-2 gap-4">
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Realisasi 2024</span>
          <span class="text-3xl font-extrabold text-secondary-fixed">276</span>
          <span class="text-white/70 text-sm block">layanan</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Capaian</span>
          <span class="text-3xl font-extrabold text-white">230%</span>
          <span class="text-white/70 text-sm block">dari target 120</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10 col-span-2">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Pertumbuhan 4 Tahun</span>
          <div class="flex items-center gap-2">
            <span class="text-2xl font-extrabold text-white">29 → 276</span>
            <span class="material-symbols-outlined text-secondary-fixed">trending_up</span>
          </div>
          <span class="text-white/70 text-sm">layanan (↑ 852%)</span>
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
      <h2 class="text-3xl font-extrabold text-primary tracking-tighter mb-3">Data Jasa Kepelabuhanan</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto">Kinerja layanan jasa kepelabuhanan tahun 2021–2024</p>
    </div>

    @php
      $years = [
        ['year' => 2021, 'real' => 29, 'target' => 25, 'pct' => '116%', 'growth' => null, 'ok' => true],
        ['year' => 2022, 'real' => 76, 'target' => 48, 'pct' => '158,33%', 'growth' => '+162%', 'ok' => true],
        ['year' => 2023, 'real' => 129, 'target' => 62, 'pct' => '208,06%', 'growth' => '+70%', 'ok' => true],
        ['year' => 2024, 'real' => 276, 'target' => 120, 'pct' => '230%', 'growth' => '+114%', 'ok' => true],
      ];
    @endphp

    {{-- Year Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
      @foreach($years as $i => $y)
      <div class="reveal reveal-delay-{{ min($i+1, 3) }} bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm hover:shadow-lg transition-all">
        <div class="flex items-center justify-between mb-4">
          <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-widest">Tahun {{ $y['year'] }}</p>
          @if($y['growth'])
          <span class="text-xs font-bold text-secondary bg-secondary-container px-2 py-0.5 rounded-full flex items-center gap-0.5">
            <span class="material-symbols-outlined text-xs">arrow_upward</span>{{ $y['growth'] }}
          </span>
          @endif
        </div>
        <div class="flex items-end gap-2 mb-3">
          <span class="text-3xl font-extrabold text-primary">{{ $y['real'] }}</span>
          <span class="text-on-surface-variant text-sm mb-1">/ {{ $y['target'] }} target</span>
        </div>
        <div class="w-full bg-surface-container rounded-full h-2.5 mb-2">
          <div class="bg-secondary h-2.5 rounded-full" style="width: min(100%, {{ min(100, (float) str_replace(',', '.', str_replace('%', '', $y['pct']))) }}%)"></div>
        </div>
        <p class="text-secondary font-bold text-sm">{{ $y['pct'] }}</p>
      </div>
      @endforeach
    </div>

    {{-- Bar Chart Visual --}}
    <div class="bg-white rounded-3xl p-8 border border-outline-variant/10 shadow-sm reveal">
      <h3 class="text-lg font-bold text-primary mb-8 flex items-center gap-2">
        <span class="material-symbols-outlined text-secondary">insights</span> Tren Pertumbuhan Layanan
      </h3>
      <div class="flex items-end gap-6 lg:gap-10 h-64 justify-center">
        @foreach($years as $y)
        <div class="flex flex-col items-center gap-2 flex-1 max-w-[80px]">
          <div class="flex items-end gap-1 w-full" style="height: 220px;">
            <div class="flex-1 bg-primary-fixed rounded-t-lg" style="height: {{ ($y['target'] / 276) * 100 }}%"></div>
            <div class="flex-1 bg-gradient-to-t from-secondary to-secondary/60 rounded-t-lg" style="height: {{ ($y['real'] / 276) * 100 }}%"></div>
          </div>
          <span class="text-xs text-on-surface-variant font-bold">{{ $y['year'] }}</span>
        </div>
        @endforeach
      </div>
      <div class="flex justify-center gap-8 mt-6 text-xs">
        <div class="flex items-center gap-2"><div class="w-3 h-3 bg-primary-fixed rounded-sm"></div> Target</div>
        <div class="flex items-center gap-2"><div class="w-3 h-3 bg-secondary rounded-sm"></div> Realisasi</div>
      </div>
    </div>
  </div>
</section>

{{-- ===== APA ARTINYA? ===== --}}
<section class="py-20 lg:py-28 bg-surface-container-low">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-12 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Dampak <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter">Apa Artinya?</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto mt-3">Pertumbuhan ini menunjukkan bahwa kebutuhan dan pemanfaatan jasa kepelabuhanan terus meningkat.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @php
        $insights = [
          ['icon' => 'handshake', 'title' => 'Kepercayaan Semakin Kuat', 'desc' => 'Pelaku usaha dan mitra logistik makin percaya terhadap kualitas dan keandalan layanan yang diberikan pelabuhan.'],
          ['icon' => 'trending_up', 'title' => 'Daya Saing Pelabuhan Naik', 'desc' => 'Kinerja pelabuhan makin kompetitif, baik secara regional maupun nasional, karena mampu memenuhi kebutuhan pasar.'],
          ['icon' => 'speed', 'title' => 'Efisiensi Terus Ditingkatkan', 'desc' => 'Perbaikan sistem layanan dan proses operasional menunjukkan upaya berkelanjutan dalam meningkatkan efektivitas dan kepuasan pengguna jasa.'],
        ];
      @endphp
      @foreach($insights as $i => $ins)
      <div class="reveal reveal-delay-{{ $i+1 }} bg-white rounded-2xl p-8 border border-outline-variant/10 shadow-sm hover:shadow-lg transition-all text-center">
        <div class="w-14 h-14 bg-secondary-container rounded-2xl flex items-center justify-center mx-auto mb-5">
          <span class="material-symbols-outlined text-on-secondary-container text-3xl">{{ $ins['icon'] }}</span>
        </div>
        <h4 class="text-lg font-bold text-primary mb-3">{{ $ins['title'] }}</h4>
        <p class="text-on-surface-variant text-sm">{{ $ins['desc'] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

@endsection
