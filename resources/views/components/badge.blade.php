@props(['type' => 'published'])

@php
    $styles = [
        'published' => 'bg-green-100 text-green-800',
        'draft' => 'bg-yellow-100 text-yellow-800',
    ];
    $labels = [
        'published' => 'Publicado',
        'draft' => 'Rascunho',
    ];
    $icons = [
        'published' => 'fa-check-circle',
        'draft' => 'fa-pen',
    ];
    $style = $styles[$type] ?? $styles['published'];
@endphp

<span class="px-2 py-1 {{ $style }} text-xs font-medium rounded-full">
    <i class="fas {{ $icons[$type] }} mr-1"></i>{{ $labels[$type] }}
</span>
