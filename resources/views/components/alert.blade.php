@props(['type' => 'success'])

@php
    $colors = [
        'success' => 'bg-green-100 border-green-200 text-green-700',
        'error' => 'bg-red-100 border-red-200 text-red-700',
        'warning' => 'bg-yellow-100 border-yellow-200 text-yellow-700',
    ];
@endphp

<div {{ $attributes->merge([
    'class' => "mb-4 rounded-3xl border p-4 text-sm {$colors[$type]}"
]) }}>
    {{ $slot }}
</div>