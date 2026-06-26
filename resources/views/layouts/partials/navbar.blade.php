<nav class="bg-white shadow-lg">
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="flex justify-between items-center h-16">
            <!-- Logo/Brand -->
            <div class="flex items-center space-x-4">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-600">
                    <i class="fas fa-cubes mr-2"></i>Meu App H5P
                </a>
            </div>

            <!-- Hamburger (mobile) -->
            <button id="navbar-toggle" class="md:hidden text-gray-600 hover:text-blue-600 focus:outline-none" aria-label="Menu">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!-- Menu Desktop -->
            <div id="navbar-menu" class="hidden md:flex items-center space-x-4">
                @auth
                    <a href="{{ route('h5p.create') }}" class="text-gray-700 hover:text-blue-600 whitespace-nowrap">
                        <i class="fas fa-plus-circle mr-1"></i>Novo Conteúdo
                    </a>
                    <a href="{{ route('h5p.index') }}" class="text-gray-700 hover:text-blue-600 whitespace-nowrap">
                        <i class="fas fa-list mr-1"></i>Meus Conteúdos
                    </a>
                    <span class="text-gray-600">|</span>
                    <span class="text-gray-700 truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-sign-out-alt mr-1"></i>Sair
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Login</a>
                    <a href="{{ route('register') }}" class="text-gray-700 hover:text-blue-600">Registrar</a>
                @endauth
            </div>
        </div>

        <!-- Menu Mobile -->
        <div id="navbar-mobile" class="hidden md:hidden pb-4 border-t border-gray-100 pt-3">
            @auth
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('h5p.create') }}" class="text-gray-700 hover:text-blue-600 px-2 py-1.5 rounded hover:bg-gray-50">
                        <i class="fas fa-plus-circle mr-2"></i>Novo Conteúdo
                    </a>
                    <a href="{{ route('h5p.index') }}" class="text-gray-700 hover:text-blue-600 px-2 py-1.5 rounded hover:bg-gray-50">
                        <i class="fas fa-list mr-2"></i>Meus Conteúdos
                    </a>
                    <hr class="border-gray-100">
                    <span class="text-gray-500 px-2 text-sm"><i class="fas fa-user mr-2"></i>{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 px-2 py-1.5 rounded hover:bg-red-50 w-full text-left">
                            <i class="fas fa-sign-out-alt mr-2"></i>Sair
                        </button>
                    </form>
                </div>
            @else
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 px-2 py-1.5 rounded hover:bg-gray-50">Login</a>
                    <a href="{{ route('register') }}" class="text-gray-700 hover:text-blue-600 px-2 py-1.5 rounded hover:bg-gray-50">Registrar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
    document.getElementById('navbar-toggle')?.addEventListener('click', function () {
        var menu = document.getElementById('navbar-mobile');
        menu.classList.toggle('hidden');
    });
</script>