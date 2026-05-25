<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laporan Kegiatan Mahasiswa') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="hidden md:flex flex-col w-64 bg-blue-700 text-white shadow-xl">
            <div class="p-6">
                <h1 class="text-xl font-bold tracking-tight">SI-KEGIATAN</h1>
                <p class="text-xs text-blue-200 mt-1">Laporan Kegiatan Mahasiswa</p>
            </div>
            <nav class="flex-1 px-4 space-y-2 mt-4">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600 transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-800' : '' }}">
                    <span class="mr-3">📊</span> Dashboard
                </a>
                <a href="{{ route('kegiatan.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600 transition-colors {{ request()->routeIs('kegiatan.*') ? 'bg-blue-800' : '' }}">
                    <span class="mr-3">📝</span> Data Kegiatan
                </a>
            </nav>
            <div class="p-4 border-t border-blue-600">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold">U</div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">User Admin</p>
                        <p class="text-xs text-blue-300">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-y-auto">
            <!-- Topbar (Mobile) -->
            <header class="md:hidden bg-blue-700 text-white p-4 flex justify-between items-center shadow-md">
                <h1 class="font-bold">SI-KEGIATAN</h1>
                <button id="menu-toggle" class="p-2 rounded-md hover:bg-blue-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </header>

            <div class="p-4 md:p-6 lg:p-8 w-full mx-auto">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-lg flex items-center shadow-sm animate-pulse">
                        <span class="mr-2">✅</span> {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Mobile Menu Backdrop -->
    <div id="mobile-menu" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden md:hidden">
        <div class="w-64 h-full bg-blue-700 text-white shadow-xl flex flex-col">
            <div class="p-6 border-b border-blue-600 flex justify-between items-center">
                <h1 class="font-bold">SI-KEGIATAN</h1>
                <button id="close-menu" class="text-white hover:text-blue-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <nav class="flex-1 px-4 py-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600 transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-800' : '' }}">
                    <span class="mr-3">📊</span> Dashboard
                </a>
                <a href="{{ route('kegiatan.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600 transition-colors {{ request()->routeIs('kegiatan.*') ? 'bg-blue-800' : '' }}">
                    <span class="mr-3">📝</span> Data Kegiatan
                </a>
            </nav>
        </div>
    </div>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const closeMenu = document.getElementById('close-menu');
        const mobileMenu = document.getElementById('mobile-menu');

        menuToggle?.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
        });

        closeMenu?.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });

        mobileMenu?.addEventListener('click', (e) => {
            if (e.target === mobileMenu) mobileMenu.classList.add('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
