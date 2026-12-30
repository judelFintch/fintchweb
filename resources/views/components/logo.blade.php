@props(['dark' => false])
@php $localePrefix = app()->getLocale() === 'en' ? '/en' : ''; @endphp
<a href="{{ $localePrefix ?: '/' }}" {{ $attributes->merge(['class' => 'inline-flex min-w-max items-center gap-2.5 text-lg font-bold '.($dark ? 'text-white' : 'text-gray-900')]) }}>
  <span class="relative h-8 w-6" aria-hidden="true">
    <span class="absolute inset-y-0 w-1.5 rounded-lg {{ $dark ? 'bg-blue-500' : 'bg-blue-600' }}"></span>
    <span class="absolute inset-x-0 top-0 h-1.5 rounded-lg {{ $dark ? 'bg-purple-500' : 'bg-purple-600' }}"></span>
    <span class="absolute inset-x-1.5 top-1/2 h-1.5 rounded-lg {{ $dark ? 'bg-white' : 'bg-gray-800' }}"></span>
  </span>
  Fintch Web
</a>
