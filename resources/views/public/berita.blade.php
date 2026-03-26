@extends('layouts.public')

@section('title', 'Berita & Pengumuman')

@section('content')
<div class="py-24 bg-white dark:bg-gray-800 min-h-[60vh] flex items-center transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center w-full">
        <div class="inline-block bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-100 font-bold px-4 py-1.5 rounded-full text-xs uppercase tracking-widest mb-6">Informasi</div>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-navy dark:text-white mb-6">Berita & Pengumuman</h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto mb-16 leading-relaxed">
            Halaman index berita penuh sedang dibangun. Nantinya semua post artikel dari admin akan dideretkan dengan sistem paginasi di sini!
        </p>
        <div class="flex justify-center">
            <div class="rounded-full bg-blue-50 p-8 dark:bg-blue-900/30">
                <svg class="w-32 h-32 text-blue-400 dark:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
@endsection
