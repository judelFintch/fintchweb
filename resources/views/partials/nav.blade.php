@php
  $localePrefix = app()->getLocale() === 'en' ? '/en' : '';
  $links = [
    [$localePrefix ?: '/', __('Accueil'), request()->routeIs('pages.home*')],
    [$localePrefix.'/#services', __('Services'), request()->routeIs('services.show*')],
    [$localePrefix.'/portfolio', __('Réalisations'), request()->routeIs('pages.portfolio*')],
    [$localePrefix.'/#qualite', __('Qualité'), false],
    [$localePrefix.'/blog', __('Blog'), request()->routeIs('pages.blog*', 'blog.show*')],
    [$localePrefix.'/#faq', 'FAQ', false],
    [$localePrefix.'/contact', __('Contact'), request()->routeIs('pages.contact*')],
  ];
  $otherLocale = app()->getLocale() === 'en' ? 'FR' : 'EN';
  $otherLocaleName = $otherLocale === 'FR' ? 'Français' : 'English';
@endphp
<header class="sticky inset-x-0 top-0 z-50 border-b border-gray-200 bg-white">
  <div class="wrap relative">
    <nav class="flex items-center justify-between gap-4 py-4" aria-label="{{ __('Menu') }}">
      <x-logo />

      <div id="menu" data-nav-bar class="invisible absolute inset-x-5 top-[calc(100%+8px)] z-50 flex origin-top scale-50 flex-col gap-5 rounded-2xl border border-gray-200 bg-white p-5 opacity-0 shadow-xl duration-200 sm:inset-x-10
        lg:visible lg:static lg:w-full lg:scale-100 lg:flex-row lg:items-center lg:justify-end lg:gap-4 lg:border-none lg:p-0 lg:opacity-100 lg:shadow-none">
        <ul class="flex flex-col gap-1 text-base font-semibold lg:flex-row">
          @foreach($links as [$href, $label, $active])
            <li><a href="{{ $href }}" @if($active) aria-current="page" @endif class="flex min-h-[44px] items-center rounded-full px-4 transition-colors lg:px-3 {{ $active ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }}">{{ $label }}</a></li>
          @endforeach
        </ul>
        <div class="flex items-center gap-2">
          <a href="{{ locale_switch_url() }}" class="icon-btn hidden lg:flex" aria-label="{{ $otherLocaleName }}">{{ $otherLocale }}</a>
          <a href="{{ $localePrefix }}/devis" class="btn btn-blue w-full lg:min-h-[44px] lg:w-auto lg:px-5">{{ __('Devis gratuit') }}</a>
        </div>
      </div>

      <div class="flex items-center gap-2 lg:hidden">
        <a href="{{ locale_switch_url() }}" class="icon-btn" aria-label="{{ $otherLocaleName }}">{{ $otherLocale }}</a>
        <button type="button" data-toggle-nav aria-expanded="false" aria-controls="menu" class="icon-btn flex-col gap-1.5">
          <span class="sr-only">{{ __('Menu') }}</span>
          <span id="line-1" class="h-0.5 w-5 rounded bg-gray-800 transition duration-300"></span>
          <span id="line-2" class="h-0.5 w-5 rounded bg-gray-800 transition duration-300"></span>
        </button>
      </div>
    </nav>
  </div>
</header>
