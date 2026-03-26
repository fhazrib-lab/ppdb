@extends('layouts.public')

@section('title', 'Profil Sekolah')

@section('content')
<div class="py-24 bg-white dark:bg-gray-800 min-h-[60vh] flex items-center transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center w-full">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-navy dark:text-white mb-6">Profil SMP IT NURUL HUDA</h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto mb-16 leading-relaxed">
            Halaman ini sedang dalam tahap pengembangan (Under Construction). Konten Sejarah, Visi, Misi, dan Fasilitas akan segera tayang setelah ditambahkan melalui sistem CMS!
        </p>
        <div class="flex justify-center">
            <div class="rounded-full bg-yellow-100 p-8 dark:bg-yellow-900/30">
                <svg class="w-32 h-32 text-yellow-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
@endsection
