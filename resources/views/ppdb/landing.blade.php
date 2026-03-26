<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB SMP IT NURUL HUDA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
        
        // Cek LocalStorage sebelum render
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
    <style>
        .bg-navy { background-color: #0B1C3F; } /* Navy Blue */
        .text-navy { color: #0B1C3F; }
        .border-navy { border-color: #0B1C3F; }
    </style>
</head>
<body class="bg-[#f8fafc] dark:bg-gray-900 text-gray-800 dark:text-gray-100 font-sans antialiased overflow-x-hidden transition-colors duration-300">
    
    <!-- Navbar -->
    <nav class="bg-navy dark:bg-gray-950 text-white shadow-lg sticky top-0 z-50 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('images/logo-kuning.png') }}" alt="Logo SMP IT" class="h-12 w-12 object-contain bg-white rounded-full p-1 shadow-md">
                    <span class="font-bold text-lg sm:text-2xl tracking-wide uppercase">SMP IT NURUL HUDA</span>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Tombol Toggle Dark Mode -->
                    <button onclick="toggleDarkMode()" id="theme-toggle" class="p-2.5 rounded-full bg-white/20 hover:bg-white/30 text-white transition-colors focus:outline-none">
                        <svg id="theme-toggle-dark-icon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    </button>

                    <!-- Tombol Login Admin -->
                    <a href="{{ route('ppdb.admin') }}" class="bg-yellow-500 hover:bg-yellow-600 dark:bg-yellow-600 dark:hover:bg-yellow-500 text-white text-sm sm:text-base font-bold py-2.5 px-6 rounded-full shadow-lg transition whitespace-nowrap border-2 border-yellow-400 dark:border-yellow-500 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Login Admin
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between min-h-[calc(100vh-5rem)] py-12 md:py-8">
        
        <!-- Sisi Kiri: Teks -->
        <div class="w-full md:w-1/2 flex flex-col justify-center order-2 md:order-1 mt-12 md:mt-0 md:pr-12 relative z-10">
            <div class="inline-block bg-blue-100 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 text-blue-800 dark:text-blue-100 font-bold px-5 py-2 rounded-full text-xs sm:text-sm uppercase tracking-widest mb-6 w-max shadow-sm transition-colors">
                Penerimaan Peserta Didik Baru
            </div>
            
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-[#0B1C3F] dark:text-gray-100 leading-tight mb-6 transition-colors">
                Mencetak Generasi <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-500 dark:from-blue-400 dark:to-cyan-300 mt-2 block">Qur'ani & Berprestasi</span>
            </h1>
            
            <p class="text-gray-600 dark:text-gray-400 text-base sm:text-xl mb-10 leading-relaxed max-w-lg transition-colors">
                Tahun Ajaran 2026/2027 telah dibuka! Mari bergabung bersama SMP IT NURUL HUDA untuk pendidikan karakter islami dan akademik yang unggul.
            </p>
            
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('ppdb.register') }}" class="bg-[#0B1C3F] dark:bg-blue-600 text-white text-center font-bold py-4 px-8 rounded-full hover:bg-opacity-90 dark:hover:bg-blue-500 transition shadow-xl transform hover:-translate-y-1 text-lg flex items-center justify-center">
                    <span>Daftar Sekarang</span>
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <a href="{{ route('home') }}" class="bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-center font-bold py-4 px-8 rounded-full hover:border-[#0B1C3F] dark:hover:border-blue-400 hover:text-[#0B1C3F] dark:hover:text-blue-400 transition shadow-md flex items-center justify-center">
                    Website Resmi
                </a>
            </div>
        </div>
        
        <!-- Sisi Kanan: Foto Poster -->
        <div class="w-full md:w-1/2 flex justify-center md:justify-end order-1 md:order-2">
            <div class="relative w-full max-w-sm sm:max-w-md xl:max-w-lg">
                <div class="absolute inset-0 bg-yellow-400 dark:bg-yellow-600 rounded-3xl transform translate-x-3 translate-y-3 sm:translate-x-6 sm:translate-y-6 -z-10 opacity-80 dark:opacity-60 transition-colors"></div>
                <div class="absolute inset-0 bg-[#0B1C3F] dark:bg-gray-800 rounded-3xl transform -translate-x-2 -translate-y-2 sm:-translate-x-4 sm:-translate-y-4 -z-10 opacity-20 dark:opacity-40 transition-colors"></div>
                <img src="{{ asset('images/school.jpg') }}" alt="Poster PPDB SMP IT NURUL HUDA" class="w-full h-auto object-contain rounded-2xl shadow-2xl border-4 border-white dark:border-gray-800 transition-transform hover:scale-[1.02]">
            </div>
        </div>

    </div>

    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        // Set Icon on load
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        function toggleDarkMode() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }
    </script>
</body>
</html>
