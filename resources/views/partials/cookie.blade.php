{{-- Information seulement : le site ne dépose que des cookies nécessaires (voir App\Support\PrivacyPolicy). --}}
<div id="cookie-banner" class="cookie-banner" role="region" aria-label="Cookies">
  <div class="wrap flex flex-col items-start gap-4 py-5 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-base md:text-base text-gray-300">{{ __('Ce site utilise uniquement les cookies nécessaires à son fonctionnement.') }} <a href="{{ route(app()->getLocale() === 'en' ? 'pages.privacy.en' : 'pages.privacy') }}" class="font-bold text-white underline underline-offset-4">{{ __('Politique de confidentialité') }}</a></p>
    <button type="button" id="cookie-close" class="btn btn-white">{{ __('J’ai compris') }}</button>
  </div>
</div>
<script>
  (() => {
    const banner = document.getElementById('cookie-banner');
    if (localStorage.getItem('cookie-consent')) return;
    setTimeout(() => banner.classList.add('visible'), 800);
    document.getElementById('cookie-close').addEventListener('click', () => {
      localStorage.setItem('cookie-consent', 'vu');
      banner.classList.remove('visible');
    });
  })();
</script>
