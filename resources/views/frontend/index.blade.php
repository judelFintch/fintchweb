@php $localePrefix = app()->getLocale() === 'en' ? '/en' : ''; @endphp
<div>
  {{-- Ouverture --}}
  <section class="overflow-hidden bg-blue-700 text-white">
    <div class="wrap grid items-center gap-12 py-14 lg:min-h-[640px] lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:py-16">
      <div>
        <h1 class="text-4xl font-bold leading-[1.06] sm:text-5xl xl:text-6xl">{{ __('Des logiciels et des sites sur lesquels votre activité peut compter') }}</h1>
        <p class="mt-6 max-w-xl text-lg text-blue-50 lg:max-w-md">{{ __('Mines, cliniques, écoles, commerces, médias : Fintch Web conçoit, met en ligne et fait évoluer les outils que vos équipes utilisent chaque jour.') }}</p>
        <div class="mt-9 flex flex-wrap gap-3">
          <a href="{{ $localePrefix }}/devis" class="btn btn-white">{{ __('Demander un devis gratuit') }}</a>
          <a href="#portfolio" class="btn btn-line">{{ __('Voir les projets 2026') }}</a>
        </div>
      </div>
      <div class="relative lg:-mr-24 xl:-mr-40">
        <p class="mb-4 text-base text-white"><strong>MutaConnect</strong>{{ __(', l’intranet de Mutanda Mining.') }} <a href="https://mutaconnect.fintchweb.com/" target="_blank" rel="noopener" class="font-bold underline">{{ __('Découvrir le portail') }}<span class="sr-only"> {{ __('(nouvel onglet)') }}</span></a></p>
        <img src="{{ asset('assets/portfolio/mutaconnect.webp') }}" width="1440" height="900" alt="{{ __('Accueil de MutaConnect, portail intranet de Mutanda Mining') }}" class="aspect-[16/9] w-full rounded-xl object-cover object-left-top shadow-2xl shadow-blue-950/50">
        <div class="mt-4 grid grid-cols-2 gap-4 lg:-ml-16">
          <img src="{{ asset('assets/portfolio/nzela.webp') }}" width="1440" height="900" alt="{{ __('Accueil de NZELA, plateforme de streaming') }}" class="w-full rounded-xl shadow-2xl shadow-blue-950/50">
          <img src="{{ asset('assets/portfolio/clinicsoft.webp') }}" width="1200" height="750" alt="{{ __('Modules de ClinicSoft, logiciel de gestion de clinique') }}" class="w-full rounded-xl shadow-2xl shadow-blue-950/50">
        </div>
      </div>
    </div>
  </section>

  {{-- Repères et clients --}}
  <section class="border-b border-gray-200 bg-white">
    <div class="wrap py-12 lg:py-14">
      <dl class="grid grid-cols-2 gap-x-6 gap-y-8 lg:grid-cols-4">
        @foreach([
          [$projectCount, 'projets menés en 2026'],
          ['65+', 'projets livrés au total'],
          ['50+', 'clients accompagnés'],
          ['24 h', 'pour répondre à votre demande'],
        ] as [$figure, $label])
          <div class="flex flex-col-reverse justify-end">
            <dt class="mt-1 text-base text-gray-600">{{ __($label) }}</dt>
            <dd class="text-5xl font-bold text-blue-700">{{ $figure }}</dd>
          </div>
        @endforeach
      </dl>
      <h2 class="mt-12 border-t border-gray-200 pt-10 text-2xl font-bold text-gray-900">{{ __('Ils nous font confiance') }}</h2>
      <ul class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach($clients as $client)
          <li class="flex h-32 items-center justify-center rounded-xl border p-4 text-center {{ $client['onBlack'] ? 'border-black bg-black' : 'border-gray-200 bg-white' }}">
            <img src="{{ asset($client['logo']) }}" alt="{{ $client['name'] }}" loading="lazy" decoding="async" class="h-20 w-full max-w-[160px] object-contain">
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Projets 2026 --}}
  <section id="portfolio" class="scroll-mt-20 bg-white">
    <div class="wrap py-16 lg:py-24">
      <div class="flex flex-wrap items-end justify-between gap-6">
        <h2 class="max-w-2xl text-3xl font-bold leading-tight text-gray-900 sm:text-5xl">{{ __('Ce que nous avons construit en 2026') }}</h2>
        <a href="{{ $localePrefix }}/portfolio" class="link">{{ __('Voir toutes les réalisations') }}</a>
      </div>
      <div class="mt-12 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-6">
        @foreach($featured as $project)
          <x-project-card :project="$project" class="{{ $loop->first ? 'project-lead sm:col-span-2 lg:col-span-6' : ($loop->index < 3 ? 'lg:col-span-3' : 'lg:col-span-2') }}" />
        @endforeach
      </div>
      <ul class="mt-16 border-t border-gray-300">
        @foreach($others as $project)
          <li class="grid gap-x-8 gap-y-1 border-b border-gray-300 py-6 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)_minmax(0,7fr)] lg:items-baseline">
            <h3 class="text-xl font-bold text-gray-900">{{ $project['title'] }}</h3>
            <p class="text-sm md:text-base text-gray-600">{{ __($project['sector']) }}@if($project['status']) · <span class="font-semibold {{ $project['status'] === 'En service' ? 'text-blue-700' : 'text-purple-700' }}">{{ __($project['status']) }}</span>@endif</p>
            <p class="text-base md:text-base">{{ __($project['desc']) }} <x-project-link :project="$project" class="whitespace-nowrap" /></p>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Qualité --}}
  <section id="qualite" class="scroll-mt-20 bg-gray-950 text-white">
    <span id="about"></span>
    <div class="wrap py-16 lg:py-24">
      <h2 class="max-w-3xl text-3xl font-bold leading-tight sm:text-5xl">{{ __('La qualité, vous pouvez la vérifier dans nos projets') }}</h2>
      <div class="mt-12 grid gap-12 lg:grid-cols-[minmax(0,4fr)_minmax(0,8fr)] lg:gap-16">
        <div class="self-start rounded-2xl bg-blue-700 p-8 lg:p-10">
          <p class="text-7xl md:text-8xl md:leading-none font-bold text-white">378</p>
          <p class="mt-4 text-lg text-white">{{ __('fichiers de tests automatiques contrôlent ClinicSoft. Ils signalent une erreur avant qu’elle n’atteigne la réception, le laboratoire ou la caisse.') }}</p>
        </div>
        <dl class="grid gap-x-10 gap-y-10 sm:grid-cols-2">
          @foreach([
            ['Chaque modification laisse une trace', 'Qui a fait quoi, et quand : l’historique est intégré à ClinicSoft, Konta360, Batela et New Customs Agency.'],
            ['Chacun voit ce qui le concerne', 'Caissier, médecin ou gérant : les accès suivent le rôle de chaque utilisateur.'],
            ['Dollars et francs congolais', 'Les caisses gèrent l’USD et le CDF avec le taux du jour, comme dans Kelasi et ClinicSoft.'],
            ['Conçu pour vos conditions réelles', 'Saisie sur téléphone à la guérite, vidéo économe en données : l’outil s’adapte au terrain.'],
          ] as [$title, $text])
            <div class="border-t border-gray-600 pt-5">
              <dt class="text-xl font-bold">{{ __($title) }}</dt>
              <dd class="mt-2 text-base text-gray-300">{{ __($text) }}</dd>
            </div>
          @endforeach
        </dl>
      </div>
    </div>
  </section>

  {{-- Services --}}
  <section id="services" class="scroll-mt-20 bg-white">
    <div class="wrap py-16 lg:py-24">
      <h2 class="max-w-3xl text-3xl font-bold leading-tight text-gray-900 sm:text-5xl">{{ __('Un seul interlocuteur pour tout votre numérique') }}</h2>
      <div class="mt-12 grid gap-x-10 sm:grid-cols-2 lg:grid-cols-3">
        @foreach([
          ['logiciel-metier', 'Logiciels métier et applications', 'Gestion de clinique, d’école, de stock ou de dossiers : un outil construit autour de votre façon de travailler.'],
          ['site-web', 'Sites web et référencement', 'Un site rapide et clair, pensé pour le téléphone et facile à trouver sur Google.'],
          ['ecommerce', 'Boutiques en ligne', 'Catalogue, commandes et paiement, reliés à votre stock et à vos livraisons.'],
          ['cloud-microsoft-365', 'Cloud et Microsoft 365', 'SharePoint, Teams et OneDrive configurés pour vos équipes, avec la formation.'],
          ['emails-professionnels', 'Emails professionnels', 'Des adresses à votre nom de domaine, installées sur tous vos appareils.'],
          ['cameras-surveillance', 'Caméras de surveillance', 'Installation intérieure et extérieure, vision nocturne et accès à distance.'],
        ] as [$slug, $title, $text])
          <a href="{{ $localePrefix }}/services/{{ $slug }}" class="group flex flex-col border-t-2 border-gray-900 pb-12 pt-6 hover:border-blue-700">
            <h3 class="text-2xl font-bold text-gray-900 group-hover:text-blue-700">{{ __($title) }}</h3>
            <p class="mt-3 text-base md:text-base">{{ __($text) }}</p>
            <span class="link mt-4 self-start text-base">{{ __('Découvrir ce service') }}</span>
          </a>
        @endforeach
      </div>
      <div class="mt-4 flex flex-col items-start gap-8 rounded-2xl bg-purple-700 p-8 text-white lg:flex-row lg:items-center lg:justify-between lg:p-12">
        <div class="max-w-3xl">
          <h3 class="text-2xl font-bold sm:text-3xl">{{ __('Le service continue après la mise en ligne') }}</h3>
          <p class="mt-3 text-lg text-white">{{ __('Mises à jour, sauvegardes, surveillance, corrections et rapport mensuel, que nous ayons créé votre site ou non.') }}</p>
        </div>
        <a href="{{ $localePrefix }}/services/maintenance" class="btn btn-white">{{ __('Voir la maintenance') }}</a>
      </div>
    </div>
  </section>

  {{-- Méthode --}}
  <section class="border-t border-gray-200 bg-white">
    <div class="wrap py-16 lg:py-24">
      <h2 class="max-w-3xl text-3xl font-bold leading-tight text-gray-900 sm:text-5xl">{{ __('Vous savez toujours où en est votre projet') }}</h2>
      <ol class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
          ['Écouter', 'Nous observons votre travail et fixons ensemble les objectifs, le budget et le calendrier.'],
          ['Dessiner', 'Vous validez les écrans avant que le développement commence.'],
          ['Construire', 'Vous essayez des versions régulières et vos retours sont intégrés au fur et à mesure.'],
          ['Accompagner', 'Nous mettons en ligne, formons votre équipe et restons disponibles.'],
        ] as [$title, $text])
          <li class="border-l-4 border-blue-700 pl-5">
            <h3 class="text-2xl font-bold text-gray-900">{{ __($title) }}</h3>
            <p class="mt-2 text-base md:text-base">{{ __($text) }}</p>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- Témoignages --}}
  <section class="bg-blue-50">
    <div class="wrap grid gap-12 py-16 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:gap-20 lg:py-24">
      <figure>
        <blockquote class="text-2xl font-bold leading-snug text-gray-900 sm:text-4xl">{{ __('« Deux ans de collaboration, et nous sommes constamment impressionnés par la qualité du service. Réactifs, pros et orientés résultats. On recommande sans hésiter. »') }}</blockquote>
        <figcaption class="mt-6 text-base text-gray-700"><strong class="text-gray-900">Patrick Djamba</strong>{{ __(', directeur général,') }} <a class="link" href="https://newcustomsagency.com">New Customs Agency</a></figcaption>
      </figure>
      <div class="space-y-10">
        @foreach([
          ['Fintch Web a su traduire l’identité culturelle de notre centre en un site à la fois élégant et fonctionnel. Galerie, événements, formations, podcasts : tout est mis en valeur avec fluidité. Un accompagnement sérieux, à l’écoute, et livré dans les temps.', 'Orion Centre d’Art', 'https://orioncentredart.com'],
          ['Fintch Web a créé un site à la hauteur de notre mission : sobre, élégant et efficace pour présenter notre travail de conservation forestière aux partenaires internationaux.', 'ConsForest Maniema', 'https://consforestmaniema.com'],
        ] as [$quote, $client, $url])
          <figure>
            <blockquote class="text-lg text-gray-800">{{ app()->getLocale() === 'en' ? '“'.__($quote).'”' : '« '.$quote.' »' }}</blockquote>
            <figcaption class="mt-3 text-base text-gray-700">{{ __('La direction,') }} <a class="link" href="{{ $url }}">{{ $client }}</a></figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Tarifs --}}
  <section id="tarifs" class="scroll-mt-20 bg-white">
    <div class="wrap py-16 lg:py-24">
      <h2 class="max-w-3xl text-3xl font-bold leading-tight text-gray-900 sm:text-5xl">{{ __('Un prix annoncé avant de commencer') }}</h2>
      <div class="mt-12 grid gap-6 lg:grid-cols-3">
        @foreach([
          ['starter', 'Starter', '500 $', 'Pour un indépendant ou une petite structure', ['Site vitrine de 5 pages', 'Adapté au téléphone', 'Formulaire de contact', 'Référencement de base'], 'Choisir Starter'],
          ['pro', 'Pro', '1 500 $', 'Pour une PME en croissance', ['Tout le pack Starter', 'Application web sur mesure', 'Comptes et tableau de bord', 'Référencement avancé et statistiques', 'Audit de sécurité', '3 mois de support'], 'Choisir Pro'],
          ['enterprise', 'Enterprise', 'Sur devis', 'Pour un projet complexe', ['Tout le pack Pro', 'Architecture sur mesure', 'Connexion à vos autres outils', 'Support prioritaire 24/7', 'Niveau de service garanti', 'Formation de l’équipe'], 'Parler du projet'],
        ] as [$pack, $name, $price, $for, $features, $action])
          @php $main = $pack === 'pro'; @endphp
          <div class="flex flex-col rounded-2xl p-8 {{ $main ? 'bg-blue-700 text-white' : 'border border-gray-300' }}">
            <h3 class="text-xl font-bold">{{ $name }}</h3>
            <p class="mt-1 text-base md:text-base {{ $main ? 'text-blue-50' : '' }}">{{ __($for) }}</p>
            <p class="mt-6 text-5xl md:text-5xl font-bold {{ $main ? 'text-white' : 'text-gray-900' }}">{{ __($price) }}</p>
            <ul class="mb-8 mt-6 text-base">
              @foreach($features as $feature)
                <li class="border-t py-2.5 {{ $main ? 'border-blue-400' : 'border-gray-200 text-gray-700' }}">{{ __($feature) }}</li>
              @endforeach
            </ul>
            <a href="{{ $localePrefix }}/devis?pack={{ $pack }}" class="btn mt-auto {{ $main ? 'btn-white' : 'btn-blue' }}">{{ __($action) }}</a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Questions --}}
  <section id="faq" class="scroll-mt-20 border-t border-gray-200 bg-white">
    <div class="wrap grid gap-10 py-16 lg:grid-cols-[minmax(0,4fr)_minmax(0,8fr)] lg:gap-16 lg:py-24">
      <h2 class="text-3xl font-bold leading-tight text-gray-900 sm:text-5xl">{{ __('Vos questions avant de démarrer') }}</h2>
      <div class="border-t border-gray-300">
        @foreach([
          ['Combien coûte un projet ?', 'Un site vitrine part de 500 $, une application web sur mesure de 1 500 $. Le devis est gratuit et détaillé, sans engagement.'],
          ['Combien de temps faut-il ?', 'Comptez 2 à 3 semaines pour un site vitrine et 4 à 12 semaines pour une application. Nous fixons le calendrier ensemble.'],
          ['Que se passe-t-il après la livraison ?', 'Un contrat mensuel couvre les mises à jour, les corrections, les sauvegardes et la surveillance. Le pack Pro comprend déjà 3 mois de support.'],
          ['Pouvez-vous reprendre un projet existant ?', 'Oui. Nous commençons par un audit technique, puis nous proposons une amélioration progressive ou une migration.'],
          ['Mes données seront-elles protégées ?', 'Les accès sont limités selon les rôles, les actions sensibles sont tracées et nous suivons les recommandations OWASP.'],
        ] as [$question, $answer])
          <details class="group border-b border-gray-300" @if($loop->first) open @endif>
            <summary class="flex min-h-[64px] cursor-pointer list-none items-center justify-between gap-6 py-4 text-xl font-bold text-gray-900 [&::-webkit-details-marker]:hidden">
              {{ __($question) }}
              <svg class="h-5 w-5 flex-shrink-0 text-blue-700 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </summary>
            <p class="max-w-2xl pb-6 text-base md:text-lg">{{ __($answer) }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Appel final --}}
  <section class="bg-blue-700 text-white">
    <div class="wrap flex flex-col items-start gap-10 py-16 lg:flex-row lg:items-end lg:justify-between lg:py-24">
      <div>
        <h2 class="max-w-3xl text-4xl font-bold leading-tight sm:text-5xl">{{ __('Quel travail aimeriez-vous simplifier en premier ?') }}</h2>
        <p class="mt-5 max-w-2xl text-lg text-blue-50">{{ __('Décrivez-le en quelques lignes. Vous recevez une réponse sous 24 heures ouvrées.') }}</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="{{ $localePrefix }}/devis" class="btn btn-white">{{ __('Demander un devis gratuit') }}</a>
        <a href="{{ whatsapp_url() }}" class="btn btn-line">{{ __('Écrire sur WhatsApp') }}</a>
      </div>
    </div>
  </section>
</div>
