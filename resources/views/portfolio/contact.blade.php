@extends('layouts.app')

@section('title', 'Kontak - Andika Putra Surya')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-600 to-cyan-600 text-white py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Hubungi Saya</h1>
        <p class="text-xl text-blue-50">Mari terhubung dan diskusi peluang kolaborasi</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 mb-16">
            <!-- Contact Info -->
            <div>
                <h2 class="text-3xl font-bold mb-8 text-gray-900 dark:text-white">Informasi Kontak</h2>
                
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg mb-6">
                    <h3 class="text-xl font-bold mb-3 text-blue-600 dark:text-blue-400">📧 Email</h3>
                    <a href="mailto:andika.putra.surya@example.com" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">
                        andika.putra.surya@example.com
                    </a>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg mb-6">
                    <h3 class="text-xl font-bold mb-3 text-blue-600 dark:text-blue-400">📱 Telepon</h3>
                    <a href="tel:+62812345678" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">
                        +62 812-345-6789
                    </a>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg mb-6">
                    <h3 class="text-xl font-bold mb-3 text-blue-600 dark:text-blue-400">📍 Lokasi</h3>
                    <p class="text-gray-600 dark:text-gray-300">Indonesia</p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">🔗 Media Sosial</h3>
                    <div class="flex gap-4">
                        <a href="https://github.com" target="_blank" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">GitHub</a>
                        <a href="https://linkedin.com" target="_blank" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">LinkedIn</a>
                        <a href="https://instagram.com" target="_blank" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">Instagram</a>
                        <a href="https://twitter.com" target="_blank" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">Twitter</a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <h2 class="text-3xl font-bold mb-8 text-gray-900 dark:text-white">Kirim Pesan</h2>
                
                <form action="#" method="POST" class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg space-y-6">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Nama Anda</label>
                        <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Email</label>
                        <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Subjek</label>
                        <input type="text" id="subject" name="subject" placeholder="Masukkan subjek pesan" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Pesan</label>
                        <textarea id="message" name="message" rows="5" placeholder="Tulis pesan Anda di sini..." required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold py-3 rounded-lg hover:shadow-lg transition duration-300 transform hover:scale-105">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>

        <!-- Opportunities Section -->
        <h2 class="text-3xl md:text-4xl font-bold mb-12 text-gray-900 dark:text-white">Kerjasama & Peluang</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">💼</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Kesempatan Kerja</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Terbuka untuk kesempatan kerja sebagai freelancer, internship, atau full-time position di bidang OS development.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">🤝</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Kolaborasi Proyek</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Interested untuk berkolaborasi dalam proyek menarik baik open-source atau commercial projects.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">📚</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Konsultasi & Training</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Siap memberikan konsultasi teknis dan training tentang OS development dan Android customization.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">🔗</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Networking</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Senang berinteraksi dan networking dengan developer lain, menukar ide, dan membangun community.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">🎯</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Mentorship</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Available untuk menjadi mentor atau mentee dalam developer community. Berbagi pengalaman dan belajar bersama.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">✍️</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Kontribusi Content</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Interested untuk menulis artikel, tutorial, atau technical documentation tentang OS development.
                </p>
            </div>
        </div>

        <!-- Response Time Section -->
        <div class="bg-gradient-to-br from-blue-600 to-cyan-600 text-white p-8 md:p-12 rounded-xl text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Mari Terhubung! 🚀</h2>
            <p class="text-xl mb-8 text-blue-50">
                Saya akan merespon email Anda dalam waktu 24 jam. Jangan ragu untuk menghubungi saya untuk diskusi, pertanyaan, atau peluang kolaborasi!
            </p>
            <a href="#contact-form" class="inline-block bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-blue-50 transition duration-300 transform hover:scale-105">
                Hubungi Sekarang
            </a>
        </div>
    </div>
</section>
@endsection
