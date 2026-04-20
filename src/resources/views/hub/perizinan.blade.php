@extends('hub.layouts.app')

@section('title', 'Pendaftaran & Perizinan Usaha — BPKS Sabang')

@section('meta-desc', 'Panduan lengkap pendaftaran dan perizinan usaha di Kawasan Sabang — dibantu sepenuhnya oleh BPKS melalui Pelayanan Terpadu Satu Pintu (PTSP).')

@section('alpine-data', "perizinanPage()")

@section('breadcrumb')
<a href="{{ route('hub.home') }}" class="hover:text-primary">Beranda</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<a href="{{ route('hub.investasi') }}" class="hover:text-primary">Investasi</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-primary font-semibold">Perizinan Usaha</span>
@endsection

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative py-20 lg:py-28 bg-primary text-white overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
          <span class="material-symbols-outlined text-secondary-fixed text-sm">description</span>
          <span class="text-white/90 text-xs font-semibold">Perizinan Usaha</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tighter mb-6 leading-tight">Pendaftaran &amp; Perizinan Usaha</h1>
        <p class="text-primary-fixed-dim text-lg leading-relaxed mb-8">
          Semua proses perizinan <strong class="text-white">dibantu sepenuhnya oleh BPKS</strong> melalui Pelayanan Terpadu Satu Pintu (PTSP). Anda cukup datang, kami urus semuanya.
        </p>
        <div class="flex flex-wrap gap-3">
          <a href="#alur" class="inline-flex items-center gap-2 bg-secondary-fixed text-on-secondary-fixed px-6 py-3 rounded-xl font-bold text-sm hover:bg-secondary-fixed-dim transition-colors">
            <span class="material-symbols-outlined text-lg">route</span> Lihat Alur Perizinan
          </a>
          <a href="#dokumen" class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/20 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-white/25 transition-colors">
            <span class="material-symbols-outlined text-lg">folder_open</span> Persyaratan Dokumen
          </a>
        </div>
      </div>
      <div class="hidden lg:block">
        <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 bg-secondary-fixed rounded-2xl flex items-center justify-center">
              <span class="material-symbols-outlined text-on-secondary-fixed text-2xl">verified</span>
            </div>
            <div>
              <span class="text-lg font-extrabold text-white block">Semua Diurus BPKS</span>
              <span class="text-sm text-white/50">Anda tidak perlu repot</span>
            </div>
          </div>
          <div class="space-y-3">
            <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3">
              <span class="material-symbols-outlined text-secondary-fixed">check_circle</span>
              <span class="text-sm text-white/80">Konsultasi gratis & pendampingan penuh</span>
            </div>
            <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3">
              <span class="material-symbols-outlined text-secondary-fixed">check_circle</span>
              <span class="text-sm text-white/80">Satu pintu — tidak perlu ke banyak instansi</span>
            </div>
            <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3">
              <span class="material-symbols-outlined text-secondary-fixed">check_circle</span>
              <span class="text-sm text-white/80">Proses transparan & bisa dipantau</span>
            </div>
            <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3">
              <span class="material-symbols-outlined text-secondary-fixed">check_circle</span>
              <span class="text-sm text-white/80">Tanpa biaya tersembunyi</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== KEMUDAHAN PTSP ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-14 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Pelayanan Terpadu <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Satu Pintu, Semua Selesai</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto">BPKS mengoperasikan PTSP (Pelayanan Terpadu Satu Pintu) yang menangani <strong>seluruh perizinan</strong> dari awal hingga akhir. Investor cukup datang ke satu tempat.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal">
        <div class="w-12 h-12 bg-secondary-container rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-on-secondary-container">support_agent</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Konsultasi & Pendampingan Gratis</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Tim BPKS mendampingi dari tahap awal — menjelaskan prosedur, menyiapkan dokumen, hingga izin terbit. Tanpa biaya konsultasi.</p>
      </div>
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal reveal-delay-1">
        <div class="w-12 h-12 bg-primary-fixed rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-primary">pin_drop</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Satu Lokasi, Semua Instansi</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Tidak perlu bolak-balik ke berbagai instansi. PTSP BPKS mengkoordinasikan semua pihak terkait: pajak, lingkungan, pertanahan, dan lainnya.</p>
      </div>
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal reveal-delay-2">
        <div class="w-12 h-12 bg-gold-light rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-gold">timer</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Proses Cepat & Transparan</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Standar waktu layanan yang jelas untuk setiap jenis izin. Progres bisa dipantau secara langsung oleh pemohon.</p>
      </div>
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal">
        <div class="w-12 h-12 bg-accent-light rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-accent">language</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Terbuka untuk Investor Asing</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Investor asing mendapat perlakuan dan pendampingan yang sama. BPKS membantu koordinasi dengan BKPM dan instansi pusat.</p>
      </div>
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal reveal-delay-1">
        <div class="w-12 h-12 bg-secondary-container rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-on-secondary-container">shield</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">Kepastian Hukum</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Seluruh perizinan berdasarkan UU No. 37/2000 dan peraturan turunannya. Hak investor dilindungi secara hukum.</p>
      </div>
      <div class="bg-white rounded-2xl p-6 border border-outline-variant/10 shadow-sm reveal reveal-delay-2">
        <div class="w-12 h-12 bg-primary-fixed rounded-xl flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-primary">handshake</span>
        </div>
        <h3 class="text-base font-bold text-on-surface mb-2">After-Care & Fasilitasi</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Setelah izin terbit, BPKS tetap mendampingi: fasilitasi operasional, perpanjangan izin, dan penyelesaian masalah di lapangan.</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== ALUR PERIZINAN ===== --}}
<section id="alur" class="py-20 lg:py-28 bg-white">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-14 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Alur Proses <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Alur Perizinan Usaha</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto">Dari pendaftaran hingga operasional — setiap langkah didampingi penuh oleh BPKS.</p>
    </div>

    {{-- Timeline --}}
    <div class="relative max-w-3xl mx-auto">
      {{-- Vertical line --}}
      <div class="absolute left-6 lg:left-1/2 lg:-translate-x-px top-0 bottom-0 w-0.5 bg-outline-variant/20"></div>

      {{-- Step 1 --}}
      <div class="relative flex items-start gap-6 lg:gap-12 mb-12 reveal">
        <div class="lg:w-1/2 lg:text-right lg:pr-12 hidden lg:block">
          <span class="inline-block text-xs font-bold text-secondary bg-secondary/10 px-3 py-1 rounded-full mb-2">Langkah 1</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Konsultasi Awal</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">Datang ke PTSP BPKS atau hubungi via telepon/email. Jelaskan rencana usaha Anda. Tim kami akan memberi arahan tentang jenis izin yang diperlukan, lokasi yang tersedia, dan estimasi waktu.</p>
          <div class="mt-3 flex items-center justify-end gap-2 text-xs text-secondary font-semibold">
            <span class="material-symbols-outlined text-sm">schedule</span> Gratis, langsung dilayani
          </div>
        </div>
        <div class="relative z-10 shrink-0">
          <div class="w-12 h-12 bg-secondary rounded-2xl flex items-center justify-center text-white font-extrabold shadow-lg shadow-secondary/30">1</div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 lg:hidden flex-1">
          <span class="inline-block text-xs font-bold text-secondary bg-secondary/10 px-3 py-1 rounded-full mb-2">Langkah 1</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Konsultasi Awal</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">Datang ke PTSP BPKS atau hubungi via telepon/email. Jelaskan rencana usaha Anda. Tim kami akan memberi arahan tentang jenis izin yang diperlukan dan estimasi waktu.</p>
          <div class="mt-3 flex items-center gap-2 text-xs text-secondary font-semibold">
            <span class="material-symbols-outlined text-sm">schedule</span> Gratis, langsung dilayani
          </div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 hidden lg:block"></div>
      </div>

      {{-- Step 2 --}}
      <div class="relative flex items-start gap-6 lg:gap-12 mb-12 reveal reveal-delay-1">
        <div class="lg:w-1/2 lg:text-right lg:pr-12 hidden lg:block"></div>
        <div class="relative z-10 shrink-0">
          <div class="w-12 h-12 bg-primary rounded-2xl flex items-center justify-center text-white font-extrabold shadow-lg shadow-primary/30">2</div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 flex-1">
          <span class="inline-block text-xs font-bold text-accent bg-accent-light px-3 py-1 rounded-full mb-2">Langkah 2</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Pendaftaran & Pengajuan Izin Prinsip</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">Serahkan dokumen pendaftaran ke PTSP. BPKS membantu memeriksa kelengkapan dan menyiapkan berkas. Izin prinsip menjadi dasar untuk memulai persiapan investasi.</p>
          <div class="mt-3 flex items-center gap-2 text-xs text-accent font-semibold">
            <span class="material-symbols-outlined text-sm">schedule</span> 3–5 hari kerja
          </div>
        </div>
      </div>

      {{-- Step 3 --}}
      <div class="relative flex items-start gap-6 lg:gap-12 mb-12 reveal reveal-delay-2">
        <div class="lg:w-1/2 lg:text-right lg:pr-12 hidden lg:block">
          <span class="inline-block text-xs font-bold text-gold bg-gold-light px-3 py-1 rounded-full mb-2">Langkah 3</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Izin Lokasi & Lingkungan</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">BPKS mengurus izin lokasi, rekomendasi tata ruang, dan dokumen lingkungan (AMDAL/UKL-UPL) secara terkoordinasi dengan instansi terkait. Anda tidak perlu mengurus sendiri.</p>
          <div class="mt-3 flex items-center justify-end gap-2 text-xs text-gold font-semibold">
            <span class="material-symbols-outlined text-sm">schedule</span> 7–14 hari kerja (dibantu BPKS)
          </div>
        </div>
        <div class="relative z-10 shrink-0">
          <div class="w-12 h-12 bg-gold rounded-2xl flex items-center justify-center text-white font-extrabold shadow-lg shadow-gold/30">3</div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 lg:hidden flex-1">
          <span class="inline-block text-xs font-bold text-gold bg-gold-light px-3 py-1 rounded-full mb-2">Langkah 3</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Izin Lokasi & Lingkungan</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">BPKS mengurus izin lokasi, rekomendasi tata ruang, dan dokumen lingkungan secara terkoordinasi. Anda tidak perlu mengurus sendiri.</p>
          <div class="mt-3 flex items-center gap-2 text-xs text-gold font-semibold">
            <span class="material-symbols-outlined text-sm">schedule</span> 7–14 hari kerja (dibantu BPKS)
          </div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 hidden lg:block"></div>
      </div>

      {{-- Step 4 --}}
      <div class="relative flex items-start gap-6 lg:gap-12 mb-12 reveal reveal-delay-3">
        <div class="lg:w-1/2 lg:text-right lg:pr-12 hidden lg:block"></div>
        <div class="relative z-10 shrink-0">
          <div class="w-12 h-12 bg-primary rounded-2xl flex items-center justify-center text-white font-extrabold shadow-lg shadow-primary/30">4</div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 flex-1">
          <span class="inline-block text-xs font-bold text-primary bg-primary-fixed px-3 py-1 rounded-full mb-2">Langkah 4</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Izin Usaha Tetap</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">Setelah izin prinsip dan lingkungan terbit, BPKS memproses izin usaha tetap (IUT). Termasuk izin sektor khusus jika diperlukan (pariwisata, perikanan, kepelabuhanan).</p>
          <div class="mt-3 flex items-center gap-2 text-xs text-primary font-semibold">
            <span class="material-symbols-outlined text-sm">schedule</span> 5–7 hari kerja
          </div>
        </div>
      </div>

      {{-- Step 5 --}}
      <div class="relative flex items-start gap-6 lg:gap-12 mb-12 reveal reveal-delay-3">
        <div class="lg:w-1/2 lg:text-right lg:pr-12 hidden lg:block">
          <span class="inline-block text-xs font-bold text-accent bg-accent-light px-3 py-1 rounded-full mb-2">Langkah 5</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Perjanjian Pemanfaatan Lahan / Aset</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">Penandatanganan kontrak pemanfaatan lahan atau aset BMN yang dikelola BPKS. Hak Guna Bangunan (HGB) atau Hak Guna Usaha (HGU) diterbitkan dengan jangka waktu panjang.</p>
          <div class="mt-3 flex items-center justify-end gap-2 text-xs text-accent font-semibold">
            <span class="material-symbols-outlined text-sm">schedule</span> 7–14 hari kerja
          </div>
        </div>
        <div class="relative z-10 shrink-0">
          <div class="w-12 h-12 bg-accent rounded-2xl flex items-center justify-center text-white font-extrabold shadow-lg shadow-accent/30">5</div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 lg:hidden flex-1">
          <span class="inline-block text-xs font-bold text-accent bg-accent-light px-3 py-1 rounded-full mb-2">Langkah 5</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Perjanjian Pemanfaatan Lahan / Aset</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">Penandatanganan kontrak pemanfaatan lahan atau aset BMN. HGB atau HGU diterbitkan dengan jangka waktu panjang.</p>
          <div class="mt-3 flex items-center gap-2 text-xs text-accent font-semibold">
            <span class="material-symbols-outlined text-sm">schedule</span> 7–14 hari kerja
          </div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 hidden lg:block"></div>
      </div>

      {{-- Step 6 --}}
      <div class="relative flex items-start gap-6 lg:gap-12 reveal reveal-delay-3">
        <div class="lg:w-1/2 lg:text-right lg:pr-12 hidden lg:block"></div>
        <div class="relative z-10 shrink-0">
          <div class="w-12 h-12 bg-secondary rounded-2xl flex items-center justify-center text-white font-extrabold shadow-lg shadow-secondary/30">
            <span class="material-symbols-outlined">flag</span>
          </div>
        </div>
        <div class="lg:w-1/2 lg:pl-12 flex-1">
          <span class="inline-block text-xs font-bold text-secondary bg-secondary/10 px-3 py-1 rounded-full mb-2">Selesai</span>
          <h3 class="text-lg font-bold text-on-surface mb-2">Mulai Beroperasi!</h3>
          <p class="text-sm text-on-surface-variant leading-relaxed">Investor mulai beroperasi dengan izin lengkap. BPKS tetap mendampingi: monitoring berkala, fasilitasi perpanjangan izin, dan bantuan penyelesaian kendala operasional.</p>
          <div class="mt-3 flex items-center gap-2 text-xs text-secondary font-semibold">
            <span class="material-symbols-outlined text-sm">verified</span> Pendampingan berkelanjutan
          </div>
        </div>
      </div>
    </div>

    {{-- Summary --}}
    <div class="mt-16 max-w-3xl mx-auto reveal">
      <div class="bg-secondary/5 border border-secondary/15 rounded-3xl p-8 text-center">
        <span class="material-symbols-outlined text-secondary text-4xl mb-3 block">rocket_launch</span>
        <h3 class="text-xl font-bold text-on-surface mb-2">Estimasi Total: 3–6 Minggu</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed max-w-lg mx-auto">Dari konsultasi awal hingga mulai operasional. Semua proses diurus BPKS — Anda hanya perlu menyiapkan dokumen yang diminta.</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== JENIS PERIZINAN ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="text-center mb-14 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> Jenis Layanan <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Perizinan yang Dilayani PTSP</h2>
      <p class="text-on-surface-variant max-w-2xl mx-auto">Seluruh izin berikut bisa diurus di satu tempat — PTSP BPKS Sabang.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" x-data="{ active: null }">
      {{-- Card 1 --}}
      <div @click="active = active === 1 ? null : 1" class="bg-white rounded-2xl border border-outline-variant/10 shadow-sm overflow-hidden cursor-pointer group reveal">
        <div class="p-6 flex items-start gap-4">
          <div class="w-10 h-10 bg-primary-fixed rounded-xl flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-primary">article</span>
          </div>
          <div class="flex-1">
            <h3 class="text-sm font-bold text-on-surface mb-1">Izin Prinsip Investasi</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Persetujuan awal untuk memulai kegiatan investasi di kawasan.</p>
          </div>
          <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors" :class="active === 1 && 'rotate-180'">expand_more</span>
        </div>
        <div x-show="active === 1" x-collapse class="px-6 pb-6 border-t border-outline-variant/5">
          <div class="pt-4 space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Waktu proses: 3 hari kerja</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Syarat: proposal investasi, akta perusahaan, NPWP</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> BPKS membantu review & penyiapan dokumen</div>
          </div>
        </div>
      </div>

      {{-- Card 2 --}}
      <div @click="active = active === 2 ? null : 2" class="bg-white rounded-2xl border border-outline-variant/10 shadow-sm overflow-hidden cursor-pointer group reveal reveal-delay-1">
        <div class="p-6 flex items-start gap-4">
          <div class="w-10 h-10 bg-secondary-container rounded-xl flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-on-secondary-container">location_on</span>
          </div>
          <div class="flex-1">
            <h3 class="text-sm font-bold text-on-surface mb-1">Izin Lokasi</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Persetujuan lokasi untuk kegiatan usaha dalam kawasan.</p>
          </div>
          <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors" :class="active === 2 && 'rotate-180'">expand_more</span>
        </div>
        <div x-show="active === 2" x-collapse class="px-6 pb-6 border-t border-outline-variant/5">
          <div class="pt-4 space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Waktu proses: 5 hari kerja</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Koordinasi tata ruang oleh BPKS</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Survey lokasi didampingi petugas</div>
          </div>
        </div>
      </div>

      {{-- Card 3 --}}
      <div @click="active = active === 3 ? null : 3" class="bg-white rounded-2xl border border-outline-variant/10 shadow-sm overflow-hidden cursor-pointer group reveal reveal-delay-2">
        <div class="p-6 flex items-start gap-4">
          <div class="w-10 h-10 bg-gold-light rounded-xl flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-gold">eco</span>
          </div>
          <div class="flex-1">
            <h3 class="text-sm font-bold text-on-surface mb-1">Izin Lingkungan (AMDAL/UKL-UPL)</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Dokumen analisis dampak lingkungan sesuai skala usaha.</p>
          </div>
          <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors" :class="active === 3 && 'rotate-180'">expand_more</span>
        </div>
        <div x-show="active === 3" x-collapse class="px-6 pb-6 border-t border-outline-variant/5">
          <div class="pt-4 space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Waktu proses: 7–14 hari kerja</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> BPKS berkoordinasi dengan DLHK</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Pendampingan penyusunan dokumen</div>
          </div>
        </div>
      </div>

      {{-- Card 4 --}}
      <div @click="active = active === 4 ? null : 4" class="bg-white rounded-2xl border border-outline-variant/10 shadow-sm overflow-hidden cursor-pointer group reveal">
        <div class="p-6 flex items-start gap-4">
          <div class="w-10 h-10 bg-accent-light rounded-xl flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-accent">storefront</span>
          </div>
          <div class="flex-1">
            <h3 class="text-sm font-bold text-on-surface mb-1">Izin Usaha Tetap (IUT)</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Izin operasional untuk menjalankan kegiatan usaha secara penuh.</p>
          </div>
          <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors" :class="active === 4 && 'rotate-180'">expand_more</span>
        </div>
        <div x-show="active === 4" x-collapse class="px-6 pb-6 border-t border-outline-variant/5">
          <div class="pt-4 space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Waktu proses: 5–7 hari kerja</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Termasuk izin sektor (pariwisata, perikanan, dll)</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Dapat diperpanjang melalui PTSP</div>
          </div>
        </div>
      </div>

      {{-- Card 5 --}}
      <div @click="active = active === 5 ? null : 5" class="bg-white rounded-2xl border border-outline-variant/10 shadow-sm overflow-hidden cursor-pointer group reveal reveal-delay-1">
        <div class="p-6 flex items-start gap-4">
          <div class="w-10 h-10 bg-primary-fixed rounded-xl flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-primary">apartment</span>
          </div>
          <div class="flex-1">
            <h3 class="text-sm font-bold text-on-surface mb-1">Izin Mendirikan Bangunan (IMB)</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Persetujuan untuk pembangunan fasilitas fisik di kawasan.</p>
          </div>
          <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors" :class="active === 5 && 'rotate-180'">expand_more</span>
        </div>
        <div x-show="active === 5" x-collapse class="px-6 pb-6 border-t border-outline-variant/5">
          <div class="pt-4 space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Waktu proses: 7–10 hari kerja</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Syarat: gambar teknis & RAB</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Review teknis oleh tim BPKS</div>
          </div>
        </div>
      </div>

      {{-- Card 6 --}}
      <div @click="active = active === 6 ? null : 6" class="bg-white rounded-2xl border border-outline-variant/10 shadow-sm overflow-hidden cursor-pointer group reveal reveal-delay-2">
        <div class="p-6 flex items-start gap-4">
          <div class="w-10 h-10 bg-secondary-container rounded-xl flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-on-secondary-container">real_estate_agent</span>
          </div>
          <div class="flex-1">
            <h3 class="text-sm font-bold text-on-surface mb-1">HGB / HGU / Hak Pakai</h3>
            <p class="text-xs text-on-surface-variant leading-relaxed">Hak atas tanah untuk jangka waktu panjang di kawasan.</p>
          </div>
          <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors" :class="active === 6 && 'rotate-180'">expand_more</span>
        </div>
        <div x-show="active === 6" x-collapse class="px-6 pb-6 border-t border-outline-variant/5">
          <div class="pt-4 space-y-2 text-xs text-on-surface-variant">
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> HGB: hingga 80 tahun</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> HGU: hingga 95 tahun</div>
            <div class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0">check</span> Koordinasi BPN oleh BPKS</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== PERSYARATAN DOKUMEN ===== --}}
<section id="dokumen" class="py-20 lg:py-28 bg-white">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 items-start">
      <div class="lg:col-span-2 reveal">
        <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center gap-2">
          <span class="w-8 h-px bg-secondary"></span> Persyaratan
        </p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-6">Dokumen yang Dibutuhkan</h2>
        <p class="text-on-surface-variant text-base leading-relaxed mb-6">
          Siapkan dokumen dasar berikut. Jika ada yang belum lengkap, tim BPKS akan membantu mengarahkan cara memperolehnya.
        </p>
        <div class="p-4 bg-secondary/5 rounded-xl border border-secondary/15 flex items-start gap-3">
          <span class="material-symbols-outlined text-secondary mt-0.5">lightbulb</span>
          <p class="text-xs text-on-surface-variant leading-relaxed"><strong>Tips:</strong> Bawa dokumen dalam bentuk fisik dan softcopy (PDF). Jika belum punya sebagian dokumen, tetap datang konsultasi dulu — kami bantu arahkan.</p>
        </div>
      </div>
      <div class="lg:col-span-3 reveal reveal-delay-1">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          {{-- Perusahaan --}}
          <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
            <h3 class="text-sm font-bold text-on-surface mb-4 flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-lg">corporate_fare</span> Dokumen Perusahaan
            </h3>
            <ul class="space-y-2.5 text-sm text-on-surface-variant">
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Akta pendirian & perubahannya</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> SK Kemenkumham</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> NPWP perusahaan</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> NIB (Nomor Induk Berusaha)</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Profil perusahaan</li>
            </ul>
          </div>

          {{-- Perorangan --}}
          <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
            <h3 class="text-sm font-bold text-on-surface mb-4 flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-lg">person</span> Dokumen Perorangan
            </h3>
            <ul class="space-y-2.5 text-sm text-on-surface-variant">
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> KTP / Paspor pemohon</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> NPWP pribadi</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Surat kuasa (jika diwakili)</li>
            </ul>
          </div>

          {{-- Rencana Investasi --}}
          <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
            <h3 class="text-sm font-bold text-on-surface mb-4 flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-lg">description</span> Rencana Investasi
            </h3>
            <ul class="space-y-2.5 text-sm text-on-surface-variant">
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Proposal / business plan</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Rencana kegiatan & timeline</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Estimasi nilai investasi</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Kebutuhan lahan / aset</li>
            </ul>
          </div>

          {{-- Investor Asing --}}
          <div class="bg-surface rounded-2xl p-6 border border-outline-variant/10">
            <h3 class="text-sm font-bold text-on-surface mb-4 flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-lg">language</span> Tambahan (Investor Asing)
            </h3>
            <ul class="space-y-2.5 text-sm text-on-surface-variant">
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Rekomendasi BKPM</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Paspor & KITAS/KITAP</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Surat referensi bank</li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5">task_alt</span> Dokumen negara asal (legalisir)</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== FAQ ===== --}}
<section class="py-20 lg:py-28 bg-surface">
  <div class="max-w-3xl mx-auto px-6 lg:px-12">
    <div class="text-center mb-14 reveal">
      <p class="text-secondary font-bold text-xs uppercase tracking-widest mb-3 flex items-center justify-center gap-2">
        <span class="w-8 h-px bg-secondary"></span> FAQ <span class="w-8 h-px bg-secondary"></span>
      </p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tighter mb-3">Pertanyaan Umum</h2>
    </div>

    <div class="space-y-3" x-data="{ faq: null }">
      <div class="bg-white rounded-2xl border border-outline-variant/10 overflow-hidden reveal">
        <button @click="faq = faq === 1 ? null : 1" class="w-full flex items-center justify-between p-5 text-left">
          <span class="text-sm font-bold text-on-surface">Apakah benar semua perizinan dibantu BPKS?</span>
          <span class="material-symbols-outlined text-outline-variant transition-transform" :class="faq === 1 && 'rotate-180'">expand_more</span>
        </button>
        <div x-show="faq === 1" x-collapse class="px-5 pb-5">
          <p class="text-sm text-on-surface-variant leading-relaxed">Ya. BPKS melalui PTSP mendampingi seluruh proses perizinan dari awal hingga akhir. Investor hanya perlu menyiapkan dokumen dasar — sisanya dibantu koordinasi oleh BPKS dengan instansi terkait (BPN, DLHK, pajak, dll).</p>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-outline-variant/10 overflow-hidden reveal reveal-delay-1">
        <button @click="faq = faq === 2 ? null : 2" class="w-full flex items-center justify-between p-5 text-left">
          <span class="text-sm font-bold text-on-surface">Berapa biaya pengurusan perizinan?</span>
          <span class="material-symbols-outlined text-outline-variant transition-transform" :class="faq === 2 && 'rotate-180'">expand_more</span>
        </button>
        <div x-show="faq === 2" x-collapse class="px-5 pb-5">
          <p class="text-sm text-on-surface-variant leading-relaxed">Konsultasi dan pendampingan oleh BPKS <strong>tidak dipungut biaya</strong>. Biaya yang mungkin timbul hanya dari pihak ketiga (notaris, konsultan lingkungan, dll) sesuai tarif yang berlaku. Tidak ada biaya tersembunyi.</p>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-outline-variant/10 overflow-hidden reveal reveal-delay-2">
        <button @click="faq = faq === 3 ? null : 3" class="w-full flex items-center justify-between p-5 text-left">
          <span class="text-sm font-bold text-on-surface">Berapa lama proses dari pendaftaran hingga beroperasi?</span>
          <span class="material-symbols-outlined text-outline-variant transition-transform" :class="faq === 3 && 'rotate-180'">expand_more</span>
        </button>
        <div x-show="faq === 3" x-collapse class="px-5 pb-5">
          <p class="text-sm text-on-surface-variant leading-relaxed">Estimasi total sekitar <strong>3–6 minggu</strong> tergantung kelengkapan dokumen dan jenis usaha. Izin prinsip bisa terbit dalam 3 hari kerja. BPKS berupaya mempercepat setiap tahapan.</p>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-outline-variant/10 overflow-hidden reveal reveal-delay-3">
        <button @click="faq = faq === 4 ? null : 4" class="w-full flex items-center justify-between p-5 text-left">
          <span class="text-sm font-bold text-on-surface">Apakah investor asing bisa berinvestasi?</span>
          <span class="material-symbols-outlined text-outline-variant transition-transform" :class="faq === 4 && 'rotate-180'">expand_more</span>
        </button>
        <div x-show="faq === 4" x-collapse class="px-5 pb-5">
          <p class="text-sm text-on-surface-variant leading-relaxed">Ya, kawasan Sabang terbuka untuk investor domestik maupun asing. Untuk investor asing, BPKS membantu koordinasi dengan BKPM dan instansi pusat terkait. Prosedurnya sama, ditambah beberapa dokumen khusus.</p>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-outline-variant/10 overflow-hidden reveal reveal-delay-3">
        <button @click="faq = faq === 5 ? null : 5" class="w-full flex items-center justify-between p-5 text-left">
          <span class="text-sm font-bold text-on-surface">Bagaimana jika dokumen saya belum lengkap?</span>
          <span class="material-symbols-outlined text-outline-variant transition-transform" :class="faq === 5 && 'rotate-180'">expand_more</span>
        </button>
        <div x-show="faq === 5" x-collapse class="px-5 pb-5">
          <p class="text-sm text-on-surface-variant leading-relaxed">Tetap datang untuk konsultasi! Tim PTSP akan menginformasikan dokumen apa saja yang diperlukan dan cara memperolehnya. Proses bisa dimulai secara paralel sambil melengkapi dokumen.</p>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-outline-variant/10 overflow-hidden reveal reveal-delay-3">
        <button @click="faq = faq === 6 ? null : 6" class="w-full flex items-center justify-between p-5 text-left">
          <span class="text-sm font-bold text-on-surface">Setelah beroperasi, apakah BPKS masih mendampingi?</span>
          <span class="material-symbols-outlined text-outline-variant transition-transform" :class="faq === 6 && 'rotate-180'">expand_more</span>
        </button>
        <div x-show="faq === 6" x-collapse class="px-5 pb-5">
          <p class="text-sm text-on-surface-variant leading-relaxed">Ya. BPKS tetap melakukan pendampingan pasca-operasional: monitoring berkala, fasilitasi perpanjangan izin, bantuan penyelesaian kendala di lapangan, dan koordinasi dengan pemerintah daerah.</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== CTA ===== --}}
<section class="py-16 bg-primary text-white">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
    <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
      <div class="text-center lg:text-left">
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tighter mb-2">Siap Mendaftar?</h2>
        <p class="text-primary-fixed-dim text-base">BPKS siap membantu Anda dari langkah pertama hingga beroperasi penuh.</p>
      </div>
      <div class="flex flex-wrap gap-4">
        <a href="{{ route('hub.investasi') }}#form-minat" class="inline-flex items-center gap-2 bg-secondary-fixed text-on-secondary-fixed px-6 py-3 rounded-xl font-bold text-sm hover:bg-secondary-fixed-dim transition-colors">
          <span class="material-symbols-outlined text-lg">edit_note</span> Ajukan Minat Investasi
        </a>
        <a href="tel:+6265222144" class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/20 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-white/25 transition-colors">
          <span class="material-symbols-outlined text-lg">call</span> Hubungi PTSP
        </a>
      </div>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
function perizinanPage() {
  return {};
}
</script>
@endsection
