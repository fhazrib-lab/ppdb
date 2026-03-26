<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - SMP IT NURUL HUDA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
        
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
    <style>
        .bg-navy { background-color: #0B1C3F; }
        .text-navy { color: #0B1C3F; }
        .border-navy { border-color: #0B1C3F; }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 min-h-screen transition-colors duration-300">
    <!-- Navbar dengan Logout -->
    <nav class="bg-navy dark:bg-gray-950 text-white shadow-md transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo-hijau.png') }}" alt="Logo Admin" class="h-10 w-10 object-contain bg-white rounded-full p-0.5 shadow-sm">
                    <span class="font-bold tracking-wider text-sm sm:text-base hidden sm:inline-block">PANITIA PPDB SMP IT NURUL HUDA</span>
                </div>
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <!-- Tombol Toggle Dark Mode -->
                    <button onclick="toggleDarkMode()" id="theme-toggle" class="p-2 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors focus:outline-none hidden sm:block">
                        <svg id="theme-toggle-dark-icon" class="w-4 h-4 hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon" class="w-4 h-4 hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    </button>

                    <a href="/" class="border border-white/70 hover:bg-white hover:text-[#0B1C3F] text-white px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium shadow-sm transition flex items-center hidden sm:flex">
                        <svg class="w-4 h-4 mr-1 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        Lihat Website
                    </a>
                    
                    <form action="{{ route('logout') }}" method="POST" class="m-0 flex items-center space-x-2">
                        @csrf
                        <!-- Toggle switcher versi mobile (kecil berjejer dg logout) -->
                        <button type="button" onclick="toggleDarkMode()" class="p-1.5 rounded-lg bg-gray-700 sm:hidden text-white focus:outline-none">
                            <span class="text-sm">🌓</span>
                        </button>
                        
                        <button type="button" onclick="confirmLogout(this)" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium shadow-sm transition flex items-center">
                            Logout <svg class="w-4 h-4 ml-1 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-4 sm:p-8">
        <!-- Banner Foto Ke Dashboard -->
        <div class="mb-6 sm:mb-8 relative rounded-xl sm:rounded-2xl overflow-hidden shadow-lg h-32 sm:h-48 md:h-56 flex items-center justify-center bg-[#0B1C3F] dark:bg-gray-800">
            <img src="{{ asset('images/school.jpg') }}" alt="Gedung Sekolah" class="absolute inset-0 w-full h-full object-cover opacity-40 dark:opacity-20 transition-opacity duration-300">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1C3F] dark:from-gray-900 to-transparent opacity-80 transition-opacity duration-300"></div>
            <div class="relative z-10 text-center px-4 w-full">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mb-1 sm:mb-2 drop-shadow-md">Dashboard Admin PPDB</h2>
                <p class="text-gray-200 text-xs sm:text-sm md:text-base drop-shadow-md hidden sm:block">Sistem Informasi Penerimaan Peserta Didik Baru SMP IT NURUL HUDA.</p>
                <div class="inline-block mt-3 bg-black/40 backdrop-blur-md border border-white/20 text-yellow-300 font-mono px-4 py-1.5 rounded-full text-xs sm:text-sm shadow-sm transition-colors duration-300">
                    <span id="live-clock">🕒 Memuat waktu...</span>
                </div>
            </div>
        </div>

        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        showConfirmButton: false,
                        timer: 2000,
                        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
                        color: document.documentElement.classList.contains('dark') ? '#fff' : '#545454'
                    });
                });
            </script>
        @endif

        <!-- CRUD Tabel -->
        <div class="bg-white dark:bg-gray-800 p-4 sm:p-8 rounded-xl sm:rounded-2xl shadow-md border-t-8 border-navy dark:border-blue-900 transition-colors duration-300">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 space-y-4 sm:space-y-0">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-navy dark:text-blue-300 transition-colors">Data Pendaftar</h2>
                    <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm">Total: {{ $applicants->count() }} Pendaftar</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3 w-full sm:w-auto mt-4 sm:mt-0">
                    <a href="{{ route('ppdb.export') }}" class="w-full sm:w-auto text-center bg-green-600 dark:bg-green-700 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-green-700 dark:hover:bg-green-600 shadow-md transition text-sm sm:text-base flex items-center justify-center border-b-4 border-green-800 dark:border-green-900">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Cetak Excel
                    </a>
                    <a href="{{ route('ppdb.register') }}" class="w-full sm:w-auto text-center bg-[#0B1C3F] dark:bg-blue-600 text-white px-4 py-2.5 rounded-lg font-medium hover:opacity-90 dark:hover:bg-blue-500 shadow-md transition text-sm sm:text-base flex items-center justify-center border-b-4 border-[#06102a] dark:border-blue-800">
                        + Tambah Data
                    </a>
                </div>
            </div>
            
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700 transition-colors duration-300">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-xs sm:text-sm uppercase tracking-wide transition-colors duration-300">
                            <th class="p-3 sm:p-4 border-b dark:border-gray-600 font-semibold">No</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-600 font-semibold">Nama & NISN</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-600 font-semibold">Asal Sekolah</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-600 font-semibold">L/P</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-600 font-semibold">Telepon</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-600 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($applicants as $index => $applicant)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                            <td class="p-3 sm:p-4 text-gray-700 dark:text-gray-300 text-sm">{{ $index + 1 }}</td>
                            <td class="p-3 sm:p-4">
                                <p class="font-bold text-gray-900 dark:text-gray-100 text-sm">{{ $applicant->nama_lengkap }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">NISN: {{ $applicant->nisn }}</p>
                            </td>
                            <td class="p-3 sm:p-4 text-gray-700 dark:text-gray-300 text-sm">{{ $applicant->asal_sekolah }}</td>
                            <td class="p-3 sm:p-4 text-center">
                                <span class="px-2 py-1 {{ $applicant->jenis_kelamin == 'Laki-laki' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200' }} rounded-full text-xs font-bold shadow-sm transition-colors">
                                    {{ $applicant->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}
                                </span>
                            </td>
                            <td class="p-3 sm:p-4">
                                <p class="text-sm text-gray-900 dark:text-gray-200 font-medium">{{ $applicant->nomor_hp }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate w-24 sm:w-32" title="{{ $applicant->alamat }}">{{ $applicant->alamat }}</p>
                            </td>
                            <td class="p-3 sm:p-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <button type="button" onclick="confirmEdit('{{ route('ppdb.edit', $applicant->id) }}')" class="bg-yellow-500 text-white px-3 py-1.5 rounded-md text-xs sm:text-sm hover:bg-yellow-600 transition shadow-sm font-medium">Edit</button>
                                    <form action="{{ route('ppdb.destroy', $applicant->id) }}" method="POST" class="delete-form m-0 p-0 inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete(this)" class="bg-red-500 text-white px-3 py-1.5 rounded-md text-xs sm:text-sm hover:bg-red-600 transition shadow-sm font-medium">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 sm:p-12 text-center text-gray-500 dark:text-gray-400">
                                <span class="block text-4xl sm:text-5xl mb-3">📭</span>
                                <p class="text-sm sm:text-base">Belum ada pendaftar tersimpan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Script Pop Up Konfirmasi & Dark Mode -->
    <script>
        // Dark mode setup
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            if(themeToggleLightIcon) themeToggleLightIcon.classList.remove('hidden');
        } else {
            if(themeToggleDarkIcon) themeToggleDarkIcon.classList.remove('hidden');
        }

        function toggleDarkMode() {
            if(themeToggleDarkIcon) themeToggleDarkIcon.classList.toggle('hidden');
            if(themeToggleLightIcon) themeToggleLightIcon.classList.toggle('hidden');

            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }

        // SweetAlert Config with Dark Mode Awareness
        function getSwalBg() { return document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff'; }
        function getSwalColor() { return document.documentElement.classList.contains('dark') ? '#fff' : '#545454'; }

        function confirmLogout(button) {
            Swal.fire({
                title: 'Keluar dari Sistem?',
                text: "Kamu harus login kembali nantinya.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33', 
                cancelButtonColor: '#6b7280', 
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                background: getSwalBg(),
                color: getSwalColor()
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            })
        }

        function confirmEdit(url) {
            Swal.fire({
                title: 'Edit Data Siswa?',
                text: "Kamu akan masuk ke form halaman edit.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#eab308',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Pindah Halaman',
                cancelButtonText: 'Batal',
                background: getSwalBg(),
                color: getSwalColor()
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            })
        }

        function confirmDelete(button) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Apakah kamu yakin ingin menghapus data siswa ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus Data!',
                cancelButtonText: 'Batal',
                background: getSwalBg(),
                color: getSwalColor()
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            })
        }

        // --- Live Jam Digital ---
        function updateClock() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            const dayName = days[now.getDay()];
            const date = now.getDate();
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();
            
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            const clockEl = document.getElementById('live-clock');
            if(clockEl) {
                clockEl.innerHTML = `🕒 ${dayName}, ${date} ${monthName} ${year} &nbsp;&bull;&nbsp; <b class="tracking-widest">${hours}:${minutes}:${seconds}</b>`;
            }
        }
        setInterval(updateClock, 1000); // Update setiap 1 detik
        updateClock(); // Panggil sekali agar langsung muncul
    </script>
</body>
</html>
