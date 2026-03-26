<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMP IT NURUL HUDA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #f8fafc; }
        .bg-navy { background-color: #0B1C3F; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden border-t-8 border-[#0B1C3F]">
        <div class="p-8 sm:p-10">
            <div class="text-center mb-8">
                <!-- Gunakan logo admin (kuning) di halaman login -->
                <img src="{{ asset('images/logo-kuning.png') }}" alt="Logo Pusat" class="mx-auto h-20 w-20 object-contain bg-gray-50 rounded-full p-2 shadow-sm mb-4 border border-gray-100">
                <h2 class="text-2xl font-extrabold text-[#0B1C3F]">Login Admin PPDB</h2>
                <p class="text-gray-500 text-sm mt-2">Masuk untuk mengelola data siswa baru.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm border border-red-200">
                    <span class="font-bold">Akses Ditolak:</span> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email Admin</label>
                    <input type="email" name="email" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F]" value="{{ old('email') }}" placeholder="admin@sekolah.com" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input type="password" name="password" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F]" placeholder="••••••••" required>
                </div>
                
                <div class="pt-2">
                    <button type="submit" class="w-full bg-[#0B1C3F] text-white font-bold py-4 rounded-xl hover:bg-opacity-90 transition shadow-lg text-lg">
                        Mulai Kelola Data ➡️
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center pt-6 border-t border-gray-100">
                <a href="/" class="text-gray-500 hover:text-[#0B1C3F] text-sm font-medium transition">← Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>
</body>
</html>
