<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMP IT NURUL HUDA - @yield('title', 'Website Resmi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <style>
        .bg-navy { background-color: #0B1C3F; }
        .text-navy { color: #0B1C3F; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 font-sans transition-colors duration-300 flex flex-col min-h-screen">
    <!-- Top Bar -->
    <div class="bg-yellow-500 text-navy text-xs sm:text-sm py-2 px-4 shadow-sm">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center space-y-1 sm:space-y-0">
            <span class="font-medium tracking-wide">🎓 Selamat Datang di Portal Resmi SMP IT NURUL HUDA</span>
            <div class="flex space-x-4 font-semibold">
                <a href="#" class="hover:text-white transition">📧 info@nurulhuda.sch.id</a>
                <a href="#" class="hover:text-white transition hidden md:inline">📞 (021) 1234567</a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-navy dark:bg-gray-950 text-white shadow-xl sticky top-0 z-50 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <img src="{{ asset('images/logo-kuning.png') }}" alt="Logo SMP IT" class="h-12 w-12 object-contain bg-white rounded-full p-1 shadow-md transition-transform group-hover:scale-105 duration-300">
                    <div class="flex flex-col">
                        <span class="font-bold text-lg sm:text-2xl tracking-wide uppercase leading-tight">SMP IT NURUL HUDA</span>
                        <span class="text-xs text-yellow-400 hidden sm:block">Mencetak Generasi Qur'ani & Berprestasi</span>
                    </div>
                </a>
                
                <!-- Menu Links Desktop -->
                <div class="hidden md:flex items-center text-sm font-medium space-x-2 lg:space-x-6">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-yellow-400 border-b-2 border-yellow-400 pb-1' : 'hover:text-yellow-300 transition hover:border-b-2 hover:border-yellow-300 border-b-2 border-transparent pb-1' }}">Beranda</a>
                    <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'text-yellow-400 border-b-2 border-yellow-400 pb-1' : 'hover:text-yellow-300 transition hover:border-b-2 hover:border-yellow-300 border-b-2 border-transparent pb-1' }}">Profil</a>
                    <a href="{{ route('akademik') }}" class="{{ request()->routeIs('akademik') ? 'text-yellow-400 border-b-2 border-yellow-400 pb-1' : 'hover:text-yellow-300 transition hover:border-b-2 hover:border-yellow-300 border-b-2 border-transparent pb-1' }}">Akademik</a>
                    <a href="{{ route('galeri') }}" class="{{ request()->routeIs('galeri') ? 'text-yellow-400 border-b-2 border-yellow-400 pb-1' : 'hover:text-yellow-300 transition hover:border-b-2 hover:border-yellow-300 border-b-2 border-transparent pb-1' }}">Galeri</a>
                    <a href="{{ route('berita') }}" class="{{ request()->routeIs('berita') ? 'text-yellow-400 border-b-2 border-yellow-400 pb-1' : 'hover:text-yellow-300 transition hover:border-b-2 hover:border-yellow-300 border-b-2 border-transparent pb-1' }}">Berita</a>
                    
                    <!-- CTA PPDB -->
                    <a href="{{ route('ppdb.index') }}" class="ml-2 bg-yellow-500 hover:bg-yellow-600 text-[#0B1C3F] font-bold py-2.5 px-4 lg:px-6 rounded-full shadow-lg transition transform hover:scale-105 flex items-center border border-yellow-400">
                        <svg class="w-4 h-4 mr-1 hidden lg:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        PPDB
                    </a>
                </div>

                <!-- Mobile Menu Toggle Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-white hover:text-yellow-400 focus:outline-none transition p-2">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu Dropdown Panel -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-gray-700/50 mt-2 space-y-2">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md font-medium {{ request()->routeIs('home') ? 'bg-yellow-500 text-navy' : 'text-gray-200 hover:bg-white/10 hover:text-yellow-400' }}">Beranda</a>
                <a href="{{ route('profil') }}" class="block px-3 py-2 rounded-md font-medium {{ request()->routeIs('profil') ? 'bg-yellow-500 text-navy' : 'text-gray-200 hover:bg-white/10 hover:text-yellow-400' }}">Profil</a>
                <a href="{{ route('akademik') }}" class="block px-3 py-2 rounded-md font-medium {{ request()->routeIs('akademik') ? 'bg-yellow-500 text-navy' : 'text-gray-200 hover:bg-white/10 hover:text-yellow-400' }}">Akademik</a>
                <a href="{{ route('galeri') }}" class="block px-3 py-2 rounded-md font-medium {{ request()->routeIs('galeri') ? 'bg-yellow-500 text-navy' : 'text-gray-200 hover:bg-white/10 hover:text-yellow-400' }}">Galeri</a>
                <a href="{{ route('berita') }}" class="block px-3 py-2 rounded-md font-medium {{ request()->routeIs('berita') ? 'bg-yellow-500 text-navy' : 'text-gray-200 hover:bg-white/10 hover:text-yellow-400' }}">Berita</a>
                <a href="{{ route('ppdb.index') }}" class="block mt-4 text-center px-4 py-3 border border-yellow-500 rounded-md font-bold text-yellow-500 hover:bg-yellow-500 hover:text-navy transition shadow-sm">Portal PPDB / Pendaftaran</a>
            </div>
        </div>
    </nav>

    <!-- Script Hamburger Menu -->
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-button');
        const mobileMenuPanel = document.getElementById('mobile-menu');
        if(mobileMenuBtn && mobileMenuPanel) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenuPanel.classList.toggle('hidden');
            });
        }
    </script>

    <!-- Main Content Slot -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-navy dark:bg-gray-950 text-gray-300 pt-20 pb-10 border-t-8 border-yellow-500 transition-colors duration-300 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center space-x-4 mb-8">
                    <img src="{{ asset('images/logo-kuning.png') }}" alt="Logo" class="h-16 w-16 object-contain bg-white rounded-full p-1.5 shadow-md border border-gray-200">
                    <div>
                        <span class="block font-bold text-2xl text-white tracking-widest uppercase">SMP IT NURUL HUDA</span>
                        <span class="block text-yellow-400 text-sm font-medium mt-1">Sekolah Menengah Pertama Islam Terpadu</span>
                    </div>
                </div>
                <p class="mb-8 text-gray-400 leading-relaxed pr-0 md:pr-10 text-lg">Menjadi pusat pendidikan unggulan yang mencetak insan kamil dengan penekanan pada ilmu agama (Diniyah) dan pengetahuan umum berkualitas.</p>
                <div class="flex space-x-4">
                    <a href="#" class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center hover:bg-yellow-500 hover:text-navy hover:-translate-y-1 transition transform text-white shadow-lg">IG</a>
                    <a href="#" class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center hover:bg-yellow-500 hover:text-navy hover:-translate-y-1 transition transform text-white shadow-lg">FB</a>
                    <a href="#" class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center hover:bg-yellow-500 hover:text-navy hover:-translate-y-1 transition transform text-white shadow-lg">YT</a>
                </div>
            </div>
            
            <div>
                <h3 class="text-white font-extrabold text-xl mb-8 border-b-2 border-yellow-500 pb-2 w-max">Tautan Penting</h3>
                <ul class="space-y-4">
                    <li><a href="{{ route('home') }}" class="hover:text-yellow-400 hover:translate-x-2 transition block flex items-center"><span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-3"></span> Beranda Utama</a></li>
                    <li><a href="{{ route('profil') }}" class="hover:text-yellow-400 hover:translate-x-2 transition block flex items-center"><span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-3"></span> Profil Sekolah</a></li>
                    <li><a href="{{ route('ppdb.index') }}" class="hover:text-yellow-400 hover:translate-x-2 transition block font-bold text-yellow-500 flex items-center"><span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-3"></span> Portal PPDB</a></li>
                    <li><a href="{{ route('akademik') }}" class="hover:text-yellow-400 hover:translate-x-2 transition block flex items-center"><span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-3"></span> Direktori Guru</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-yellow-400 hover:translate-x-2 transition block flex items-center opacity-75"><span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-3"></span> Login Admin</a></li>
                </ul>
            </div>
            
            <div>
                <h3 class="text-white font-extrabold text-xl mb-8 border-b-2 border-yellow-500 pb-2 w-max">Informasi Kontak</h3>
                <ul class="space-y-6">
                    <li class="flex items-start">
                        <span class="mr-4 text-2xl mt-1">📍</span> 
                        <span class="leading-relaxed text-gray-400">Jl. Pesantren No. 99, Kecamatan Maju, Provinsi Jawa Barat 12345</span>
                    </li>
                    <li class="flex items-center">
                        <span class="mr-4 text-2xl">📞</span> 
                        <span class="text-lg text-gray-300 font-medium">(021) 1234 5678</span>
                    </li>
                    <li class="flex items-center">
                        <span class="mr-4 text-2xl">✉️</span> 
                        <span class="text-lg text-yellow-400">info@nurulhuda.sch.id</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-gray-800 pt-8 mt-8 flex flex-col md:flex-row justify-between items-center text-sm font-medium text-gray-500">
            <p>&copy; 2026 SMP IT NURUL HUDA. All Rights Reserved.</p>
            <p class="mt-2 md:mt-0">Website Resmi Terpadu & Sistem Akademik.</p>
        </div>
    </footer>
</body>
</html>
