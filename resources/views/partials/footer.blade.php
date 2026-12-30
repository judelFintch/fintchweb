@php $localePrefix = app()->getLocale() === 'en' ? '/en' : ''; @endphp
<footer class="bg-gray-950 text-white">
  <div class="wrap">
    <div class="grid grid-cols-2 gap-10 py-16 lg:grid-cols-[minmax(0,5fr)_minmax(0,2fr)_minmax(0,3fr)_minmax(0,3fr)]">
      <div class="col-span-2 lg:col-span-1">
        <x-logo dark />
        <p class="mt-5 max-w-xs text-base md:text-base text-gray-300">{{ __('Logiciels métier et sites web, conçus et suivis pour les entreprises de RDC.') }}</p>
      </div>
      <div>
        <h2 class="text-base font-bold">{{ __('Entreprise') }}</h2>
        <ul class="footer-links">
          <li><a href="{{ $localePrefix }}/portfolio">{{ __('Réalisations') }}</a></li>
          <li><a href="{{ $localePrefix }}/#qualite">{{ __('Qualité') }}</a></li>
          <li><a href="{{ $localePrefix }}/#tarifs">{{ __('Tarifs') }}</a></li>
          <li><a href="{{ $localePrefix }}/blog">{{ __('Blog') }}</a></li>
        </ul>
      </div>
      <div>
        <h2 class="text-base font-bold">{{ __('Services') }}</h2>
        <ul class="footer-links">
          @foreach(\App\Http\Livewire\ServicePage::services() as $slug => $item)
            <li><a href="{{ $localePrefix }}/services/{{ $slug }}">{{ __($item['title']) }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col-span-2 lg:col-span-1">
        <h2 class="text-base font-bold">{{ __('Contact') }}</h2>
        <ul class="footer-links">
          <li><a href="mailto:judel@fintchweb.com">judel@fintchweb.com</a></li>
          <li><a href="{{ whatsapp_url() }}">{{ __('WhatsApp') }}</a></li>
          <li><a href="{{ $localePrefix }}/contact">{{ __('Formulaire de contact') }}</a></li>
        </ul>
        <p class="mt-4 text-base md:text-base text-gray-300">{{ __('Réponse sous 24 heures ouvrées') }}</p>
      </div>
    </div>
    <p class="border-t border-gray-800 py-6 text-sm md:text-sm text-gray-300">© <span id="year">{{ date('Y') }}</span> {{ __('Fintch Web. Tous droits réservés.') }} <a href="{{ route(app()->getLocale() === 'en' ? 'pages.privacy.en' : 'pages.privacy') }}" class="ml-2 inline-block py-1 underline underline-offset-4 hover:text-white">{{ __('Politique de confidentialité') }}</a></p>
  </div>
</footer>
