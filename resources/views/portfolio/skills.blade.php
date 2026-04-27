@extends('layouts.app')

@section('title', 'Keahlian - Andika Putra Surya')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-600 to-cyan-600 text-white py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Keahlian & Expertise</h1>
        <p class="text-xl text-blue-50">Teknologi dan skill yang saya kuasai</p>
    </div>
</section>

<!-- Skills Section -->
<section class="py-16 md:py-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Specialization -->
        <h2 class="text-3xl md:text-4xl font-bold mb-12 text-gray-900 dark:text-white">Spesialisasi</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            <!-- Card 1 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">🤖 Android Development</h3>
                <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                    <li>✓ Custom ROM Development</li>
                    <li>✓ Kernel Modification</li>
                    <li>✓ System Customization</li>
                    <li>✓ Android Framework Tweaking</li>
                    <li>✓ Device Tree Configuration</li>
                    <li>✓ Build System (AOSP)</li>
                </ul>
            </div>

            <!-- Card 2 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">🔧 OS & Kernel</h3>
                <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                    <li>✓ Linux Kernel Programming</li>
                    <li>✓ Kernel Module Development</li>
                    <li>✓ System Architecture</li>
                    <li>✓ Memory Management</li>
                    <li>✓ Process Management</li>
                    <li>✓ Device Drivers</li>
                </ul>
            </div>

            <!-- Card 3 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">💻 Programming Languages</h3>
                <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                    <li>✓ C / C++</li>
                    <li>✓ Java</li>
                    <li>✓ Python</li>
                    <li>✓ Bash / Shell Scripting</li>
                    <li>✓ Assembly (ARM/x86)</li>
                    <li>✓ XML & JSON</li>
                </ul>
            </div>

            <!-- Card 4 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">🛠️ Tools & Technologies</h3>
                <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                    <li>✓ Git & GitHub</li>
                    <li>✓ ADB (Android Debug Bridge)</li>
                    <li>✓ Fastboot</li>
                    <li>✓ Linux Command Line</li>
                    <li>✓ Android Studio</li>
                    <li>✓ GCC / Clang Compiler</li>
                </ul>
            </div>

            <!-- Card 5 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">📚 Other Skills</h3>
                <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                    <li>✓ System Administration</li>
                    <li>✓ Network Configuration</li>
                    <li>✓ Security & Encryption</li>
                    <li>✓ Performance Optimization</li>
                    <li>✓ Bug Debugging</li>
                    <li>✓ Technical Documentation</li>
                </ul>
            </div>

            <!-- Card 6 -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-blue-400">🎓 Soft Skills</h3>
                <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                    <li>✓ Problem Solving</li>
                    <li>✓ Team Collaboration</li>
                    <li>✓ Technical Communication</li>
                    <li>✓ Project Management</li>
                    <li>✓ Research & Analysis</li>
                    <li>✓ Continuous Learning</li>
                </ul>
            </div>
        </div>

        <!-- Expertise Level Section -->
        <div class="mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-12 text-gray-900 dark:text-white">Tingkat Keahlian</h2>
            
            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg">
                <div class="space-y-8">
                    <!-- Skill 1 -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Custom ROM Development</h4>
                            <span class="text-blue-600 dark:text-blue-400 font-bold">85%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 h-3 rounded-full" style="width: 85%"></div>
                        </div>
                    </div>

                    <!-- Skill 2 -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Kernel Tweaking</h4>
                            <span class="text-blue-600 dark:text-blue-400 font-bold">80%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 h-3 rounded-full" style="width: 80%"></div>
                        </div>
                    </div>

                    <!-- Skill 3 -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">C/C++ Programming</h4>
                            <span class="text-blue-600 dark:text-blue-400 font-bold">80%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 h-3 rounded-full" style="width: 80%"></div>
                        </div>
                    </div>

                    <!-- Skill 4 -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Android Framework</h4>
                            <span class="text-blue-600 dark:text-blue-400 font-bold">78%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 h-3 rounded-full" style="width: 78%"></div>
                        </div>
                    </div>

                    <!-- Skill 5 -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Linux System</h4>
                            <span class="text-blue-600 dark:text-blue-400 font-bold">75%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 h-3 rounded-full" style="width: 75%"></div>
                        </div>
                    </div>

                    <!-- Skill 6 -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Java Programming</h4>
                            <span class="text-blue-600 dark:text-blue-400 font-bold">70%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 h-3 rounded-full" style="width: 70%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Experience Section -->
        <div>
            <h2 class="text-3xl md:text-4xl font-bold mb-12 text-gray-900 dark:text-white">Pengalaman Praktis</h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                    <div class="text-4xl mb-3">🏗️</div>
                    <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Project Development</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Telah mengembangkan dan memodifikasi Custom ROM untuk berbagai device. Pengalaman dalam build system AOSP.
                    </p>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                    <div class="text-4xl mb-3">🔍</div>
                    <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Research & Development</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Active dalam research tentang kernel optimization dan system performance improvement.
                    </p>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl">
                    <div class="text-4xl mb-3">🌐</div>
                    <h4 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Open Source Contribution</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Berkontribusi aktif dalam proyek open-source terkait Android dan Linux.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
