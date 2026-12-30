<div>
  <x-page-hero title="Expliquez votre besoin, recevez une proposition claire" lead="Le devis est gratuit, détaillé et sans engagement." />

  <section class="bg-white">
    <div class="wrap grid gap-12 py-16 lg:grid-cols-[minmax(0,7fr)_minmax(0,4fr)] lg:gap-20 lg:py-24">
      <div>
        @if($sent)
          <x-form-sent title="Demande de devis reçue" text="Votre demande est bien enregistrée. Notre équipe vous répond sous 24 heures ouvrées." action="Envoyer une autre demande" />
        @else
          <form wire:submit.prevent="submit" class="space-y-12" novalidate>
            @if($selected_pack)
              <p class="rounded-xl bg-blue-50 p-5 text-base text-gray-800">{{ __('Le pack') }} <strong>{{ $packs[$selected_pack] ?? '' }}</strong> {{ __('est associé à cette demande. Vous pouvez ajuster les champs avant l’envoi.') }}</p>
            @endif

            <fieldset>
              <legend class="text-3xl font-bold text-gray-900">{{ __('Votre projet') }}</legend>
              <div class="mt-6 space-y-6">
                <x-field name="project_type" label="Type de projet" :options="$projectTypes" required />
                <div class="grid gap-6 sm:grid-cols-2">
                  <x-field name="budget" label="Budget estimatif" :options="$budgets" />
                  <x-field name="deadline" label="Délai souhaité" :options="$deadlines" />
                </div>
                <x-field name="needs" label="Besoins et objectifs" :rows="7" required placeholder="Décrivez le projet, les pages ou fonctionnalités, vos contraintes et le résultat attendu." />
              </div>
            </fieldset>

            <fieldset>
              <legend class="text-3xl font-bold text-gray-900">{{ __('Vos coordonnées') }}</legend>
              <div class="mt-6 grid gap-6 sm:grid-cols-2">
                <x-field name="name" label="Nom complet" required autocomplete="name" />
                <x-field name="email" label="Email" type="email" required autocomplete="email" />
                <x-field name="phone" label="Téléphone ou WhatsApp" type="tel" autocomplete="tel" />
                <x-field name="company" label="Entreprise" autocomplete="organization" />
              </div>
            </fieldset>

            <div>
              @error('send') <p role="alert" class="mb-4 text-base font-semibold text-red-700">{{ __($message) }}</p> @enderror
              <button type="submit" class="btn btn-blue w-full sm:w-auto" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">{{ __('Envoyer la demande de devis') }}</span>
                <span wire:loading wire:target="submit">{{ __('Envoi en cours…') }}</span>
              </button>
            </div>
          </form>
        @endif
      </div>

      <aside class="self-start rounded-2xl bg-blue-50 p-8 lg:sticky lg:top-28">
        <h2 class="text-2xl font-bold text-gray-900">{{ __('Ce que nous étudions') }}</h2>
        <ul class="mt-6 text-base text-gray-700">
          @foreach(['Le type de projet et vos objectifs', 'Les fonctionnalités attendues', 'Le budget, le délai et vos priorités', 'La prochaine étape pour cadrer le projet'] as $point)
            <li class="border-t border-blue-200 py-4">{{ __($point) }}</li>
          @endforeach
        </ul>
        <p class="border-t border-blue-200 pt-5 text-base md:text-base text-gray-700"><strong class="text-gray-900">{{ __('Réponse sous 24 heures ouvrées') }}</strong>{{ __(', avec nos questions ou une estimation. Plus simple de vive voix ?') }} <a href="{{ whatsapp_url() }}" class="link">{{ __('Écrivez-nous sur WhatsApp') }}</a>.</p>
      </aside>
    </div>
  </section>
</div>
