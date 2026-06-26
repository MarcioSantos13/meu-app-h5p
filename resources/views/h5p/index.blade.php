@extends('layouts.app')

@section('title', 'Meus Conteúdos H5P')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Meus Conteúdos H5P</h1>
        <a href="{{ route('h5p.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 text-sm sm:text-base whitespace-nowrap">
            <i class="fas fa-plus mr-1"></i>Criar Novo
        </a>
    </div>

    <!-- Search and Filters -->
    <form method="GET" action="{{ route('h5p.index') }}" class="mb-6 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="fas fa-search text-sm"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Buscar por título..."
                   class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200">
        </div>
        <div class="flex gap-2">
            <select name="status"
                    class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200">
                <option value="">Todos</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Publicados</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Rascunhos</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition duration-200">
                <i class="fas fa-filter mr-1"></i>Filtrar
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('h5p.index') }}" class="px-3 py-2 border border-gray-200 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition duration-200 flex items-center">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </div>
    </form>

    @if($contents->isEmpty())
        <x-empty-state
            message="{{ request('search') ? 'Nenhum conteúdo encontrado para "' . e(request('search')) . '".' : 'Você ainda não criou nenhum conteúdo H5P.' }}"
            actionUrl="{{ request('search') ? route('h5p.index') : route('h5p.create') }}"
            actionLabel="{{ request('search') ? 'Limpar busca' : 'Criar meu primeiro conteúdo' }}"
        />
    @else
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b-2 border-gray-200">
                        <th class="pb-3 px-4 text-sm font-semibold text-gray-600">Título</th>
                        <th class="pb-3 px-4 text-sm font-semibold text-gray-600">Tipo</th>
                        <th class="pb-3 px-4 text-sm font-semibold text-gray-600">Status</th>
                        <th class="pb-3 px-4 text-sm font-semibold text-gray-600">Criado em</th>
                        <th class="pb-3 px-4 text-sm font-semibold text-gray-600">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contents as $content)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition duration-200">
                            <td class="py-3 px-4 font-medium text-gray-800">{{ $content->title }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $content->library_name ?? 'Desconhecido' }}</td>
                            <td class="py-3 px-4">
                                <x-badge :type="($content->published ?? true) ? 'published' : 'draft'" />
                            </td>
                            <td class="py-3 px-4 text-gray-600 whitespace-nowrap">{{ $content->created_at ? \Carbon\Carbon::parse($content->created_at)->format('d/m/Y H:i') : '-' }}</td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-3">
                                    <a href="{{ route('h5p.view', $content->id) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                        <i class="fas fa-eye mr-1"></i>Ver
                                    </a>
                                    <a href="{{ route('h5p.edit', $content->id) }}"
                                       class="text-amber-600 hover:text-amber-800 font-medium text-sm">
                                        <i class="fas fa-edit mr-1"></i>Editar
                                    </a>
                                    <x-delete-modal action="{{ route('h5p.delete', $content->id) }}" class="text-red-600 hover:text-red-800 font-medium text-sm cursor-pointer" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden space-y-3">
            @foreach($contents as $content)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-sm transition duration-200">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-800 truncate">{{ $content->title }}</h3>
                            <p class="text-sm text-gray-500 mt-0.5">{{ $content->library_name ?? 'Desconhecido' }}</p>
                        </div>
                        <x-badge :type="($content->published ?? true) ? 'published' : 'draft'" />
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        <i class="far fa-calendar-alt mr-1"></i>
                        {{ $content->created_at ? \Carbon\Carbon::parse($content->created_at)->format('d/m/Y H:i') : '-' }}
                    </p>
                    <div class="flex items-center gap-3 mt-3 pt-3 border-t border-gray-100">
                        <a href="{{ route('h5p.view', $content->id) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            <i class="fas fa-eye mr-1"></i>Ver
                        </a>
                        <a href="{{ route('h5p.edit', $content->id) }}"
                           class="text-amber-600 hover:text-amber-800 text-sm font-medium">
                            <i class="fas fa-edit mr-1"></i>Editar
                        </a>
                        <x-delete-modal action="{{ route('h5p.delete', $content->id) }}" class="text-red-600 hover:text-red-800 text-sm font-medium cursor-pointer" />
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $contents->links() }}
        </div>
    @endif
</div>
@endsection
