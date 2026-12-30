@props(['project'])
@if($project['url'])
  <a href="{{ $project['url'] }}" target="_blank" rel="noopener" {{ $attributes->merge(['class' => 'link']) }}>{{ str_contains($project['url'], 'github.com') ? 'Voir le code' : 'Voir le site' }}<span class="sr-only"> de {{ $project['title'] }} (nouvel onglet)</span></a>
@endif
