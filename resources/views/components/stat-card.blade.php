@props(['label', 'count', 'icon', 'color' => 'blue'])

@php
    $colors = [
        'blue' => 'bg-blue-50 border-blue-200 text-blue-600 text-blue-800 text-blue-300',
        'green' => 'bg-green-50 border-green-200 text-green-600 text-green-800 text-green-300',
        'yellow' => 'bg-yellow-50 border-yellow-200 text-yellow-600 text-yellow-800 text-yellow-300',
        'red' => 'bg-red-50 border-red-200 text-red-600 text-red-800 text-red-300',
    ];
    $c = $colors[$color] ?? $colors['blue'];
    [$bg, $border, $labelColor, $countColor, $iconColor] = explode(' ', $c);
@endphp

<div class="{{ $bg }} rounded-lg p-6 border {{ $border }}">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm {{ $labelColor }} font-medium">{{ $label }}</p>
            <p class="text-3xl font-bold {{ $countColor }}">{{ $count }}</p>
        </div>
        <i class="{{ $icon }} text-4xl {{ $iconColor }}"></i>
    </div>
</div>
