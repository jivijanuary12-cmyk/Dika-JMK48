@extends('layouts.app')

@section('title', 'Beranda - Andika Putra Surya')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-600 to-cyan-600 text-white py-20 md:py-32">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <div class="animate-fade-in-up">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    Halo, Saya Andika Putra Surya 👋
                </h1>
                <p class="text-xl mb-6 text-blue-50">
                    Mahasiswa Informatika yang passionate dalam pengembangan OS dan Android Customization
                </p>
                <div class="flex gap-4 flex-wrap">
                    <a href="{{ route('portfolio.about') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition duration-300 transform hover:scale-105">
                        Pelajari Lebih Lanjut
                    </a>
                    <a href="{{ route('portfolio.contact') }}" class="bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-800 transition duration-300 transform hover:scale-105 border-2 border-white">
                        Hubungi Saya
                    </a>
                </div>
            </div>
            <div class="text-center">
                <div class="w-64 h-64 mx-auto bg-white bg-opacity-20 rounded-full flex items-center justify-center text-8xl animate-bounce">
                    💻
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Highlights Section -->
<section class="py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white">
            Selamat Datang di Portfolio Saya
        </h2>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="text-4xl mb-4">🔧</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">OS Development</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Pengalaman mendalam dalam pengembangan Custom ROM, kernel tweaking, dan system-level customization pada perangkat Android
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="text-4xl mb-4">📚</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Pendidikan</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Mahasiswa aktif di Jurusan Informatika dengan fokus pada Sistem Operasi dan Embedded Systems
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="text-4xl mb-4">🎯</div>
                <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Misi</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Menjadi expert dalam pengembangan sistem operasi dan berkontribusi aktif pada proyek-proyek open-source
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="bg-gray-100 dark:bg-gray-800 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white">
            Mari Berkolaborasi! 🚀
        </h2>
        <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">
            Saya terbuka untuk diskusi tentang teknologi, proyek kolaboratif, atau kesempatan kerja yang menantang
        </p>
        <a href="{{ route('portfolio.contact') }}" class="inline-block bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-8 py-4 rounded-lg font-semibold hover:shadow-lg transition duration-300 transform hover:scale-105">
            Hubungi Saya Sekarang
        </a>
    </div>
</section>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out;
    }
</style>
@endsection
