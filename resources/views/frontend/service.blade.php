@php
  $localePrefix = app()->getLocale() === 'en' ? '/en' : '';
  $quoteUrl = $localePrefix.'/devis?'.http_build_query(['project_type' => $service['project_type'], 'budget' => $service['budget']]);
@endphp
<div>
  <x-page-hero :title="$service['title']" :lead="$service['summary']">
    <div class="mt-9 flex flex-wrap gap-3">
      <a href="{{ $quoteUrl }}" class="btn btn-white">{{ __('Demander un devis gratuit') }}</a>
      <a href="{{ $localePrefix }}/portfolio" class="btn btn-line">{{ __('Voir nos réalisations') }}</a>
    </div>
  </x-page-hero>

  <section class="bg-white">
    <div class="wrap grid gap-10 py-16 lg:grid-cols-[minmax(0,4fr)_minmax(0,8fr)] lg:gap-16 lg:py-24">
      <h2 class="text-3xl font-bold leading-tight text-gray-900 sm:text-5xl">{{ __('Ce qui est inclus') }}</h2>
      <ul class="border-t border-gray-300">
        @foreach($service['items'] as $item)
          <li class="flex items-center gap-4 border-b border-gray-300 py-5 text-xl font-bold text-gray-900">
            <svg class="h-5 w-5 flex-shrink-0 text-blue-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            {{ __($item) }}
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  @if($projects)
    <section class="border-t border-gray-200 bg-white">
      <div class="wrap py-16 lg:py-24">
        <div class="flex flex-wrap items-end justify-between gap-6">
          <h2 class="max-w-2xl text-3xl font-bold leading-tight text-gray-900 sm:text-5xl">{{ __('Nos projets dans ce domaine') }}</h2>
          <a href="{{ $localePrefix }}/portfolio" class="link">{{ __('Voir toutes les réalisations') }}</a>
        </div>
        <div class="mt-12 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
          @foreach($projects as $project)
            <x-project-card :project="$project" />
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <section class="bg-blue-50">
    <div class="wrap py-16 lg:py-20">
      <h2 class="text-3xl font-bold leading-tight text-gray-900">{{ __('Nos autres services') }}</h2>
      <ul class="mt-8 grid gap-x-10 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($otherServices as $slug => $other)
          <li class="border-t border-blue-200"><a href="{{ $localePrefix }}/services/{{ $slug }}" class="block py-5 text-xl font-bold text-gray-900 hover:text-blue-700 hover:underline hover:underline-offset-4">{{ __($other['title']) }}</a></li>
        @endforeach
      </ul>
    </div>
  </section>

  <x-closing-cta title="Besoin d’une estimation ?" text="Envoyez-nous vos objectifs, votre délai et vos contraintes. Vous recevez une proposition claire." :href="$quoteUrl" />
</div>
