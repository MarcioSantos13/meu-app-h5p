@props(['message', 'actionUrl' => null, 'actionLabel' => null, 'icon' => 'fa-cubes'])

<div class="text-center py-12">
    <i class="fas {{ $icon }} text-6xl text-gray-300 mb-4"></i>
    <p class="text-gray-500 text-lg">{{ $message }}</p>
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="inline-block mt-4 text-blue-600 hover:text-blue-800 font-medium">
            {{ $actionLabel }} →
        </a>
    @endif
</div>
