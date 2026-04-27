@extends('layouts.app')

@section('title', 'Portofolio - Andika Putra Surya')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-600 to-cyan-600 text-white py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Portofolio Proyek</h1>
        <p class="text-xl text-blue-50">Koleksi proyek dan karya yang telah saya kerjakan</p>
    </div>
</section>

<!-- Projects Section -->
<section class="py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-4xl font-bold mb-12 text-gray-900 dark:text-white">Project Showcase</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            <!-- Project 1 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-br from-blue-400 to-cyan-400 h-40 flex items-center justify-center text-5xl">
                    📱
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Custom ROM Development</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Pengembangan Custom ROM dari AOSP base dengan customization khusus untuk performa dan battery optimization.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm">AOSP</span>
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm">Android</span>
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm">Kernel</span>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-br from-blue-400 to-cyan-400 h-40 flex items-center justify-center text-5xl">
                    ⚙️
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Kernel Tweaking & Optimization</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Modifikasi kernel untuk meningkatkan performa sistem, optimasi CPU scheduler, dan memory management.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-sm">Kernel</span>
                        <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-sm">Linux</span>
                        <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-sm">C</span>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-br from-blue-400 to-cyan-400 h-40 flex items-center justify-center text-5xl">
                    🔧
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">System Framework Modification</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Modifikasi Android Framework untuk menambahkan fitur custom dan meningkatkan user experience.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-3 py-1 rounded-full text-sm">Android</span>
                        <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-3 py-1 rounded-full text-sm">Java</span>
                        <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-3 py-1 rounded-full text-sm">XML</span>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-br from-blue-400 to-cyan-400 h-40 flex items-center justify-center text-5xl">
                    📦
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Device Tree Configuration</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Konfigurasi Device Tree untuk berbagai perangkat Android, memastikan kompatibilitas hardware optimal.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 px-3 py-1 rounded-full text-sm">Device Tree</span>
                        <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 px-3 py-1 rounded-full text-sm">Hardware</span>
                        <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 px-3 py-1 rounded-full text-sm">DTS</span>
                    </div>
                </div>
            </div>

            <!-- Project 5 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-br from-blue-400 to-cyan-400 h-40 flex items-center justify-center text-5xl">
                    🚀
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Performance Benchmark & Analysis</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Melakukan benchmarking dan analisis performa sistem, mengidentifikasi bottleneck, dan optimasi.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 px-3 py-1 rounded-full text-sm">Benchmark</span>
                        <span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 px-3 py-1 rounded-full text-sm">Analysis</span>
                        <span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 px-3 py-1 rounded-full text-sm">Optimization</span>
                    </div>
                </div>
            </div>

            <!-- Project 6 -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-br from-blue-400 to-cyan-400 h-40 flex items-center justify-center text-5xl">
                    🔐
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Security & Encryption</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Implementasi security features dan encryption systems pada level kernel dan framework.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-pink-100 dark:bg-pink-900 text-pink-800 dark:text-pink-200 px-3 py-1 rounded-full text-sm">Security</span>
                        <span class="bg-pink-100 dark:bg-pink-900 text-pink-800 dark:text-pink-200 px-3 py-1 rounded-full text-sm">Encryption</span>
                        <span class="bg-pink-100 dark:bg-pink-900 text-pink-800 dark:text-pink-200 px-3 py-1 rounded-full text-sm">SELinux</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Achievements Section -->
        <h2 class="text-3xl md:text-4xl font-bold mb-12 text-gray-900 dark:text-white">Achievement & Milestone</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">✨</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Successful ROM Release</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Berhasil merilis Custom ROM stabil dengan user base bertambah dan rating 4.8/5.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">🏆</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Performance Improvement</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Berhasil meningkatkan system performa hingga 40% melalui kernel optimization.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">📈</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Community Growth</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Membangun komunitas developer aktif dengan 100+ contributors dari berbagai negara.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">💡</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Innovation Projects</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Mengembangkan innovative features yang belum ada di Android stock.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">🤝</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Open Source Contribution</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Aktif berkontribusi di berbagai project open-source dengan pull request berkualitas.
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                <div class="text-3xl mb-3">📚</div>
                <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Knowledge Sharing</h4>
                <p class="text-gray-600 dark:text-gray-400">
                    Berbagi pengetahuan melalui tutorial, blog posts, dan workshop untuk community.
                </p>
            </div>
        </div>

        <!-- Technical Stack Section -->
        <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg">
            <h2 class="text-3xl md:text-4xl font-bold mb-8 text-gray-900 dark:text-white">Technical Stack</h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h4 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">Operating Systems</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Linux, Android, Ubuntu, Debian, CentOS, custom kernel modifications
                    </p>
                </div>

                <div>
                    <h4 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">Build Systems</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        AOSP Build System, Makefile, Gradle, CMake, Soong
                    </p>
                </div>

                <div>
                    <h4 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">Version Control</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Git, GitHub, Repo (Google's Git wrapper), Gerrit for code review
                    </p>
                </div>

                <div>
                    <h4 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">Development Tools</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Android Studio, VS Code, GDB Debugger, ADB, Fastboot, Linux tools
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
