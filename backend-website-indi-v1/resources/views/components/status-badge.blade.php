@props(['status'])

@php
$colors = [
    'accepted' => 'bg-green-100 text-green-800',
    'pending' => 'bg-yellow-100 text-yellow-800',
    'rejected' => 'bg-gray-100 text-gray-800',
    'sent' => 'bg-blue-100 text-blue-800',
    'delivered' => 'bg-green-100 text-green-800',
    'read' => 'bg-purple-100 text-purple-800',
    'failed' => 'bg-red-100 text-red-800',
];
$colorClass = $colors[$status] ?? 'bg-gray-100 text-gray-800';
@endphp

<span {{ $attributes->merge(['class' => "px-2 py-1 text-xs font-semibold rounded-full $colorClass"]) }}>
    {{ ucfirst($status) }}
</span>
