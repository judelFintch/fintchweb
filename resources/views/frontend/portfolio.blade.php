@php $localePrefix = app()->getLocale() === 'en' ? '/en' : ''; @endphp
<div>
  <x-page-hero title="Des outils utilisés chaque jour, dans des métiers très différents" lead="Santé, école, douane, commerce, médias : voici ce que nous avons conçu, et ce que nous construisons en ce moment." />

  <section class="bg-white">
    <div class="wrap py-12 lg:py-16">
      <div class="flex flex-wrap gap-2" role="group" aria-label="{{ __('Filtrer les projets') }}">
        @foreach($categories as $key => $label)
          <button type="button" wire:click="setCategory('{{ $key }}')" aria-pressed="{{ $activeCategory === (string) $key ? 'true' : 'false' }}"
                  class="min-h-[44px] rounded-full border px-5 text-base font-semibold transition-colors {{ $activeCategory === (string) $key ? 'border-blue-700 bg-blue-700 text-white' : 'border-gray-300 text-gray-800 hover:border-blue-700 hover:text-blue-700' }}">
            {{ __($label) }}
          </button>
        @endforeach
      </div>

      <div class="mt-10 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($projects as $project)
          <x-project-card :project="$project" :eager="$loop->index < 3" wire:key="project-{{ \Illuminate\Support\Str::slug($project['title']) }}">
            <p class="mt-3 text-base md:text-base font-semibold text-gray-900">{{ __($project['result']) }}</p>
            <p class="mt-3 text-sm md:text-sm text-gray-500">{{ implode(', ', array_map('__', $project['tags'])) }}</p>
          </x-project-card>
        @endforeach
      </div>
    </div>
  </section>

  <x-closing-cta title="Un métier différent du vôtre ? Racontez-nous comment vous travaillez." />
</div>
