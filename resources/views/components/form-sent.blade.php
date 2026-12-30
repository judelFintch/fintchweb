@props(['title', 'text', 'action'])
<div role="status" class="rounded-2xl bg-blue-50 p-8 lg:p-10">
  <svg class="h-12 w-12 rounded-full bg-blue-700 p-3 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
  <h2 class="mt-6 text-3xl font-bold text-gray-900">{{ __($title) }}</h2>
  <p class="mt-3 text-lg">{{ __($text) }}</p>
  <button type="button" wire:click="$set('sent', false)" class="btn btn-blue mt-8">{{ __($action) }}</button>
</div>
