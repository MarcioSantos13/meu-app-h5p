<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Meu App H5P')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @stack('styles')

</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    @include('layouts.partials.navbar')

    <main class="container mx-auto px-4 py-8 max-w-7xl flex-1">
        <x-alert type="success" />
        <x-alert type="error" />

        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        window.Laravel = {csrfToken: '{{ csrf_token() }}'};
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form').forEach(function (form) {
                form.addEventListener('submit', function () {
                    var btn = this.querySelector('button[type="submit"]');
                    if (btn && !btn.dataset.noLoading) {
                        btn.disabled = true;
                        btn.dataset.originalHtml = btn.innerHTML;
                        btn.innerHTML = '<div class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></div> ' + (btn.dataset.loadingText || 'Salvando...');
                    }
                });
            });
        });
    </script>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeDeleteModal()"></div>
        <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6 z-10 transform transition-all">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div>
                    <h3 id="delete-modal-title" class="text-lg font-bold text-gray-800">Deletar Conteúdo</h3>
                    <p id="delete-modal-message" class="text-sm text-gray-600 mt-1">Tem certeza?</p>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-200">
                    Cancelar
                </button>
                <form id="delete-modal-form" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-200">
                        <i class="fas fa-trash mr-1"></i>Deletar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showDeleteModal(action, title, message) {
            document.getElementById('delete-modal-title').textContent = title || 'Deletar Conteúdo';
            document.getElementById('delete-modal-message').textContent = message || 'Tem certeza que deseja deletar este conteúdo? Esta ação não pode ser desfeita.';
            document.getElementById('delete-modal-form').action = action;
            document.getElementById('delete-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDeleteModal();
        });
    </script>
    @stack('scripts')
</body>
</html>
