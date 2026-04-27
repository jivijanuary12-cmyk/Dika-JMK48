<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Andika Putra Surya - Portfolio')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white dark:bg-gray-800 shadow-md">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('portfolio.index') }}" class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent">
                    APS
                </a>
                
                <!-- Menu -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('portfolio.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition @if(Route::currentRouteName() === 'portfolio.index') text-blue-600 dark:text-blue-400 @endif">Beranda</a>
                    <a href="{{ route('portfolio.about') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition @if(Route::currentRouteName() === 'portfolio.about') text-blue-600 dark:text-blue-400 @endif">Tentang Saya</a>
                    <a href="{{ route('portfolio.skills') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition @if(Route::currentRouteName() === 'portfolio.skills') text-blue-600 dark:text-blue-400 @endif">Keahlian</a>
                    <a href="{{ route('portfolio.projects') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition @if(Route::currentRouteName() === 'portfolio.projects') text-blue-600 dark:text-blue-400 @endif">Portofolio</a>
                    <a href="{{ route('portfolio.contact') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition @if(Route::currentRouteName() === 'portfolio.contact') text-blue-600 dark:text-blue-400 @endif">Kontak</a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-700 dark:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2">
                <a href="{{ route('portfolio.index') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Beranda</a>
                <a href="{{ route('portfolio.about') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Tentang Saya</a>
                <a href="{{ route('portfolio.skills') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Keahlian</a>
                <a href="{{ route('portfolio.projects') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Portofolio</a>
                <a href="{{ route('portfolio.contact') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 dark:bg-gray-950 text-white mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Andika Putra Surya</h3>
                    <p class="text-gray-400">Mahasiswa Informatika • OS Developer • Custom ROM Enthusiast</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('portfolio.index') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('portfolio.about') }}" class="hover:text-white transition">Tentang Saya</a></li>
                        <li><a href="{{ route('portfolio.projects') }}" class="hover:text-white transition">Portofolio</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Kontak</h4>
                    <p class="text-gray-400 mb-2">📧 Email: andika@example.com</p>
                    <p class="text-gray-400 mb-2">📱 Telepon: +62 812-345-6789</p>
                    <div class="flex gap-4 mt-4">
                        <a href="#" class="hover:text-blue-400 transition">GitHub</a>
                        <a href="#" class="hover:text-blue-400 transition">LinkedIn</a>
                        <a href="#" class="hover:text-blue-400 transition">Instagram</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2026 Andika Putra Surya. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
