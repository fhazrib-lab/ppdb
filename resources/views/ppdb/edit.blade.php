<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - SMP IT NURUL HUDA</title>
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
            <img src="{{ asset('images/logo-hijau.png') }}" alt="Logo Admin" class="mx-auto h-24 w-24 object-contain bg-white rounded-full shadow-md mb-4 p-1">
            <h1 class="text-3xl font-extrabold text-navy">PANITIA PPDB</h1>
            <p class="text-gray-600">Edit Data Pendaftar: {{ $applicant->nama_lengkap }}</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-xl border-t-8" style="border-color: #eab308;">
            <div class="mb-6">
                <a href="{{ route('ppdb.admin') }}" class="text-gray-600 hover:text-navy hover:underline font-medium flex items-center">
                    ← Kembali ke Dashboard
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

            <form action="{{ route('ppdb.update', $applicant->id) }}" method="POST" class="space-y-5" id="editForm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F]" value="{{ old('nama_lengkap', $applicant->nama_lengkap) }}" required>
                </div>
                <!-- ... grid inputs ... -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">NISN</label>
                        <input type="number" name="nisn" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F]" value="{{ old('nisn', $applicant->nisn) }}" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F]" value="{{ old('asal_sekolah', $applicant->asal_sekolah) }}" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F] bg-white" required>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $applicant->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $applicant->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nomor HP/WA</label>
                        <input type="text" name="nomor_hp" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F]" value="{{ old('nomor_hp', $applicant->nomor_hp) }}" required>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" class="w-full border-2 border-gray-200 p-3 rounded-xl focus:outline-none focus:border-[#0B1C3F]">{{ old('alamat', $applicant->alamat) }}</textarea>
                </div>
                
                <div class="pt-6">
                    <button type="button" onclick="confirmUpdate()" class="w-full bg-yellow-500 text-white text-lg font-bold py-4 rounded-xl hover:bg-yellow-600 transition shadow-md">Simpan Perubahan Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function confirmUpdate() {
            const form = document.getElementById('editForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Apakah kamu yakin ingin mengupdate data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#eab308',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        }
    </script>
</body>
</html>
