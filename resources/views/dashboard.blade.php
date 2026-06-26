@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <x-stat-card label="Total de Conteúdos" :count="$total" icon="fa-cubes" color="blue" />
        <x-stat-card label="Publicados" :count="$contents->where('published', true)->count()" icon="fa-check-circle" color="green" />
        <x-stat-card label="Rascunhos" :count="$contents->where('published', false)->count()" icon="fa-pen" color="yellow" />
    </div>

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Últimos Conteúdos</h2>
        <a href="{{ route('h5p.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 text-sm">
            <i class="fas fa-plus mr-1"></i>Criar Novo
        </a>
    </div>

    @if($contents->isEmpty())
        <x-empty-state
            message="Você ainda não criou nenhum conteúdo H5P."
            actionUrl="{{ route('h5p.create') }}"
            actionLabel="Comece a criar agora"
        />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($contents as $content)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                    <h3 class="font-semibold text-gray-800 text-lg">{{ $content->title }}</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="far fa-calendar-alt mr-1"></i>
                        {{ $content->created_at ? \Carbon\Carbon::parse($content->created_at)->format('d/m/Y') : '-' }}
                    </p>
                    <p class="text-sm text-gray-500">
                        <i class="fas fa-tag mr-1"></i>
                        {{ $content->library_name ?? 'Desconhecido' }}
                    </p>
                    <div class="mt-3 flex items-center gap-3">
                        <a href="{{ route('h5p.view', $content->id) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            <i class="fas fa-eye mr-1"></i>Ver
                        </a>
                        <x-delete-modal action="{{ route('h5p.delete', $content->id) }}" class="text-red-600 hover:text-red-800 text-sm font-medium cursor-pointer" />
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
