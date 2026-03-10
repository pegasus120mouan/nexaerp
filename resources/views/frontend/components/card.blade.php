@props([
    'hover' => true,
    'padding' => 'p-6'
])

@php
$baseClasses = 'bg-white rounded-2xl border border-gray-100 ' . $padding;
$hoverClasses = $hover ? 'hover:shadow-xl hover:shadow-gray-200/50 hover:border-gray-200 hover:-translate-y-1 transition-all duration-300' : '';
@endphp

<div {{ $attributes->merge(['class' => $baseClasses . ' ' . $hoverClasses]) }}>
    {{ $slot }}
</div>
