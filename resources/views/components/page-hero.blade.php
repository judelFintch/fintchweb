@props(['title', 'lead' => null])
{{-- En-tête commun des pages intérieures ; le motif reprend les trois barres du logo. --}}
<section class="relative overflow-hidden bg-blue-700 text-white">
  <svg class="pointer-events-none absolute right-16 top-12 hidden w-60 xl:right-28 xl:block" viewBox="0 0 240 640" aria-hidden="true">
    <rect width="240" height="64" rx="32" class="fill-purple-600"/>
    <rect y="84" width="64" height="556" rx="32" class="fill-blue-600"/>
    <rect x="84" y="128" width="120" height="64" rx="32" class="fill-blue-800"/>
  </svg>
  <div class="wrap relative py-14 lg:py-20">
    <h1 class="max-w-3xl text-4xl font-bold leading-[1.08] sm:text-5xl">{{ __($title) }}</h1>
    @if($lead)<p class="mt-6 max-w-2xl text-lg text-blue-50">{{ __($lead) }}</p>@endif
    {{ $slot }}
  </div>
</section>
