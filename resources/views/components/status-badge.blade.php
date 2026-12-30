@props(['quote'])
@php
  $colors = match ($quote->status) {
    \App\Models\QuoteRequest::STATUS_NEW => 'bg-purple-700 text-white',
    \App\Models\QuoteRequest::STATUS_ACCEPTED => 'bg-green-100 text-green-800',
    \App\Models\QuoteRequest::STATUS_REFUSED => 'bg-gray-200 text-gray-800',
    default => 'bg-blue-100 text-blue-800',
  };
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex whitespace-nowrap rounded-full px-3 py-1 text-sm font-bold '.$colors]) }}>{{ $quote->status_label }}</span>
