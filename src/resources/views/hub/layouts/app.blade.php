<!DOCTYPE html>
<html class="light scroll-smooth" lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta name="description" content="@yield('meta-desc', 'Badan Pengusahaan Kawasan Perdagangan Bebas dan Pelabuhan Bebas Sabang — Mengakselerasi potensi maritim, pariwisata, dan kepelabuhanan di gerbang barat Nusantara.')"/>
<meta name="theme-color" content="#001e40"/>
<title>@yield('title', 'BPKS Sabang — Kawasan Perdagangan Bebas dan Pelabuhan Bebas Sabang')</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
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
          "on-secondary-fixed": "#002106",
          "accent": "#0055d4",
          "accent-light": "#e8f0fe",
          "gold": "#c09525",
          "gold-light": "#fef7e0"
        },
        borderRadius: {
          DEFAULT: "0.5rem",
          lg: "0.75rem",
          xl: "1rem",
          "2xl": "1.25rem",
          "3xl": "1.5rem",
          full: "9999px"
        },
        fontFamily: {
          headline: ["Plus Jakarta Sans", "Inter", "system-ui"],
          body: ["Plus Jakarta Sans", "Inter", "system-ui"],
          label: ["Plus Jakarta Sans", "Inter", "system-ui"]
        },
        fontSize: {
          'display': ['3.5rem', { lineHeight: '1.1', letterSpacing: '-0.02em', fontWeight: '800' }],
          'display-sm': ['2.75rem', { lineHeight: '1.12', letterSpacing: '-0.02em', fontWeight: '800' }],
        }
      }
    }
  }
</script>
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
  }
  .material-symbols-outlined.filled {
    font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
  }
  /* Glass */
  .glass { background: rgba(255,255,255,0.7); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); }
  .glass-dark { background: rgba(0,30,64,0.6); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); }
  /* Transitions */
  .hero-slide { transition: opacity 1s ease-in-out; }
  .capaian-track, .carousel-track { transition: transform 0.5s cubic-bezier(0.4,0,0.2,1); }
  /* Animations */
  @keyframes growBar { from { width: 0%; } }
  .animate-bar { animation: growBar 1.2s ease-out forwards; }
  .donut-ring { transition: stroke-dashoffset 1s ease-out; }
  @keyframes fadeInUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes countUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes pulse-soft { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
  .reveal { opacity: 0; transform: translateY(24px); transition: all 0.7s cubic-bezier(0.4,0,0.2,1); }
  .reveal.visible { opacity: 1; transform: translateY(0); }
  .reveal-delay-1 { transition-delay: 0.1s; }
  .reveal-delay-2 { transition-delay: 0.2s; }
  .reveal-delay-3 { transition-delay: 0.3s; }
  .stat-card { transition: all 0.3s cubic-bezier(0.4,0,0.2,1); }
  .stat-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -12px rgba(0,30,64,0.15); }
  /* Gradient text */
  .gradient-text { background: linear-gradient(135deg, #001e40, #3a5f94); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
  /* Breadcrumb */
  .breadcrumb a:hover { text-decoration: underline; }
  /* Navbar scroll */
  .nav-scrolled { background: rgba(255,255,255,0.97) !important; box-shadow: 0 1px 3px rgba(0,30,64,0.08); }
  .nav-top { background: transparent !important; border-color: transparent !important; }
  .nav-top .nav-link { color: rgba(255,255,255,0.85) !important; }
  .nav-top .nav-link:hover, .nav-top .nav-link-active { color: #fff !important; }
  .nav-top .nav-brand { color: #fff !important; }
  .nav-top .nav-logo { filter: brightness(0) invert(1); }
  .nav-top .nav-icon { color: rgba(255,255,255,0.85) !important; }
  /* Ticker */
  @keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
  .ticker-animate { animation: ticker 30s linear infinite; }
  @stack('styles')
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-surface font-body text-on-surface antialiased" x-data="@yield('alpine-data', '{ lang: \'ID\', mobileMenu: false }')">

@include('hub.partials.navbar')

<main class="@yield('main-class', 'pt-[72px]')">
  @hasSection('breadcrumb')
  <div class="bg-surface-container-low border-b border-outline-variant/10">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-3">
      <nav class="breadcrumb flex items-center gap-2 text-xs text-on-surface-variant">
        <a href="{{ route('hub.home') }}" class="hover:text-primary transition-colors">
          <span class="material-symbols-outlined text-sm">home</span>
        </a>
        @yield('breadcrumb')
      </nav>
    </div>
  </div>
  @endif

  @yield('content')
</main>

@include('hub.partials.footer')

{{-- Scroll Reveal Observer --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
});
</script>

{{-- Counter Animation --}}
<script>
function animateCounter(el, target, suffix = '', prefix = '') {
  const duration = 2000;
  const start = performance.now();
  const isDecimal = String(target).includes('.');
  function update(now) {
    const elapsed = now - start;
    const progress = Math.min(elapsed / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    const current = isDecimal ? (target * eased).toFixed(1) : Math.floor(target * eased);
    el.textContent = prefix + String(current).replace(/\B(?=(\d{3})+(?!\d))/g, '.') + suffix;
    if (progress < 1) requestAnimationFrame(update);
  }
  requestAnimationFrame(update);
}
document.addEventListener('DOMContentLoaded', function() {
  const cObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting && !e.target.dataset.counted) {
        e.target.dataset.counted = 'true';
        const t = parseFloat(e.target.dataset.target);
        animateCounter(e.target, t, e.target.dataset.suffix || '', e.target.dataset.prefix || '');
      }
    });
  }, { threshold: 0.5 });
  document.querySelectorAll('[data-counter]').forEach(el => cObserver.observe(el));
});
</script>

@yield('scripts')

{{-- Back to Top --}}
<button
  x-data="{ show: false }"
  x-init="window.addEventListener('scroll', () => { show = window.scrollY > 600 })"
  x-show="show"
  x-transition
  @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
  class="fixed bottom-6 right-6 z-50 w-12 h-12 bg-primary text-on-primary rounded-full shadow-lg flex items-center justify-center hover:bg-primary-container transition-all"
  aria-label="Kembali ke atas"
>
  <span class="material-symbols-outlined">keyboard_arrow_up</span>
</button>

</body>
</html>
