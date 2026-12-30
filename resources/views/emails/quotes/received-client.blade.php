<h1>{{ __('Demande de devis reçue') }}</h1>

<p>{{ __('Bonjour :name,', ['name' => $quoteRequest->name]) }}</p>

<p>{{ __('Nous avons bien reçu votre demande de devis :') }} <strong>{{ __($quoteRequest->project_type_label) }}</strong>.</p>

<p>{{ __('Notre équipe va l’étudier et vous répondre sous 24 heures ouvrées.') }}</p>

<p>{{ __('Merci,') }}<br>Fintch Web</p>
