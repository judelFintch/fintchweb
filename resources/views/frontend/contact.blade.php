@php $localePrefix = app()->getLocale() === 'en' ? '/en' : ''; @endphp
<div>
  <x-page-hero title="Parlons de votre projet" lead="Une idée, un projet, une question ? Notre équipe vous répond sous 24 heures ouvrées." />

  <section class="bg-white">
    <div class="wrap grid gap-12 py-16 lg:grid-cols-[minmax(0,7fr)_minmax(0,4fr)] lg:gap-20 lg:py-24">
      <div>
        @if($sent)
          <x-form-sent title="Message envoyé" text="Nous vous répondrons sous 24 heures ouvrées." action="Envoyer un autre message" />
        @else
          <h2 class="text-3xl font-bold leading-tight text-gray-900">{{ __('Écrivez-nous') }}</h2>
          <form wire:submit.prevent="send" class="mt-8 space-y-6" novalidate>
            <div class="grid gap-6 sm:grid-cols-2">
              <x-field name="name" label="Votre nom" required autocomplete="name" />
              <x-field name="email" label="Email" type="email" required autocomplete="email" />
            </div>
            <x-field name="subject" label="Objet" required placeholder="Création d’un site e-commerce" />
            <x-field name="message" label="Message" :rows="6" required placeholder="Décrivez votre projet, vos besoins, votre budget estimatif…" />

            @error('send') <p role="alert" class="text-base font-semibold text-red-700">{{ __($message) }}</p> @enderror

            <button type="submit" class="btn btn-blue w-full sm:w-auto" wire:loading.attr="disabled" wire:target="send">
              <span wire:loading.remove wire:target="send">{{ __('Envoyer le message') }}</span>
              <span wire:loading wire:target="send">{{ __('Envoi en cours…') }}</span>
            </button>
            <p class="text-sm">{{ __('En envoyant ce formulaire, vous acceptez notre') }} <a href="{{ route(app()->getLocale() === 'en' ? 'pages.privacy.en' : 'pages.privacy') }}" class="link">{{ __('politique de confidentialité') }}</a>.</p>
          </form>
        @endif
      </div>

      <aside class="self-start rounded-2xl bg-blue-50 p-8">
        <h2 class="text-2xl font-bold text-gray-900">{{ __('Autres moyens de nous joindre') }}</h2>
        <dl class="mt-6 text-base text-gray-700">
          <div class="border-t border-blue-200 py-5">
            <dt class="font-semibold text-gray-900">{{ __('WhatsApp') }}</dt>
            <dd class="mt-1"><a href="{{ whatsapp_url() }}" class="link inline-flex items-center gap-2"><x-whatsapp-icon class="h-4 w-4" />{{ __('Démarrer une conversation') }}</a></dd>
          </div>
          <div class="border-t border-blue-200 py-5">
            <dt class="font-semibold text-gray-900">{{ __('Email') }}</dt>
            <dd class="mt-1"><a href="mailto:judel@fintchweb.com" class="link">judel@fintchweb.com</a></dd>
          </div>
          <div class="border-t border-blue-200 pt-5">
            <dt class="font-semibold text-gray-900">{{ __('Votre projet est déjà défini ?') }}</dt>
            <dd class="mt-1"><a href="{{ $localePrefix }}/devis" class="link">{{ __('Demander un devis gratuit') }}</a></dd>
          </div>
        </dl>
      </aside>
    </div>
  </section>
</div>
