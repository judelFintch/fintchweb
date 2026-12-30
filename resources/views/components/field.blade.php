@props(['name', 'label', 'type' => 'text', 'required' => false, 'options' => null, 'rows' => null])
@php
  if ($attributes->has('placeholder')) {
    $attributes = $attributes->merge(['placeholder' => '']);
    $attributes['placeholder'] = __($attributes['placeholder']);
  }
  $control = $attributes->merge(['class' => 'field'.($errors->has($name) ? ' field-error' : '')]);
@endphp
<div>
  <label for="{{ $name }}" class="mb-2 block text-base font-semibold text-gray-900">{{ __($label) }}@unless($required) <span class="font-medium text-gray-600">({{ __('facultatif') }})</span>@endunless</label>
  @if($options !== null)
    <select id="{{ $name }}" wire:model="{{ $name }}" @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-erreur" @enderror {{ $control }}>
      <option value="">{{ __('Sélectionner') }}</option>
      @foreach($options as $value => $text)
        <option value="{{ $value }}">{{ __($text) }}</option>
      @endforeach
    </select>
  @elseif($rows)
    <textarea id="{{ $name }}" wire:model="{{ $name }}" rows="{{ $rows }}" @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-erreur" @enderror {{ $control }}></textarea>
  @else
    <input id="{{ $name }}" wire:model="{{ $name }}" type="{{ $type }}" @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-erreur" @enderror {{ $control }}>
  @endif
  @error($name)<p id="{{ $name }}-erreur" class="mt-2 text-sm font-semibold text-red-700">{{ __($message) }}</p>@enderror
</div>
