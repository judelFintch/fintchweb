@php
  $en = app()->getLocale() === 'en';
  $localePrefix = $en ? '/en' : '';
@endphp
<div>
  <x-page-hero :title="$article['title']" :lead="$article['category'].' · '.$article['read_time'].($en ? ' read' : ' de lecture')" />

  <div class="bg-white">
    <div class="wrap grid gap-10 py-16 lg:grid-cols-[minmax(0,4fr)_minmax(0,8fr)] lg:gap-16 lg:py-24">
      <nav class="self-start lg:sticky lg:top-28" aria-labelledby="sommaire">
        <h2 id="sommaire" class="text-xl font-bold text-gray-900">{{ $en ? 'In this article' : 'Dans cet article' }}</h2>
        <ul class="mt-4 border-t border-gray-300 text-base">
          @foreach($article['sections'] as $section)
            <li class="border-b border-gray-300"><a href="#partie-{{ $loop->iteration }}" class="block py-3 font-semibold text-gray-700 hover:text-blue-700">{{ $section['heading'] }}</a></li>
          @endforeach
        </ul>
        <a href="{{ $localePrefix }}/blog" class="link mt-6 inline-block">{{ $en ? 'All articles' : 'Tous les articles' }}</a>
      </nav>

      <article class="max-w-2xl">
        @foreach($article['sections'] as $section)
          <h2 id="partie-{{ $loop->iteration }}" class="mb-4 mt-12 scroll-mt-28 text-2xl font-bold leading-tight text-gray-900 first:mt-0 sm:text-3xl">{{ $section['heading'] }}</h2>
          @foreach($section['paragraphs'] as $paragraph)
            <p class="mb-5 text-lg leading-relaxed text-gray-700">{{ $paragraph }}</p>
          @endforeach
        @endforeach
      </article>
    </div>
  </div>

  <x-closing-cta
    :title="$en ? 'Got a project in mind?' : 'Un projet en tête ?'"
    :text="$en ? 'Tell us what you need. We’ll get back to you with a clear proposal within 24 business hours.' : 'Décrivez-nous votre besoin. Vous recevez une réponse sous 24 heures ouvrées.'"
    :label="$en ? 'Get a free quote' : 'Demander un devis gratuit'" />
</div>
