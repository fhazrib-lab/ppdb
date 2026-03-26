@extends('layouts.public')

@section('title', 'Akademik')

@section('content')
<div class="py-24 bg-white dark:bg-gray-800 min-h-[60vh] flex items-center transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center w-full">
        <div class="inline-block bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-100 font-bold px-4 py-1.5 rounded-full text-xs uppercase tracking-widest mb-6">Pendidikan</div>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-navy dark:text-white mb-6">Akademik & Direktori Guru</h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto mb-16 leading-relaxed">
            Halaman ini sedang dalam tahap pengembangan. Nanti daftar guru dan ustadz/ustadzah akan ditampilkan di sini secara dinamis mengambil data dari database kita!
        </p>
        <div class="flex justify-center">
            <div class="rounded-full bg-gray-100 p-8 dark:bg-gray-700">
                <svg class="w-32 h-32 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
@endsection
