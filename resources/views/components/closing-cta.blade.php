@props(['title', 'text' => null, 'href' => null, 'label' => 'Demander un devis gratuit'])
@php $localePrefix = app()->getLocale() === 'en' ? '/en' : ''; @endphp
<section class="bg-blue-700 text-white">
  <div class="wrap flex flex-col items-start gap-8 py-16 lg:flex-row lg:items-center lg:justify-between lg:py-20">
    <div>
      <h2 class="max-w-2xl text-3xl font-bold leading-tight sm:text-4xl">{{ __($title) }}</h2>
      @if($text)<p class="mt-4 max-w-2xl text-lg text-blue-50">{{ __($text) }}</p>@endif
    </div>
    <a href="{{ $href ?? $localePrefix.'/devis' }}" class="btn btn-white">{{ __($label) }}</a>
  </div>
</section>
