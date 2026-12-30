<div>
  <x-page-hero title="Politique de confidentialité" lead="Ce que le site collecte, pourquoi, et comment nous demander de le supprimer." />
  <div class="bg-white">
    <article class="wrap py-16 lg:py-24">
      @foreach($sections as [$heading, $paragraphs])
        <section class="grid gap-x-16 gap-y-3 border-t border-gray-300 py-8 lg:grid-cols-[minmax(0,4fr)_minmax(0,8fr)]">
          <h2 class="text-2xl font-bold leading-tight text-gray-900">{{ $heading }}</h2>
          <div class="max-w-2xl space-y-4">
            @foreach($paragraphs as $paragraph)<p class="text-lg text-gray-700">{{ $paragraph }}</p>@endforeach
          </div>
        </section>
      @endforeach
    </article>
  </div>
</div>
