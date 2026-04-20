{{-- hub.partials.navbar --}}
@php $currentRoute = request()->path(); @endphp

<nav
  x-data="{ scrolled: false, statOpen: false }"
  x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 40 })"
  class="fixed top-0 w-full z-50 border-b transition-all duration-300"
  :class="scrolled ? 'nav-scrolled bg-white/97 border-outline-variant/10' : '{{ $currentRoute === '/' ? 'nav-top border-transparent' : 'bg-white/90 backdrop-blur-lg border-outline-variant/10' }}'"
>
  {{-- Top info bar --}}
  <div class="hidden lg:block bg-primary text-white/80 text-xs" :class="scrolled && 'hidden'">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-1.5 flex items-center justify-between">
      <div class="flex items-center gap-6">
        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-xs" style="font-size:14px">mail</span> info@bpks.go.id</span>
        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-xs" style="font-size:14px">call</span> +62 652 22144</span>
      </div>
      <div class="flex items-center gap-4">
        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-xs" style="font-size:14px">location_on</span> Jl. Panglima Polem No. 1, Sabang</span>
      </div>
    </div>
  </div>

  <div class="flex items-center justify-between px-6 lg:px-12 py-3.5 max-w-[1440px] mx-auto">
    {{-- Brand --}}
    <a href="{{ route('hub.home') }}" class="flex items-center gap-3 group">
      <img src="https://framerusercontent.com/images/GT61SoLS3ACLwFAecmmLn113rM.png" alt="Logo BPKS Sabang" class="nav-logo h-10 w-auto transition-all" />
      <div class="hidden sm:block">
        <span class="nav-brand text-base font-extrabold tracking-tight text-primary uppercase block leading-tight">BPKS Sabang</span>
        <span class="nav-link text-[10px] text-on-surface-variant leading-none">Kawasan Perdagangan &amp; Pelabuhan Bebas</span>
      </div>
    </a>

    {{-- Desktop nav --}}
    <div class="hidden lg:flex items-center gap-1">
      <a class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $currentRoute === '/' ? 'nav-link-active !text-primary !font-bold bg-primary-fixed/40' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container' }}" href="{{ route('hub.home') }}">Beranda</a>
      <a class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ str_contains($currentRoute, 'kegiatanutama') ? 'nav-link-active !text-primary !font-bold bg-primary-fixed/40' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container' }}" href="{{ route('hub.kegiatanutama') }}">Kegiatan Utama</a>
      <a class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ str_contains($currentRoute, 'capaian') ? 'nav-link-active !text-primary !font-bold bg-primary-fixed/40' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container' }}" href="{{ route('hub.capaian') }}">Capaian</a>

      {{-- Statistik Mega Dropdown --}}
      <div class="relative" @mouseenter="statOpen = true" @mouseleave="statOpen = false">
        <button
          class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-1 {{ str_contains($currentRoute, 'stat') ? 'nav-link-active !text-primary !font-bold bg-primary-fixed/40' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container' }}"
        >
          Statistik
          <span class="material-symbols-outlined text-sm transition-transform" :class="statOpen && 'rotate-180'">expand_more</span>
        </button>

        <div
          x-show="statOpen"
          x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0 -translate-y-1"
          x-transition:enter-end="opacity-100 translate-y-0"
          x-transition:leave="transition ease-in duration-150"
          x-transition:leave-start="opacity-100 translate-y-0"
          x-transition:leave-end="opacity-0 -translate-y-1"
          class="absolute top-full right-0 mt-1 w-[420px] bg-white rounded-2xl shadow-2xl border border-outline-variant/15 overflow-hidden"
        >
          <div class="p-2">
            <a href="{{ route('hub.stat.investasi') }}" class="flex items-start gap-4 p-4 rounded-xl hover:bg-surface-container-low transition-colors group {{ str_contains($currentRoute, 'stat/investasi') ? 'bg-primary-fixed/30' : '' }}">
              <div class="w-10 h-10 bg-primary-fixed rounded-xl flex items-center justify-center shrink-0 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                <span class="material-symbols-outlined text-primary group-hover:text-on-primary">trending_up</span>
              </div>
              <div>
                <span class="text-sm font-bold text-on-surface block">Data Realisasi Investasi</span>
                <span class="text-xs text-on-surface-variant">Rp 1,2 T realisasi — 77,3% capaian 2024</span>
              </div>
            </a>
            <a href="{{ route('hub.stat.jasa-pelabuhan') }}" class="flex items-start gap-4 p-4 rounded-xl hover:bg-surface-container-low transition-colors group {{ str_contains($currentRoute, 'stat/jasa-pelabuhan') ? 'bg-primary-fixed/30' : '' }}">
              <div class="w-10 h-10 bg-secondary-container rounded-xl flex items-center justify-center shrink-0 group-hover:bg-secondary group-hover:text-on-primary transition-colors">
                <span class="material-symbols-outlined text-on-secondary-container group-hover:text-on-primary">directions_boat</span>
              </div>
              <div>
                <span class="text-sm font-bold text-on-surface block">Jasa Kepelabuhanan</span>
                <span class="text-xs text-on-surface-variant">276 layanan — 230% capaian 2024</span>
              </div>
            </a>
            <a href="{{ route('hub.stat.jasa-aset') }}" class="flex items-start gap-4 p-4 rounded-xl hover:bg-surface-container-low transition-colors group {{ str_contains($currentRoute, 'stat/jasa-aset') ? 'bg-primary-fixed/30' : '' }}">
              <div class="w-10 h-10 bg-gold-light rounded-xl flex items-center justify-center shrink-0 group-hover:bg-gold group-hover:text-white transition-colors">
                <span class="material-symbols-outlined text-gold group-hover:text-white">account_balance</span>
              </div>
              <div>
                <span class="text-sm font-bold text-on-surface block">Jasa Pemanfaatan Aset BMN</span>
                <span class="text-xs text-on-surface-variant">40 aset dikerjasamakan — 42,11% realisasi</span>
              </div>
            </a>
          </div>
          <div class="bg-surface-container-low px-6 py-3 border-t border-outline-variant/10">
            <a href="{{ route('hub.capaian') }}" class="text-xs font-semibold text-primary hover:underline flex items-center gap-1">Lihat semua capaian IKSS <span class="material-symbols-outlined text-xs">arrow_forward</span></a>
          </div>
        </div>
      </div>

      <a class="ml-2 px-5 py-2 rounded-xl text-sm font-bold transition-all bg-secondary text-on-primary hover:bg-secondary-container hover:text-on-secondary-container shadow-sm {{ str_contains($currentRoute, 'investasi') && !str_contains($currentRoute, 'stat') ? 'ring-2 ring-secondary-fixed ring-offset-2' : '' }}" href="{{ route('hub.investasi') }}">
        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-sm">rocket_launch</span> Investasi</span>
      </a>
      <a class="px-5 py-2 rounded-xl text-sm font-bold transition-all bg-primary text-on-primary hover:bg-primary-container hover:text-on-primary-container shadow-sm {{ str_contains($currentRoute, 'perizinan') ? 'ring-2 ring-primary-fixed ring-offset-2' : '' }}" href="{{ route('hub.perizinan') }}">
        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-sm">description</span> Perizinan</span>
      </a>
    </div>

    {{-- Right side --}}
    <div class="flex items-center gap-2">
      {{-- Lang switcher --}}
      <div x-data="{ open: false }" class="relative hidden sm:block">
        <button @click="open = !open" class="nav-icon flex items-center gap-1 text-xs font-semibold text-on-surface-variant hover:text-primary px-2.5 py-2 rounded-lg hover:bg-surface-container/50 transition-colors">
          <span class="material-symbols-outlined text-sm">translate</span>
          <span x-text="lang"></span>
        </button>
        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-1 bg-white rounded-xl shadow-xl border border-outline-variant/20 overflow-hidden min-w-[90px] text-xs">
          <button @click="lang = 'ID'; open = false" class="block w-full text-left px-4 py-2.5 hover:bg-surface-container transition-colors font-medium">🇮🇩 Indonesia</button>
          <button @click="lang = 'EN'; open = false" class="block w-full text-left px-4 py-2.5 hover:bg-surface-container transition-colors font-medium">🇬🇧 English</button>
        </div>
      </div>

      {{-- Mobile toggle --}}
      <button @click="mobileMenu = !mobileMenu" class="lg:hidden nav-icon material-symbols-outlined text-on-surface-variant p-2 rounded-lg hover:bg-surface-container/50 transition-colors">menu</button>
    </div>
  </div>

  {{-- Mobile Menu --}}
  <div x-show="mobileMenu" x-transition.origin.top class="lg:hidden bg-white border-t border-outline-variant/10 shadow-lg">
    <div class="px-6 py-5 space-y-1">
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ $currentRoute === '/' ? 'text-primary font-bold bg-primary-fixed/30' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('hub.home') }}">
        <span class="material-symbols-outlined text-lg">home</span> Beranda
      </a>
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ str_contains($currentRoute, 'kegiatanutama') ? 'text-primary font-bold bg-primary-fixed/30' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('hub.kegiatanutama') }}">
        <span class="material-symbols-outlined text-lg">construction</span> Kegiatan Utama
      </a>
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ str_contains($currentRoute, 'capaian') ? 'text-primary font-bold bg-primary-fixed/30' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('hub.capaian') }}">
        <span class="material-symbols-outlined text-lg">emoji_events</span> Capaian
      </a>

      <div class="pt-2 pb-1 px-4"><span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Statistik</span></div>
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ str_contains($currentRoute, 'stat/investasi') ? 'text-primary font-bold bg-primary-fixed/30' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('hub.stat.investasi') }}">
        <span class="material-symbols-outlined text-lg">trending_up</span> Data Investasi
      </a>
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ str_contains($currentRoute, 'stat/jasa-pelabuhan') ? 'text-primary font-bold bg-primary-fixed/30' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('hub.stat.jasa-pelabuhan') }}">
        <span class="material-symbols-outlined text-lg">directions_boat</span> Jasa Kepelabuhanan
      </a>
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ str_contains($currentRoute, 'stat/jasa-aset') ? 'text-primary font-bold bg-primary-fixed/30' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('hub.stat.jasa-aset') }}">
        <span class="material-symbols-outlined text-lg">account_balance</span> Jasa Aset BMN
      </a>

      <div class="pt-3 mt-2 border-t border-outline-variant/10 space-y-1">
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold bg-secondary/10 text-secondary {{ str_contains($currentRoute, 'investasi') && !str_contains($currentRoute, 'stat') ? 'bg-secondary text-white' : 'hover:bg-secondary/20' }}" href="{{ route('hub.investasi') }}">
          <span class="material-symbols-outlined text-lg">rocket_launch</span> Peluang Investasi
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ str_contains($currentRoute, 'perizinan') ? 'text-primary font-bold bg-primary-fixed/30' : 'text-on-surface-variant hover:bg-surface-container' }}" href="{{ route('hub.perizinan') }}">
          <span class="material-symbols-outlined text-lg">description</span> Perizinan Usaha
        </a>
      </div>
    </div>

    <div class="px-6 py-4 bg-surface-container-low border-t border-outline-variant/10 flex items-center gap-4 text-xs text-on-surface-variant">
      <span class="flex items-center gap-1.5"><span class="material-symbols-outlined" style="font-size:14px">mail</span> info@bpks.go.id</span>
      <span class="flex items-center gap-1.5"><span class="material-symbols-outlined" style="font-size:14px">call</span> +62 652 22144</span>
    </div>
  </div>
</nav>
