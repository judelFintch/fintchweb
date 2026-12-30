<div>
  <header class="border-b border-gray-200 bg-white">
    <div class="wrap flex flex-wrap items-center justify-between gap-4 py-4">
      <x-logo />
      <button type="button" wire:click="logout" class="btn btn-outline">Déconnexion</button>
    </div>
  </header>

  <main class="wrap py-10">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <h1 class="text-4xl font-bold text-gray-900">Demandes de devis</h1>
      <a href="{{ route('admin.quotes.export') }}" class="btn btn-outline">Exporter en CSV</a>
    </div>

    <div class="mt-8 grid gap-5 md:grid-cols-3">
      <div class="md:col-span-2">
        <label for="search" class="mb-2 block text-base font-semibold">Recherche</label>
        <input id="search" wire:model.live.debounce.300ms="search" type="search" placeholder="Nom, email, téléphone, entreprise ou besoin" class="field">
      </div>
      <div>
        <label for="status" class="mb-2 block text-base font-semibold">Statut</label>
        <select id="status" wire:model.live="status" class="field">
          <option value="">Tous les statuts</option>
          @foreach($statuses as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="relative mt-8 overflow-x-auto rounded-2xl border border-gray-200 bg-white">
      <table class="min-w-full text-left text-base">
        <thead class="border-b border-gray-300 text-sm text-gray-700">
          <tr>
            @foreach(['Client', 'Projet', 'Statut', 'Relance', 'Notification', 'Date'] as $column)
              <th scope="col" class="px-5 py-4 font-bold">{{ $column }}</th>
            @endforeach
            <th scope="col" class="px-5 py-4"><span class="sr-only">Action</span></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @forelse($quotes as $quote)
            <tr class="align-top hover:bg-blue-50">
              <td class="px-5 py-4">
                <div class="font-bold text-gray-900">{{ $quote->name }}</div>
                <div class="text-sm text-gray-600">{{ $quote->email }}</div>
                @if($quote->phone)<div class="text-sm text-gray-600">{{ $quote->phone }}</div>@endif
              </td>
              <td class="px-5 py-4">
                <div class="font-semibold text-gray-900">{{ $quote->project_type_label }}</div>
                <div class="text-sm text-gray-600">{{ $quote->budget_label ?: 'Budget non précisé' }}</div>
                @if($quote->selected_pack)<div class="text-sm font-semibold text-blue-700">Pack {{ \App\Models\QuoteRequest::packs()[$quote->selected_pack] ?? $quote->selected_pack }}</div>@endif
                @if($quote->estimated_amount)<div class="text-sm text-gray-600">{{ number_format((float) $quote->estimated_amount, 0, ',', ' ') }} USD estimés</div>@endif
              </td>
              <td class="px-5 py-4"><x-status-badge :quote="$quote" /></td>
              <td class="px-5 py-4 text-gray-700">{{ $quote->follow_up_at?->format('d/m/Y') ?? '–' }}</td>
              <td class="px-5 py-4 font-semibold">
                @if($quote->notification_failed_at)
                  <span class="text-red-700">Email échoué</span>
                @elseif($quote->admin_notified_at)
                  <span class="text-green-800">Envoyée</span>
                @else
                  <span class="text-gray-600">En attente</span>
                @endif
              </td>
              <td class="whitespace-nowrap px-5 py-4 text-gray-700">{{ $quote->created_at->format('d/m/Y H:i') }}</td>
              <td class="px-5 py-4 text-right"><a href="{{ route('admin.quotes.show', $quote) }}" class="link">Ouvrir<span class="sr-only"> la demande de {{ $quote->name }}</span></a></td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-5 py-12 text-center text-gray-700">Aucune demande ne correspond.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-6">{{ $quotes->links() }}</div>
  </main>
</div>
