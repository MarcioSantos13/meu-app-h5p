@extends('layouts.app')

@section('title', 'Editar Conteúdo H5P')

@push('styles')
    @foreach ($editor['core']['styles'] ?? [] as $style)
        <link rel="stylesheet" href="{{ $style }}">
    @endforeach
    <style>
        #laravel-h5p-editor {
            min-height: 500px;
        }
        #laravel-h5p-editor .h5p-editor-iframe {
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            width: 100%;
        }
        .h5p-editor-wrapper {
            position: relative;
        }
        .h5p-editor-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 98%, rgba(164, 191, 236, 0.08) 100%);
            pointer-events: none;
            border-radius: 0.75rem;
            z-index: 1;
        }
        .h5p-editor-loading {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 500px;
            background: #f9fafb;
            border-radius: 0.75rem;
            color: #606c83;
            font-size: 0.875rem;
            gap: 0.75rem;
        }
        .h5p-editor-loading .spinner {
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid #e5e7eb;
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .h5p-library-select-wrapper {
            position: relative;
            margin-bottom: 0.75rem;
        }
        .h5p-library-select-wrapper::after {
            content: '';
            position: absolute;
            right: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1.25rem;
            height: 1.25rem;
            background-image: url("data:image/svg+xml,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 fill=%27none%27 viewBox=%270 0 20 20%27%3e%3cpath stroke=%27%236b7280%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27 stroke-width=%271.5%27 d=%27M6 8l4 4 4-4%27/%3e%3c/svg%3e");
            background-size: contain;
            background-repeat: no-repeat;
            pointer-events: none;
            transition: transform 0.2s;
        }
        .h5p-library-select-wrapper:focus-within::after {
            transform: translateY(-50%) rotate(180deg);
        }
        select[name="h5peditor-library"] {
            width: 100%;
            padding: 0.75rem 2.75rem 0.75rem 1rem;
            font-size: 0.9375rem;
            font-weight: 500;
            color: #111827;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            appearance: none;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: -0.01em;
        }
        select[name="h5peditor-library"]:hover {
            border-color: #94a3b8;
            background: #f1f5f9;
        }
        select[name="h5peditor-library"]:focus {
            outline: none;
            border-color: #f59e0b;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.12), 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        select[name="h5peditor-library"] option {
            padding: 0.75rem 1rem;
            font-weight: 400;
        }
        select[name="h5peditor-library"] optgroup {
            font-weight: 600;
            color: #374151;
        }

        .h5p-tutorial-url, .h5p-example-url {
            display: inline-flex !important;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.875rem;
            font-size: 0.8125rem;
            font-weight: 500;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: all 0.2s;
            margin-right: 0.5rem;
            margin-bottom: 0.75rem;
        }
        .h5p-tutorial-url {
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }
        .h5p-tutorial-url:hover {
            background: #dbeafe;
            border-color: #93c5fd;
        }
        .h5p-example-url {
            color: #7c3aed;
            background: #f5f3ff;
            border: 1px solid #ddd6fe;
        }
        .h5p-example-url:hover {
            background: #ede9fe;
            border-color: #c4b5fd;
        }
        .h5p-tutorial-url-label, .h5p-example-url-label {
            font-size: inherit;
        }

        .h5peditor-copypaste-wrap {
            float: right;
            margin-bottom: 0.75rem;
            display: flex;
            gap: 0.375rem;
        }
        .h5peditor-copypaste-wrap.hidden {
            display: none !important;
        }
        .h5peditor-copy-button, .h5peditor-paste-button {
            border: 1px solid #e2e8f0 !important;
            padding: 0.5rem 1rem 0.5rem 0.75rem !important;
            margin-left: 0 !important;
            border-radius: 0.5rem !important;
            cursor: pointer;
            transition: all 0.2s ease !important;
            background: #fff !important;
            color: #475569 !important;
            line-height: 1.25 !important;
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.375rem !important;
        }
        .h5peditor-copy-button:before, .h5peditor-paste-button:before {
            font-size: 1.125rem !important;
            position: static !important;
            top: auto !important;
            margin-right: 0 !important;
        }
        .h5peditor-copy-button:hover, .h5peditor-paste-button:hover:not(.disabled) {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08) !important;
        }
        .h5peditor-copy-button:active, .h5peditor-paste-button:active:not(.disabled) {
            background: #f1f5f9 !important;
            transform: translateY(1px);
        }
        .h5peditor-paste-button.disabled, .h5peditor-copy-button.disabled {
            opacity: 0.45;
            cursor: not-allowed;
            background: #f8fafc !important;
            color: #94a3b8 !important;
            border-color: #e2e8f0 !important;
            box-shadow: none !important;
        }
        .h5peditor-copy-button.disabled:before, .h5peditor-paste-button.disabled:before {
            color: #94a3b8 !important;
        }
        .h5peditor-clearfix {
            clear: both;
        }
    </style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-amber-600 to-orange-600 px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-edit text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Editar Conteúdo H5P</h1>
                    <p class="text-amber-100 text-sm mt-1">Altere os campos abaixo para atualizar seu conteúdo interativo</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <form action="{{ route('h5p.update', $content->id) }}" method="POST" id="laravel-h5p-form">
                @csrf
                @method('PUT')

                <input type="radio" name="action" value="create" class="laravel-h5p-type" checked style="display:none">
                <input type="hidden" name="library" id="laravel-h5p-library" value="0">
                <input type="hidden" name="parameters" id="laravel-h5p-parameters" value="{}">

                <div class="mb-6">
                    <label for="laravel-h5p-title" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-heading text-amber-500 mr-1.5"></i>Título do Conteúdo
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-pencil-alt text-sm"></i>
                        </div>
                        @php $hasTitleError = $errors->has('title'); @endphp
                        <input type="text" name="title" id="laravel-h5p-title"
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 transition-all duration-200{{ $hasTitleError ? ' border-red-400 ring-2 ring-red-200' : '' }}"
                               placeholder="Digite um título para seu conteúdo" required
                               value="{{ old('title', $content->title) }}">
                    </div>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-puzzle-piece text-amber-500 mr-1.5"></i>Editor H5P
                    </label>
                    <div class="border border-gray-200 rounded-xl bg-white overflow-hidden shadow-xs hover:shadow-sm transition-shadow duration-200">
                        <div class="h5p-editor-wrapper">
                            <div id="laravel-h5p-editor">
                                <div class="h5p-editor-loading">
                                    <div class="spinner"></div>
                                    <span>Carregando editor...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('h5p.view', $content->id) }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-gray-700 transition-all duration-200">
                        <i class="fas fa-arrow-left"></i>
                        Cancelar
                    </a>
                    <button type="submit" data-loading-text="Atualizando..."
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-semibold text-sm rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                        <i class="fas fa-save"></i>
                        Atualizar Conteúdo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <div id="h5p-editor-data" data-value="{{ base64_encode(json_encode($editor)) }}" style="display:none"></div>
    <script>
        H5PIntegration = JSON.parse(atob(document.getElementById('h5p-editor-data').getAttribute('data-value')));
    </script>
    @foreach ($editor['editor']['assets']['js'] ?? [] as $script)
        <script src="{{ $script }}"></script>
    @endforeach
    <script>
        if (!$.fn.button) {
            $.fn.button = function (action) {
                if (action === 'loading') {
                    this.each(function () {
                        var $t = $(this);
                        $t.data('btn-text', $t.html()).html('Salvando...').prop('disabled', true);
                    });
                } else if (action === 'reset') {
                    this.each(function () {
                        var $t = $(this);
                        if ($t.data('btn-text')) $t.html($t.data('btn-text')).prop('disabled', false);
                    });
                }
                return this;
            };
        }

        document.addEventListener('DOMContentLoaded', function () {
            var checkSelect = setInterval(function () {
                var sel = document.querySelector('select[name="h5peditor-library"]');
                if (sel && !sel.hasAttribute('data-enhanced')) {
                    sel.setAttribute('data-enhanced', 'true');
                    var wrap = document.createElement('div');
                    wrap.className = 'h5p-library-select-wrapper';
                    sel.parentNode.insertBefore(wrap, sel);
                    wrap.appendChild(sel);
                }
            }, 200);
            setTimeout(function () { clearInterval(checkSelect); }, 15000);
        });
    </script>
@endpush