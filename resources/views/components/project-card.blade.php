@props(['project', 'eager' => false])
<article {{ $attributes->merge(['class' => 'flex flex-col']) }}>
  <div class="aspect-[16/10] overflow-hidden rounded-xl border border-gray-200 {{ $project['image'] ? 'bg-gray-100' : 'bg-blue-700' }}">
    @if($project['image'])
      <img @unless($eager) loading="lazy" @endunless decoding="async" width="1200" height="750"
           src="{{ asset('assets/portfolio/'.$project['image']) }}" alt="{{ __('Écran de :name', ['name' => $project['title']]) }}"
           class="h-full w-full object-cover object-left-top">
    @else
      <div class="flex h-full items-center justify-center p-8 text-center">
        @if(!empty($project['logo']))
          <img loading="lazy" src="{{ asset('assets/portfolio/'.$project['logo']) }}" alt="" class="w-2/5 brightness-0 invert">
        @else
          <span class="text-3xl font-bold leading-tight text-white">{{ $project['title'] }}</span>
        @endif
      </div>
    @endif
  </div>
  <div class="project-text flex flex-col">
  <p class="mt-5 text-sm md:text-sm text-gray-600">
    {{ __($project['sector']) }}@if($project['status']) <span aria-hidden="true">·</span> <span class="font-semibold {{ $project['status'] === 'En service' ? 'text-blue-700' : 'text-purple-700' }}">{{ __($project['status']) }}</span>@endif
  </p>
  <h3 class="project-title mt-1 text-2xl font-bold text-gray-900">{{ $project['title'] }}</h3>
  <p class="mt-2 text-base md:text-base">{{ __($project['desc']) }}</p>
  {{ $slot }}
  <div class="mt-3 flex flex-wrap gap-x-6 gap-y-2">
    <x-project-link :project="$project" />
    @if(!empty($project['demo']))
      <a href="{{ $project['demo'] }}" target="_blank" rel="noopener" class="link">{{ __('Voir la démo') }}<span class="sr-only"> {{ $project['title'] }} ({{ __('nouvel onglet') }})</span></a>
    @endif
    @if(!empty($project['client']))
      <a href="{{ $project['client']['url'] }}" target="_blank" rel="noopener" class="link">{{ __('Le client :') }} {{ $project['client']['name'] }}<span class="sr-only"> ({{ __('nouvel onglet') }})</span></a>
    @endif
  </div>
  </div>
</article>
