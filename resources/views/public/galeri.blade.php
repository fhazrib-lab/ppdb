@extends('layouts.public')

@section('title', 'Galeri Sekolah')

@section('content')
<div class="py-24 bg-white dark:bg-gray-800 min-h-[60vh] flex items-center transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center w-full">
        <div class="inline-block bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-100 font-bold px-4 py-1.5 rounded-full text-xs uppercase tracking-widest mb-6">Dokumentasi</div>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-navy dark:text-white mb-6">Galeri Kegiatan</h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto mb-16 leading-relaxed">
            Halaman ini akan menampilkan grid foto-foto kegiatan sekolah yang diunggah oleh Admin melalui sistem CMS secara dinamis.
        </p>
        <div class="flex justify-center">
            <div class="rounded-full bg-green-50 p-8 dark:bg-green-900/30">
                <svg class="w-32 h-32 text-green-400 dark:text-green-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
@endsection
