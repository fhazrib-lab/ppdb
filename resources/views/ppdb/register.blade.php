<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir - SMP IT NURUL HUDA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .bg-navy { background-color: #0B1C3F; }
        .text-navy { color: #0B1C3F; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-8">
            <img src="{{ asset('images/logo-kuning.png') }}" alt="Logo Sekolah" class="mx-auto h-24 w-24 object-contain bg-white rounded-full shadow-md mb-4 p-1">
            <h1 class="text-3xl font-extrabold text-navy">SMP IT NURUL HUDA</h1>
            <p class="text-gray-600">Formulir Pendaftaran Siswa Baru</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-xl border-t-8" style="border-color: #0B1C3F;">
            <div class="mb-6">
                <a href="/" class="text-navy hover:underline font-medium flex items-center">
                    ← Kembali ke Beranda
                </a>
            </div>
            
            @if ($errors->any())
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 border border-red-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ppdb.store') }}" method="POST" class="space-y-5" id="registerForm">
                @csrf
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F] transition" placeholder="Sesuai Ijazah/Akta" value="{{ old('nama_lengkap') }}" required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">NISN</label>
                        <input type="number" name="nisn" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F] transition" placeholder="10 Digit NISN" value="{{ old('nisn') }}" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F] transition" placeholder="Asal SD/MI" value="{{ old('asal_sekolah') }}" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F] bg-white transition" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nomor HP/WA (Aktif)</label>
                        <input type="text" name="nomor_hp" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F] transition" placeholder="Contoh: 08123456789" value="{{ old('nomor_hp') }}" required>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F] transition" placeholder="Jalan, RT/RW, Desa, Kecamatan">{{ old('alamat') }}</textarea>
                </div>
                
                <div class="pt-6">
                    <button type="button" onclick="confirmSubmit()" class="w-full bg-navy text-white text-lg font-bold py-4 rounded-xl hover:bg-opacity-90 transition shadow-lg">Kirim Pendaftaran</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function confirmSubmit() {
            const form = document.getElementById('registerForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Pendaftaran',
                text: "Apakah data yang kamu masukkan sudah benar?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0B1C3F',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Sudah Benar!',
                cancelButtonText: 'Cek Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        }
    </script>
</body>
</html>
