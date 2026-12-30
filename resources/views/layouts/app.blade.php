@php
  $title = __($title ?? 'Fintch Web');
  $description = $description ?? __('Agence digitale spécialisée en développement web, logiciels métier, applications mobiles et installation de caméras de surveillance.');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8" />
  <link rel="icon" type="image/svg+xml" href="/favico.svg" />
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">

  <title>{{ $title }}</title>
  <meta name="description" content="{{ $description }}">

  {{-- Open Graph --}}
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Fintch Web" />
  <meta property="og:title" content="{{ $title }}" />
  <meta property="og:description" content="{{ $description }}" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:image" content="{{ asset('assets/og-image-2026.jpg') }}" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $title }}" />
  <meta name="twitter:description" content="{{ $description }}" />
  <meta name="twitter:image" content="{{ asset('assets/og-image-2026.jpg') }}" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap" rel="stylesheet">

  @vite('resources/css/app.css')
  <link rel="stylesheet" href="{{ asset('assets/productslide.css') }}">
  @livewireStyles
</head>

<body class="overflow-y-auto !overflow-x-hidden">
  <div data-overlay class="fixed bg-gray-900/60 inset-0 z-40 lg:hidden invisible opacity-0 transition-all ease-linear duration-300"></div>
  @include('partials.nav')
  {{ $slot }}
  @include('partials.footer')
  @include('partials.floating')
  @include('partials.cookie')

  <script src="{{ asset('assets/main.js') }}"></script>
  <script src="{{ asset('assets/js/productslide.js') }}"></script>

  <script>
    // Scroll animations (Intersection Observer)
    (() => {
      const aosObs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            e.target.classList.add('aos-animate');
            aosObs.unobserve(e.target);
          }
        });
      }, { threshold: 0.12 });
      document.querySelectorAll('[data-aos]').forEach(el => aosObs.observe(el));
    })();

    // Animated counters
    (() => {
      const cntObs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            const el = e.target;
            const target = +el.dataset.counter;
            const suffix = el.dataset.suffix || '';
            let n = 0;
            const step = target / 60;
            const timer = setInterval(() => {
              n = Math.min(n + step, target);
              el.textContent = Math.floor(n) + suffix;
              if (n >= target) clearInterval(timer);
            }, 16);
            cntObs.unobserve(el);
          }
        });
      }, { threshold: 0.5 });
      document.querySelectorAll('[data-counter]').forEach(el => cntObs.observe(el));
    })();

    // Menu mobile : état annoncé, fermeture après un lien d'ancre ou avec Échap
    (() => {
      const toggle = document.querySelector('[data-toggle-nav]');
      const overlay = document.querySelector('[data-overlay]');
      const isOpen = () => document.body.classList.contains('hidden-scroll');
      const close = () => { if (isOpen()) overlay.click(); };
      new MutationObserver(() => toggle.setAttribute('aria-expanded', isOpen()))
        .observe(document.body, { attributes: true, attributeFilter: ['class'] });
      document.querySelectorAll('[data-nav-bar] a').forEach(a => a.addEventListener('click', close));
      document.addEventListener('keydown', e => { if (e.key === 'Escape' && isOpen()) { close(); toggle.focus(); } });
    })();

    // Copyright year
    const yearEl = document.getElementById('year');
    if (yearEl) yearEl.textContent = new Date().getFullYear();
  </script>

  @livewireScripts
</body>
</html>
