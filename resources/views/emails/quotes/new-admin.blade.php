<h1>Nouvelle demande de devis</h1>

<p><strong>Client:</strong> {{ $quoteRequest->name }}</p>
<p><strong>Email:</strong> {{ $quoteRequest->email }}</p>
<p><strong>Téléphone:</strong> {{ $quoteRequest->phone ?: 'Non précisé' }}</p>
<p><strong>Entreprise:</strong> {{ $quoteRequest->company ?: 'Non précisée' }}</p>
<p><strong>Pack:</strong> {{ $quoteRequest->selected_pack ? (\App\Models\QuoteRequest::packs()[$quoteRequest->selected_pack] ?? $quoteRequest->selected_pack) : 'Non précisé' }}</p>
<p><strong>Projet:</strong> {{ $quoteRequest->project_type_label }}</p>
<p><strong>Budget:</strong> {{ $quoteRequest->budget_label ?: 'Non précisé' }}</p>
<p><strong>Délai:</strong> {{ $quoteRequest->deadline_label ?: 'Non précisé' }}</p>

<h2>Besoins</h2>
<p style="white-space: pre-line;">{{ $quoteRequest->needs }}</p>

<p>
  <a href="{{ route('admin.quotes.show', $quoteRequest) }}">Ouvrir dans le back-office</a>
</p>
