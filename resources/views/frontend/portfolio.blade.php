@php $localePrefix = app()->getLocale() === 'en' ? '/en' : ''; @endphp
<div>
  <section class="bg-blue-700 text-white">
    <div class="wrap py-16 lg:py-24">
      <h1 class="max-w-3xl text-4xl sm:text-5xl font-bold leading-[1.08]">Des outils utilisés chaque jour, dans des métiers très différents</h1>
      <p class="mt-6 max-w-2xl text-lg text-blue-50">Santé, école, douane, commerce, médias : voici ce que nous avons conçu, et ce que nous construisons en ce moment.</p>
    </div>
  </section>

  <section class="bg-white">
    <div class="wrap py-12 lg:py-16">
      <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrer les projets">
        @foreach($categories as $key => $label)
          <button type="button" wire:click="setCategory('{{ $key }}')" aria-pressed="{{ $activeCategory === (string) $key ? 'true' : 'false' }}"
                  class="min-h-[44px] rounded-full border px-5 text-base font-semibold transition-colors {{ $activeCategory === (string) $key ? 'border-blue-700 bg-blue-700 text-white' : 'border-gray-300 text-gray-800 hover:border-blue-700 hover:text-blue-700' }}">
            {{ $label }}
          </button>
        @endforeach
      </div>

      <div class="mt-10 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($projects as $project)
          <x-project-card :project="$project" :eager="$loop->index < 3" wire:key="project-{{ \Illuminate\Support\Str::slug($project['title']) }}">
            <p class="mt-3 text-base md:text-base font-semibold text-gray-900">{{ $project['result'] }}</p>
            <p class="mt-3 text-sm md:text-sm text-gray-500">{{ implode(', ', $project['tags']) }}</p>
          </x-project-card>
        @endforeach
      </div>
    </div>
  </section>

  <section class="bg-gray-950 text-white">
    <div class="wrap flex flex-col items-start gap-8 py-16 lg:flex-row lg:items-center lg:justify-between lg:py-20">
      <h2 class="max-w-2xl text-3xl sm:text-4xl font-bold leading-tight">Un métier différent du vôtre ? Racontez-nous comment vous travaillez.</h2>
      <a href="{{ $localePrefix }}/devis" class="btn btn-white">Demander un devis gratuit</a>
    </div>
  </section>
</div>
