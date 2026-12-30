@php
  $en = app()->getLocale() === 'en';
  $localePrefix = $en ? '/en' : '';
@endphp
<div>
  <x-page-hero
    :title="$en ? 'Practical advice for your project' : 'Conseils pratiques pour votre projet'"
    :lead="$en ? 'Pricing, technical choices, security: concrete articles to help you prepare your site, your software or your installation.' : 'Prix, choix techniques, sécurité : des articles concrets pour bien préparer votre site, votre logiciel ou votre installation.'" />

  <section class="bg-white">
    <div class="wrap grid gap-x-10 gap-y-4 py-16 sm:grid-cols-2 lg:grid-cols-3 lg:py-24">
      @foreach($articles as $article)
        <a href="{{ $localePrefix }}/blog/{{ $article['slug'] }}" class="group flex flex-col border-t-2 border-gray-900 pb-12 pt-6 hover:border-blue-700">
          <p class="text-sm md:text-sm"><span class="font-semibold text-purple-700">{{ $article['category'] }}</span> <span aria-hidden="true">·</span> {{ $article['read_time'] }}</p>
          <h2 class="mt-2 text-2xl font-bold leading-snug text-gray-900 group-hover:text-blue-700">{{ $article['title'] }}</h2>
          <p class="mt-3 text-base md:text-base">{{ $article['excerpt'] }}</p>
          <span class="link mt-4 self-start text-base">{{ $en ? 'Read article' : 'Lire l’article' }}</span>
        </a>
      @endforeach
    </div>
  </section>

  <x-closing-cta
    :title="$en ? 'Got a project in mind?' : 'Un projet en tête ?'"
    :text="$en ? 'Tell us what you need. We’ll get back to you with a clear proposal within 24 business hours.' : 'Décrivez-nous votre besoin. Vous recevez une réponse sous 24 heures ouvrées.'"
    :label="$en ? 'Get a free quote' : 'Demander un devis gratuit'" />
</div>
