@extends('layouts.app')

@section('title', 'Tentang Saya - Andika Putra Surya')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-600 to-cyan-600 text-white py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang Saya</h1>
        <p class="text-xl text-blue-50">Kenali lebih dekat perjalanan saya di dunia teknologi</p>
    </div>
</section>

<!-- About Section -->
<section class="py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
            <!-- Image/Avatar -->
            <div class="text-center">
                <div class="w-72 h-72 mx-auto bg-gradient-to-br from-blue-400 to-cyan-400 rounded-2xl flex items-center justify-center text-8xl shadow-xl">
                    <img src="{{ asset('images/Dikantongin.jpeg') }}" alt="Andika Putra Surya" class="w-full h-full object-cover rounded-2xl">
                </div>
            </div>

            <!-- Content -->
            <div>
                <h2 class="text-3xl md:text-4xl font-bold mb-6 text-gray-900 dark:text-white">
                    Andika Putra Surya
                </h2>
                
                <div class="space-y-4 text-gray-600 dark:text-gray-300 mb-8">
                    <p class="text-lg leading-relaxed">
                        Nama saya Andika Putra Surya. Saya adalah mahasiswa Jurusan Informatika dengan passion yang tinggi terhadap pengembangan sistem operasi dan teknologi Android.
                    </p>
                    
                    <p class="text-lg leading-relaxed">
                        Sejak awal kuliah, saya tertarik dengan bagaimana sistem operasi bekerja di balik layar. Ketertarikan ini mendorong saya untuk mempelajari lebih dalam tentang kernel, driver, dan architecture sistem operasi.
                    </p>
                    
                    <p class="text-lg leading-relaxed">
                        Pengalaman saya meliputi pengembangan Custom ROM, kernel tweaking, dan berbagai modifikasi system-level pada perangkat Android. Saya percaya bahwa pemahaman mendalam tentang OS adalah fondasi untuk menjadi developer yang excellent.
                    </p>
                    
                    <p class="text-lg leading-relaxed">
                        Saat ini, saya terus belajar dan berkontribusi dalam komunitas open-source, khususnya proyek-proyek yang berkaitan dengan Android dan sistem operasi Linux.
                    </p>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('portfolio.projects') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        Lihat Portofolio
                    </a>
                    <a href="{{ route('portfolio.contact') }}" class="border-2 border-blue-600 text-blue-600 dark:text-blue-400 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 dark:hover:bg-gray-800 transition">
                        Hubungi Saya
                    </a>
                </div>
            </div>
        </div>

        <!-- Education Section -->
        <div class="mb-16">
            <h3 class="text-3xl font-bold mb-8 text-gray-900 dark:text-white">🎓 Pendidikan</h3>
            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg border-l-4 border-blue-600">
                <h4 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">Jurusan Informatika</h4>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    Mahasiswa aktif dengan fokus pada Sistem Operasi dan Embedded Systems
                </p>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white mb-2">Bidang Minat:</p>
                    <ul class="grid md:grid-cols-2 gap-2 text-gray-600 dark:text-gray-300">
                        <li>✓ Operating System Development</li>
                        <li>✓ Kernel Programming</li>
                        <li>✓ System Architecture</li>
                        <li>✓ Embedded Systems</li>
                        <li>✓ Android Framework</li>
                        <li>✓ Security & Optimization</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Why Choose Me Section -->
        <div>
            <h3 class="text-3xl font-bold mb-8 text-gray-900 dark:text-white">Mengapa Memilih Saya?</h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                    <div class="text-3xl mb-3">✅</div>
                    <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Pengalaman Praktis</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Sudah memiliki pengalaman nyata dalam mengembangkan Custom ROM dan kernel tweaking pada perangkat Android.
                    </p>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                    <div class="text-3xl mb-3">📖</div>
                    <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Pembelajaran Berkelanjutan</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Selalu update dengan teknologi terbaru dan tren dalam pengembangan sistem operasi.
                    </p>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                    <div class="text-3xl mb-3">🤝</div>
                    <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Kolaboratif</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Aktif berkontribusi dalam komunitas open-source dan senang berkolaborasi dengan developer lain.
                    </p>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                    <div class="text-3xl mb-3">💡</div>
                    <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Problem Solver</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Excellent dalam mengidentifikasi dan menyelesaikan masalah kompleks di level sistem.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
