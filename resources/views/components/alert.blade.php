@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'bg-green-100 border-green-400 text-green-700',
        'error' => 'bg-red-100 border-red-400 text-red-700',
    ];
    $style = $styles[$type] ?? $styles['success'];
@endphp

@if(session($type))
    <div class="mb-4 p-4 {{ $style }} border rounded-lg">
        {{ session($type) }}
    </div>
@endif
