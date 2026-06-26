@extends('layouts.app')

@section('title', $content->title)

@push('styles')
    @foreach ($embed['settings']['core']['styles'] ?? [] as $style)
        <link rel="stylesheet" href="{{ $style }}">
    @endforeach
    @foreach ($embed['settings']['loadedCss'] ?? [] as $style)
        <link rel="stylesheet" href="{{ $style }}">
    @endforeach
    <style>
        .h5p-container {
            position: relative;
            min-height: 400px;
        }
        .h5p-container .h5p-iframe {
            width: 100%;
            border: none;
        }
        .h5p-container .h5p-content {
            margin: 0 auto;
        }
    </style>
@endpush

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $content->title }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                <i class="far fa-calendar-alt mr-1"></i>
                Criado em {{ $content->created_at ? \Carbon\Carbon::parse($content->created_at)->format('d/m/Y H:i') : '-' }}
                @if($content->updated_at && $content->updated_at != $content->created_at)
                    • Atualizado em {{ \Carbon\Carbon::parse($content->updated_at)->format('d/m/Y H:i') }}
                @endif
            </p>
            <p class="text-sm text-gray-500">
                <i class="fas fa-tag mr-1"></i>
                Tipo: {{ $library->title ?? 'Desconhecido' }}
                <x-badge :type="($content->published ?? true) ? 'published' : 'draft'" class="ml-2" />
            </p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('h5p.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200 text-sm">
                <i class="fas fa-arrow-left mr-1"></i>Voltar
            </a>
            <a href="{{ route('h5p.edit', $content->id) }}"
               class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg transition duration-200 text-sm">
                <i class="fas fa-edit mr-1"></i>Editar
            </a>
            <x-delete-modal action="{{ route('h5p.delete', $content->id) }}"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition duration-200 text-sm border-0 cursor-pointer" />
        </div>
    </div>

    <div class="h5p-container border border-gray-200 rounded-lg p-4 bg-gray-50">
        {!! $embed['embed'] !!}
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    H5PIntegration = {!! json_encode($embed['settings']) !!};
</script>
@foreach ($embed['settings']['core']['scripts'] ?? [] as $script)
    <script src="{{ $script }}"></script>
@endforeach
@foreach ($embed['settings']['loadedJs'] ?? [] as $script)
    <script src="{{ $script }}"></script>
@endforeach
@endpush
