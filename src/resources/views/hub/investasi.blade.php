@extends('hub.layouts.app')

@section('title', 'Peluang Investasi — BPKS Sabang')

@section('meta-desc', 'Peluang investasi di Kawasan Perdagangan Bebas dan Pelabuhan Bebas Sabang — insentif fiskal, sektor unggulan, dan prosedur investasi.')

@section('alpine-data', "investasiInterest()")

@section('breadcrumb')
<a href="{{ route('hub.home') }}" class="hover:text-primary">Beranda</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-primary font-semibold">Peluang Investasi</span>
@endsection

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative py-20 lg:py-28 bg-primary text-white overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
          <span class="material-symbols-outlined text-secondary-fixed text-sm">rocket_launch</span>
          <span class="text-white/90 text-xs font-semibold">Peluang Investasi</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tighter mb-6 leading-tight">Investasi di Kawasan Sabang</h1>
        <p class="text-primary-fixed-dim text-lg leading-relaxed mb-8">
          Sabang menawarkan berbagai insentif fiskal dan kemudahan berusaha sebagai Kawasan Perdagangan Bebas dan Pelabuhan Bebas. Temukan peluang investasi terbaik di gerbang barat Indonesia.
        </p>
        <div class="flex flex-wrap gap-3">
          <a href="#sektor" class="inline-flex items-center gap-2 bg-secondary-fixed text-on-secondary-fixed px-6 py-3 rounded-xl font-bold text-sm hover:bg-secondary-fixed-dim transition-colors">
            <span class="material-symbols-outlined text-lg">explore</span> Jelajahi Sektor
          </a>
          <a href="#form-minat" class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/20 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-white/25 transition-colors">
            <span class="material-symbols-outlined text-lg">edit_note</span> Ajukan Minat
          </a>
        </div>
      </div>
      <div class="hidden lg:grid grid-cols-2 gap-4">
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Luas Kawasan</span>
          <span class="text-2xl font-extrabold text-white">393 km²</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Realisasi Investasi</span>
          <span class="text-2xl font-extrabold text-secondary-fixed">Rp 1,2 T</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Pilar Ekonomi</span>
          <span class="text-2xl font-extrabold text-white">3 Sektor</span>
        </div>
        <div class="glass-dark rounded-2xl p-5 border border-white/10">
          <span class="text-white/50 text-xs font-semibold uppercase tracking-wider block mb-2">Status</span>
          <span class="text-2xl font-extrabold text-secondary-fixed">FTZ Aktif</span>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== MENGAPA SABANG ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-14 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Keunggulan Kawasan <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Mengapa Investasi di Sabang?</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto">Kawasan Sabang memiliki keunggulan strategis yang menjadikannya pilihan tepat untuk investasi jangka panjang.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal">
        <div class="w-12 h-12 bg-primary-fixed rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-primary">payments</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Bebas Bea Masuk</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Barang masuk dan keluar dari/ke kawasan bebas dari bea masuk, PPN, dan PPnBM sesuai UU No. 37/2000.</p>
      </div>
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal reveal-delay-1">
        <div class="w-12 h-12 bg-secondary-container rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-on-secondary-container">local_shipping</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Lokasi Strategis</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Berada di jalur pelayaran internasional Selat Malaka — akses langsung ke pasar ASEAN, India, dan Timur Tengah.</p>
      </div>
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal reveal-delay-2">
        <div class="w-12 h-12 bg-gold-light rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-gold">description</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Kemudahan Perizinan</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Pelayanan Terpadu Satu Pintu (PTSP) BPKS mempercepat proses perizinan berusaha di kawasan.</p>
      </div>
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal reveal-delay-3">
        <div class="w-12 h-12 bg-accent-light rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-accent">groups</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Dukungan Pemerintah</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Didukung langsung oleh Dewan Kawasan yang dipimpin Wakil Presiden RI dan kementerian terkait.</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== INSENTIF FISKAL ===== --}}
<section class="py-20 lg:py-28 bg-white">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 items-start">
      <div class="lg:col-span-2 reveal">
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Fasilitas
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-6">Insentif Fiskal &amp; Kemudahan</h2>
        <p class="text-on-surface-variant text-base leading-relaxed mb-6">
          Kawasan Sabang menawarkan berbagai insentif yang kompetitif dibanding kawasan ekonomi lainnya di Indonesia.
        </p>
        <div class="p-4 bg-accent-light rounded-xl border border-accent/10 flex items-start gap-3">
          <span class="material-symbols-outlined text-accent mt-0.5">gavel</span>
          <p class="text-xs text-on-surface-variant leading-relaxed"><strong>Dasar Hukum:</strong> UU No. 37 Tahun 2000 tentang Kawasan Perdagangan Bebas dan Pelabuhan Bebas Sabang.</p>
        </div>
      </div>
      <div class="lg:col-span-3 space-y-4 reveal reveal-delay-1">
        <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-secondary-container rounded-xl flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-on-secondary-container">money_off</span>
            </div>
            <div>
              <h3 class="text-sm font-bold text-on-surface mb-1">Pembebasan Bea Masuk & Cukai</h3>
              <p class="text-sm text-on-surface-variant leading-relaxed">Seluruh barang yang masuk ke kawasan Sabang dibebaskan dari bea masuk dan cukai. Berlaku untuk bahan baku, barang modal, dan barang konsumsi.</p>
            </div>
          </div>
        </div>
        <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-primary-fixed rounded-xl flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-primary">receipt_long</span>
            </div>
            <div>
              <h3 class="text-sm font-bold text-on-surface mb-1">Pembebasan PPN & PPnBM</h3>
              <p class="text-sm text-on-surface-variant leading-relaxed">Penyerahan Barang Kena Pajak dan Jasa Kena Pajak di dalam kawasan tidak dipungut PPN dan PPnBM.</p>
            </div>
          </div>
        </div>
        <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-gold-light rounded-xl flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-gold">corporate_fare</span>
            </div>
            <div>
              <h3 class="text-sm font-bold text-on-surface mb-1">Fasilitas PPh (Tax Holiday / Tax Allowance)</h3>
              <p class="text-sm text-on-surface-variant leading-relaxed">Investor dapat memperoleh fasilitas pengurangan PPh Badan melalui skema Tax Holiday atau Tax Allowance sesuai ketentuan yang berlaku.</p>
            </div>
          </div>
        </div>
        <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-accent-light rounded-xl flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-accent">speed</span>
            </div>
            <div>
              <h3 class="text-sm font-bold text-on-surface mb-1">PTSP — Perizinan Cepat</h3>
              <p class="text-sm text-on-surface-variant leading-relaxed">Pelayanan Terpadu Satu Pintu BPKS memproses seluruh perizinan usaha di kawasan — dari izin prinsip, izin usaha, hingga izin lingkungan.</p>
            </div>
          </div>
        </div>
        <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-secondary-container rounded-xl flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-on-secondary-container">real_estate_agent</span>
            </div>
            <div>
              <h3 class="text-sm font-bold text-on-surface mb-1">Hak Atas Tanah</h3>
              <p class="text-sm text-on-surface-variant leading-relaxed">Investor dapat memperoleh HGB (Hak Guna Bangunan) dan HGU (Hak Guna Usaha) di atas tanah yang dikelola BPKS dengan jangka waktu panjang.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== SEKTOR UNGGULAN ===== --}}
<section id="sektor" class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-14 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Sektor Investasi <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Sektor Unggulan</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto">Tiga pilar utama pengembangan kawasan yang menjadi fokus investasi strategis di Sabang.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      {{-- Pariwisata --}}
      <div class="bg-white rounded-3xl overflow-hidden border border-outline-variant/10 shadow-sm group reveal">
        <div class="h-48 bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center">
          <span class="material-symbols-outlined text-white/30" style="font-size:80px">beach_access</span>
        </div>
        <div class="p-6">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-3 h-3 bg-[#22c55e] rounded-full"></div>
            <span class="text-xs font-bold text-secondary uppercase tracking-wider">Pariwisata</span>
          </div>
          <h3 class="text-lg font-bold text-on-surface mb-3">Pengembangan Pariwisata Terintegrasi</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed mb-4">Eco-resort, wisata bahari, diving & snorkeling, konservasi terumbu karang, dan wisata budaya di Pulau Weh, Breuh, dan Nasi.</p>
          <div class="space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-secondary">check_circle</span> Pantai premium & taman laut</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-secondary">check_circle</span> 366 ribu wisatawan per tahun</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-secondary">check_circle</span> Kawasan eco-resort & homestay</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-secondary">check_circle</span> Event MICE & sport tourism</div>
          </div>
        </div>
      </div>

      {{-- Kepelabuhanan --}}
      <div class="bg-white rounded-3xl overflow-hidden border border-outline-variant/10 shadow-sm group reveal reveal-delay-1">
        <div class="h-48 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
          <span class="material-symbols-outlined text-white/30" style="font-size:80px">directions_boat</span>
        </div>
        <div class="p-6">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-3 h-3 bg-[#3b82f6] rounded-full"></div>
            <span class="text-xs font-bold text-accent uppercase tracking-wider">Kepelabuhanan</span>
          </div>
          <h3 class="text-lg font-bold text-on-surface mb-3">Pengembangan Kepelabuhanan</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed mb-4">Hub logistik internasional, terminal cruise, bunkering, ship repair, dan layanan maritim di Teluk Sabang.</p>
          <div class="space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-accent">check_circle</span> Pelabuhan bebas internasional</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-accent">check_circle</span> 276 layanan kepelabuhanan</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-accent">check_circle</span> Oil bunkering & ship repair</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-accent">check_circle</span> Terminal cruise internasional</div>
          </div>
        </div>
      </div>

      {{-- Perikanan --}}
      <div class="bg-white rounded-3xl overflow-hidden border border-outline-variant/10 shadow-sm group reveal reveal-delay-2">
        <div class="h-48 bg-gradient-to-br from-red-500 to-rose-600 flex items-center justify-center">
          <span class="material-symbols-outlined text-white/30" style="font-size:80px">set_meal</span>
        </div>
        <div class="p-6">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-3 h-3 bg-[#ef4444] rounded-full"></div>
            <span class="text-xs font-bold text-error uppercase tracking-wider">Perikanan</span>
          </div>
          <h3 class="text-lg font-bold text-on-surface mb-3">Perikanan &amp; Budidaya Kelautan</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed mb-4">Cold storage, pelabuhan perikanan modern, budidaya lobster, rumput laut, dan hilirisasi produk kelautan.</p>
          <div class="space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-error">check_circle</span> Cold storage 500 ton</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-error">check_circle</span> Pelabuhan perikanan modern</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-error">check_circle</span> Budidaya lobster & rumput laut</div>
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-sm text-error">check_circle</span> Hilirisasi produk laut</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== PROSEDUR INVESTASI ===== --}}
<section class="py-20 lg:py-28 bg-white">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-14 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Prosedur <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Langkah Investasi</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto">Proses investasi di Kawasan Sabang melalui Pelayanan Terpadu Satu Pintu (PTSP) BPKS.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
      <div class="relative bg-surface rounded-2xl p-6 border border-outline-variant/10 reveal">
        <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-extrabold text-sm mb-4">1</div>
        <h3 class="text-sm font-bold text-on-surface mb-2">Konsultasi Awal</h3>
        <p class="text-xs text-on-surface-variant leading-relaxed">Hubungi BPKS untuk konsultasi rencana investasi dan ketersediaan lahan/fasilitas.</p>
        <div class="hidden lg:block absolute -right-3 top-1/2 -translate-y-1/2 z-10">
          <span class="material-symbols-outlined text-outline-variant">arrow_forward</span>
        </div>
      </div>
      <div class="relative bg-surface rounded-2xl p-6 border border-outline-variant/10 reveal reveal-delay-1">
        <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-extrabold text-sm mb-4">2</div>
        <h3 class="text-sm font-bold text-on-surface mb-2">Pengajuan Izin Prinsip</h3>
        <p class="text-xs text-on-surface-variant leading-relaxed">Ajukan surat izin prinsip investasi melalui PTSP BPKS dengan dokumen persyaratan.</p>
        <div class="hidden lg:block absolute -right-3 top-1/2 -translate-y-1/2 z-10">
          <span class="material-symbols-outlined text-outline-variant">arrow_forward</span>
        </div>
      </div>
      <div class="relative bg-surface rounded-2xl p-6 border border-outline-variant/10 reveal reveal-delay-2">
        <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-extrabold text-sm mb-4">3</div>
        <h3 class="text-sm font-bold text-on-surface mb-2">Izin Usaha & Lingkungan</h3>
        <p class="text-xs text-on-surface-variant leading-relaxed">Proses izin usaha, AMDAL/UKL-UPL, dan perizinan terkait lainnya secara terpadu.</p>
        <div class="hidden lg:block absolute -right-3 top-1/2 -translate-y-1/2 z-10">
          <span class="material-symbols-outlined text-outline-variant">arrow_forward</span>
        </div>
      </div>
      <div class="relative bg-surface rounded-2xl p-6 border border-outline-variant/10 reveal reveal-delay-3">
        <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-extrabold text-sm mb-4">4</div>
        <h3 class="text-sm font-bold text-on-surface mb-2">Perjanjian & Kontrak</h3>
        <p class="text-xs text-on-surface-variant leading-relaxed">Penandatanganan perjanjian pemanfaatan lahan/aset dan kontrak kerjasama investasi.</p>
        <div class="hidden lg:block absolute -right-3 top-1/2 -translate-y-1/2 z-10">
          <span class="material-symbols-outlined text-outline-variant">arrow_forward</span>
        </div>
      </div>
      <div class="bg-secondary/5 rounded-2xl p-6 border border-secondary/15 reveal reveal-delay-3">
        <div class="w-10 h-10 bg-secondary rounded-xl flex items-center justify-center text-white font-extrabold text-sm mb-4">5</div>
        <h3 class="text-sm font-bold text-on-surface mb-2">Operasional</h3>
        <p class="text-xs text-on-surface-variant leading-relaxed">Investor mulai beroperasi dengan dukungan penuh dari BPKS — monitoring dan fasilitasi berkelanjutan.</p>
      </div>
    </div>

    <div class="text-center mt-10 reveal">
      <a href="{{ route('hub.perizinan') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-xl font-bold text-sm hover:bg-primary-container hover:text-on-primary-container transition-colors">
        <span class="material-symbols-outlined text-lg">description</span> Lihat Detail Prosedur & Persyaratan Perizinan
      </a>
    </div>
  </div>
</section>

{{-- ===== FORM MINAT INVESTASI ===== --}}
<section id="form-minat" class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
      {{-- Left info --}}
      <div class="lg:col-span-2 reveal">
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Hubungi Kami
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-6">Tertarik Berinvestasi?</h2>
        <p class="text-on-surface-variant text-base leading-relaxed mb-8">
          Isi formulir di samping dan tim investasi BPKS akan menghubungi Anda dalam waktu 2x24 jam kerja. Atau hubungi kami langsung melalui:
        </p>

        <div class="space-y-4">
          <div class="flex items-start gap-4 p-4 bg-white rounded-xl border border-outline-variant/10 shadow-sm">
            <div class="w-10 h-10 bg-primary-fixed rounded-xl flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-primary">mail</span>
            </div>
            <div>
              <span class="text-sm font-bold text-on-surface block">Email</span>
              <span class="text-sm text-on-surface-variant">investasi@bpks.go.id</span>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 bg-white rounded-xl border border-outline-variant/10 shadow-sm">
            <div class="w-10 h-10 bg-secondary-container rounded-xl flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-on-secondary-container">call</span>
            </div>
            <div>
              <span class="text-sm font-bold text-on-surface block">Telepon / WhatsApp</span>
              <span class="text-sm text-on-surface-variant">+62 652 22144</span>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 bg-white rounded-xl border border-outline-variant/10 shadow-sm">
            <div class="w-10 h-10 bg-gold-light rounded-xl flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-gold">location_on</span>
            </div>
            <div>
              <span class="text-sm font-bold text-on-surface block">Kantor BPKS Sabang</span>
              <span class="text-sm text-on-surface-variant">Jl. Panglima Polem No. 1, Sabang, Aceh</span>
            </div>
          </div>
        </div>

        <div class="mt-8 p-4 bg-accent-light rounded-xl border border-accent/10 flex items-start gap-3">
          <span class="material-symbols-outlined text-accent mt-0.5">verified</span>
          <p class="text-xs text-on-surface-variant leading-relaxed">Data Anda dijaga kerahasiaannya dan hanya digunakan untuk keperluan follow-up investasi oleh tim BPKS.</p>
        </div>
      </div>

      {{-- Right form --}}
      <div class="lg:col-span-3 reveal reveal-delay-1">
        <div class="bg-white rounded-3xl p-8 lg:p-10 border border-outline-variant/10 shadow-lg">
          <h3 class="text-xl font-bold text-on-surface mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">edit_note</span> Formulir Minat Investasi
          </h3>

          <form @submit.prevent="submitForm()" class="space-y-5">
            {{-- Nama & Perusahaan --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-on-surface mb-1.5">Nama Lengkap <span class="text-error">*</span></label>
                <input x-model="form.nama" type="text" required placeholder="Masukkan nama lengkap"
                  class="w-full px-4 py-3 bg-surface rounded-xl border border-outline-variant/20 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors placeholder:text-on-surface-variant/40" />
              </div>
              <div>
                <label class="block text-xs font-bold text-on-surface mb-1.5">Perusahaan / Instansi</label>
                <input x-model="form.perusahaan" type="text" placeholder="Nama perusahaan (opsional)"
                  class="w-full px-4 py-3 bg-surface rounded-xl border border-outline-variant/20 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors placeholder:text-on-surface-variant/40" />
              </div>
            </div>

            {{-- Email & Telepon --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-on-surface mb-1.5">Email <span class="text-error">*</span></label>
                <input x-model="form.email" type="email" required placeholder="email@contoh.com"
                  class="w-full px-4 py-3 bg-surface rounded-xl border border-outline-variant/20 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors placeholder:text-on-surface-variant/40" />
              </div>
              <div>
                <label class="block text-xs font-bold text-on-surface mb-1.5">No. Telepon / WhatsApp <span class="text-error">*</span></label>
                <input x-model="form.telepon" type="tel" required placeholder="+62 812 xxxx xxxx"
                  class="w-full px-4 py-3 bg-surface rounded-xl border border-outline-variant/20 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors placeholder:text-on-surface-variant/40" />
              </div>
            </div>

            {{-- Sektor --}}
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1.5">Sektor Investasi yang Diminati <span class="text-error">*</span></label>
              <select x-model="form.sektor" required
                class="w-full px-4 py-3 bg-surface rounded-xl border border-outline-variant/20 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                <option value="">— Pilih sektor —</option>
                <option value="pariwisata">Pariwisata (Eco-resort, Diving, Wisata Bahari)</option>
                <option value="kepelabuhanan">Kepelabuhanan (Logistik, Bunkering, Ship Repair)</option>
                <option value="perikanan">Perikanan & Kelautan (Cold Storage, Budidaya)</option>
                <option value="infrastruktur">Infrastruktur Penunjang</option>
                <option value="lainnya">Lainnya</option>
              </select>
            </div>

            {{-- Estimasi Investasi --}}
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1.5">Estimasi Nilai Investasi</label>
              <select x-model="form.estimasi"
                class="w-full px-4 py-3 bg-surface rounded-xl border border-outline-variant/20 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                <option value="">— Pilih range (opsional) —</option>
                <option value="<1M">< Rp 1 Miliar</option>
                <option value="1-10M">Rp 1 — 10 Miliar</option>
                <option value="10-50M">Rp 10 — 50 Miliar</option>
                <option value="50-100M">Rp 50 — 100 Miliar</option>
                <option value=">100M">> Rp 100 Miliar</option>
              </select>
            </div>

            {{-- Pesan --}}
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1.5">Deskripsi Rencana Investasi</label>
              <textarea x-model="form.pesan" rows="4" placeholder="Jelaskan secara singkat rencana atau pertanyaan Anda tentang investasi di Kawasan Sabang..."
                class="w-full px-4 py-3 bg-surface rounded-xl border border-outline-variant/20 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors placeholder:text-on-surface-variant/40 resize-none"></textarea>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-between pt-2">
              <p class="text-[10px] text-on-surface-variant"><span class="text-error">*</span> Wajib diisi</p>
              <button type="submit" :disabled="submitting"
                class="inline-flex items-center gap-2 bg-primary text-on-primary px-8 py-3 rounded-xl font-bold text-sm hover:bg-primary-container hover:text-on-primary-container transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                <span class="material-symbols-outlined text-lg" x-show="!submitting">send</span>
                <span class="material-symbols-outlined text-lg animate-spin" x-show="submitting" x-cloak>progress_activity</span>
                <span x-text="submitting ? 'Mengirim...' : 'Kirim Minat Investasi'"></span>
              </button>
            </div>
          </form>

          {{-- Success state --}}
          <div x-show="submitted" x-transition x-cloak class="mt-6 p-6 bg-secondary/5 rounded-2xl border border-secondary/15 text-center">
            <span class="material-symbols-outlined text-secondary text-4xl mb-3 block">check_circle</span>
            <h4 class="text-lg font-bold text-on-surface mb-1">Terima Kasih!</h4>
            <p class="text-sm text-on-surface-variant">Formulir minat investasi Anda telah terkirim. Tim BPKS akan menghubungi Anda dalam 2x24 jam kerja.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== CTA ===== --}}
<section class="py-16 bg-primary text-white">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 text-center">
    <h2 class="text-2xl md:text-3xl font-extrabold tracking-tighter mb-4">Siap Memulai Investasi di Sabang?</h2>
    <p class="text-primary-fixed-dim text-base mb-8 max-w-xl mx-auto">
      Hubungi tim investasi BPKS atau kunjungi kantor kami untuk konsultasi langsung.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="mailto:investasi@bpks.go.id" class="inline-flex items-center gap-2 bg-secondary-fixed text-on-secondary-fixed px-6 py-3 rounded-xl font-bold text-sm hover:bg-secondary-fixed-dim transition-colors">
        <span class="material-symbols-outlined text-lg">mail</span> Email Tim Investasi
      </a>
      <a href="tel:+6265222144" class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/20 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-white/25 transition-colors">
        <span class="material-symbols-outlined text-lg">call</span> +62 652 22144
      </a>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
function investasiInterest() {
  return {
    form: {
      nama: '',
      perusahaan: '',
      email: '',
      telepon: '',
      sektor: '',
      estimasi: '',
      pesan: ''
    },
    submitting: false,
    submitted: false,

    submitForm() {
      this.submitting = true;

      // Build mailto body
      const subject = encodeURIComponent('Minat Investasi — ' + (this.form.perusahaan || this.form.nama));
      const body = encodeURIComponent(
        'Nama: ' + this.form.nama + '\n' +
        'Perusahaan: ' + (this.form.perusahaan || '-') + '\n' +
        'Email: ' + this.form.email + '\n' +
        'Telepon: ' + this.form.telepon + '\n' +
        'Sektor: ' + this.form.sektor + '\n' +
        'Estimasi Investasi: ' + (this.form.estimasi || '-') + '\n\n' +
        'Deskripsi:\n' + (this.form.pesan || '-')
      );

      // Open mailto link
      window.location.href = 'mailto:investasi@bpks.go.id?subject=' + subject + '&body=' + body;

      // Show success after brief delay
      setTimeout(() => {
        this.submitting = false;
        this.submitted = true;
      }, 1500);
    }
  };
}
</script>
@endsection
