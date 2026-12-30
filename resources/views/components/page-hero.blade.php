@props(['title', 'lead' => null])
{{-- En-tête commun des pages intérieures ; le motif reprend les trois barres du logo. --}}
<section class="relative overflow-hidden bg-blue-700 text-white">
  <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-80 xl:right-20 xl:block" aria-hidden="true">
    <span class="absolute -bottom-10 left-0 top-14 w-14 rounded-full bg-blue-600"></span>
    <span class="absolute left-0 top-14 h-14 w-64 rounded-full bg-purple-600"></span>
    <span class="absolute left-[4.5rem] top-[55%] h-14 w-32 rounded-full bg-blue-800"></span>
  </div>
  <div class="wrap relative py-14 lg:py-20">
    <h1 class="max-w-3xl text-4xl font-bold leading-[1.08] sm:text-5xl">{{ __($title) }}</h1>
    @if($lead)<p class="mt-6 max-w-2xl text-lg text-blue-50">{{ __($lead) }}</p>@endif
    {{ $slot }}
  </div>
</section>
