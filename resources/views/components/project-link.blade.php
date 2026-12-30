@props(['project'])
@if($project['url'])
  <a href="{{ $project['url'] }}" target="_blank" rel="noopener" {{ $attributes->merge(['class' => 'link']) }}>{{ str_contains($project['url'], 'github.com') ? __('Voir le code') : __('Voir le site') }}<span class="sr-only"> {{ $project['title'] }} ({{ __('nouvel onglet') }})</span></a>
@endif
