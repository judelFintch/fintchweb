@php
  $details = array_filter([
    'Type de projet' => $quoteRequest->project_type_label,
    'Pack' => $quoteRequest->selected_pack ? (\App\Models\QuoteRequest::packs()[$quoteRequest->selected_pack] ?? $quoteRequest->selected_pack) : null,
    'Budget' => $quoteRequest->budget_label ?: 'Non précisé',
    'Délai' => $quoteRequest->deadline_label ?: 'Non précisé',
    'Date' => $quoteRequest->created_at->format('d/m/Y H:i'),
  ]);
@endphp
<div>
  <header class="border-b border-gray-200 bg-white">
    <div class="wrap flex flex-wrap items-center justify-between gap-4 py-4">
      <x-logo />
      <a href="{{ route('admin.quotes.index') }}" class="btn btn-outline">Retour aux devis</a>
    </div>
  </header>

  <main class="wrap py-10">
    <div class="flex flex-wrap items-center gap-4">
      <h1 class="break-words text-4xl font-bold text-gray-900">{{ $quoteRequest->name }}</h1>
      <x-status-badge :quote="$quoteRequest" />
    </div>

    <div class="mt-8 grid items-start gap-6 lg:grid-cols-3">
      <div class="space-y-6 lg:col-span-2">
        <section class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
          <h2 class="text-2xl font-bold">Besoin du client</h2>
          <dl class="mt-6 grid gap-5 text-base sm:grid-cols-2">
            @foreach($details as $term => $value)
              <div><dt class="text-gray-600">{{ $term }}</dt><dd class="font-bold text-gray-900">{{ $value }}</dd></div>
            @endforeach
          </dl>
          <p class="mt-6 whitespace-pre-line break-words border-t border-gray-200 pt-6 text-lg text-gray-800">{{ $quoteRequest->needs }}</p>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
          <h2 class="text-2xl font-bold">Suivi interne</h2>
          @if($saved)<p role="status" class="mt-5 rounded-xl bg-green-100 px-5 py-4 text-base md:text-base font-semibold text-green-800">Modifications enregistrées.</p>@endif
          <form wire:submit.prevent="save" class="mt-6 space-y-6" novalidate>
            <div>
              <label for="status" class="mb-2 block text-base font-semibold">Statut</label>
              <select id="status" wire:model="status" class="field">
                @foreach($statuses as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
              </select>
              @error('status')<p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-6 sm:grid-cols-2">
              <x-field name="estimated_amount" label="Montant estimé (USD)" type="number" min="0" step="0.01" />
              <x-field name="follow_up_at" label="Date de relance" type="date" />
            </div>
            <x-field name="admin_notes" label="Notes internes" :rows="7" />
            <button type="submit" class="btn btn-blue" wire:loading.attr="disabled" wire:target="save">Enregistrer</button>
          </form>
        </section>
      </div>

      <aside class="space-y-6">
        <section class="rounded-2xl bg-blue-50 p-6 sm:p-8">
          <h2 class="text-2xl font-bold">Client</h2>
          <dl class="mt-5 space-y-4 text-base">
            <div><dt class="text-gray-700">Email</dt><dd class="break-words"><a href="mailto:{{ $quoteRequest->email }}" class="link">{{ $quoteRequest->email }}</a></dd></div>
            @if($quoteRequest->phone)<div><dt class="text-gray-700">Téléphone</dt><dd><a href="tel:{{ $quoteRequest->phone }}" class="link">{{ $quoteRequest->phone }}</a></dd></div>@endif
            @if($quoteRequest->company)<div><dt class="text-gray-700">Entreprise</dt><dd class="font-bold">{{ $quoteRequest->company }}</dd></div>@endif
          </dl>
          <div class="mt-6 grid gap-3">
            <a href="mailto:{{ $quoteRequest->email }}?subject={{ rawurlencode('Votre demande de devis Fintch Web') }}" class="btn btn-blue">Répondre par email</a>
            @if($quoteRequest->phone)<a href="https://wa.me/{{ preg_replace('/\D+/', '', $quoteRequest->phone) }}" target="_blank" rel="noopener" class="btn btn-outline gap-2"><x-whatsapp-icon />Écrire sur WhatsApp</a>@endif
          </div>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
          <h2 class="text-2xl font-bold">Notifications</h2>
          <dl class="mt-5 space-y-3 text-base">
            <div><dt class="text-gray-600">Administrateur</dt><dd class="font-bold">{{ $quoteRequest->admin_notified_at?->format('d/m/Y H:i') ?? 'Non envoyée' }}</dd></div>
            <div><dt class="text-gray-600">Client</dt><dd class="font-bold">{{ $quoteRequest->client_notified_at?->format('d/m/Y H:i') ?? 'Non envoyée' }}</dd></div>
          </dl>
          @if($quoteRequest->notification_failed_at)
            <div class="mt-5 rounded-xl bg-red-50 p-4 text-red-800">
              <p class="text-base md:text-base font-bold text-red-800">Erreur d’email</p>
              <p class="mt-1 break-words text-sm md:text-sm text-red-800">{{ $quoteRequest->notification_error }}</p>
            </div>
          @endif
        </section>
      </aside>
    </div>
  </main>
</div>
