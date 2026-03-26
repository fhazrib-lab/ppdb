@extends('layouts.public')

@section('title', 'Beranda Utama')

@section('content')
    <!-- Hero Banner -->
    <div class="relative bg-[#0B1C3F] dark:bg-gray-950 overflow-hidden transition-colors duration-300">
        <img src="{{ asset('images/school.jpg') }}" alt="Gedung Sekolah" class="absolute inset-0 w-full h-full object-cover opacity-30 dark:opacity-20 mix-blend-overlay">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B1C3F] to-transparent opacity-90 dark:opacity-100"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 flex flex-col items-start justify-center min-h-[75vh]">
            <span class="text-yellow-400 font-bold tracking-widest uppercase mb-4 text-sm sm:text-base drop-shadow-md border border-yellow-400 px-3 py-1 rounded-full w-max">Tahun Ajaran 2026/2027</span>
            <h1 class="text-4xl sm:text-5xl md:text-7xl font-extrabold text-white tracking-tight mb-6 drop-shadow-lg max-w-4xl leading-tight">
                Pendidikan Islami yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-yellow-500">Paripurna.</span>
            </h1>
            <p class="mt-2 text-lg sm:text-2xl text-gray-200 max-w-2xl drop-shadow-md leading-relaxed mb-10">
                Bersama kami mendidik generasi berakhlak mulia, cerdas dalam Iptek, dan teguh dalam Imtaq.
            </p>
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('ppdb.index') }}" class="bg-yellow-500 text-navy px-8 py-4 rounded-full font-bold text-lg hover:bg-yellow-400 transition shadow-xl text-center flex items-center justify-center">
                    Mendaftar PPDB &rarr;
                </a>
                <a href="{{ route('profil') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-navy transition shadow-xl text-center">
                    Jelajahi Profil
                </a>
            </div>
        </div>
    </div>

    <!-- Sambutan Kepala Sekolah -->
    <div class="py-24 bg-white dark:bg-gray-800 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center gap-12 lg:gap-20">
                <div class="w-full md:w-5/12">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-8 border-gray-50 dark:border-gray-700 bg-gray-200 dark:bg-gray-700 aspect-square group">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 dark:text-gray-500 group-hover:scale-105 transition-transform duration-500">
                            <svg class="w-20 h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="font-medium tracking-wide">FOTO KEPALA SEKOLAH</span>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-7/12">
                    <div class="inline-block bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-100 font-bold px-4 py-1.5 rounded-full text-xs uppercase tracking-widest mb-6">Sambutan</div>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-navy dark:text-white mb-6 leading-tight">Mencetak Pemimpin Masa Depan Berkarakter</h2>
                    <div class="prose prose-lg text-gray-600 dark:text-gray-300">
                        <p class="mb-4 text-justify leading-relaxed">Assalamu'alaikum Warahmatullahi Wabarakatuh.</p>
                        <p class="mb-6 text-justify leading-relaxed">Selamat datang di website resmi SMP IT NURUL HUDA. Komitmen kami adalah menyelenggarakan pendidikan berkualitas yang menggabungkan kecerdasan intelektual, emosional, dan spiritual secara terpadu. Kami berharap melalui teknologi informasi ini, para wali murid dapat semakin terhubung dengan segala aktivitas dan perkembangan sekolah.</p>
                        <p class="text-justify font-medium italic text-gray-700 dark:text-gray-300 text-xl border-l-4 border-yellow-500 pl-5 py-2 my-8 bg-gray-50 dark:bg-gray-900 rounded-r-lg">
                            "Membentuk santri yang kuat akidahnya, benar ibadahnya, mulia akhlaknya."
                        </p>
                    </div>
                    <div class="mt-8">
                        <h4 class="font-bold text-2xl text-navy dark:text-blue-300">K.H. Ahmad Fulan, M.Pd</h4>
                        <p class="text-gray-500 dark:text-gray-400 mt-1 uppercase tracking-wide text-sm font-semibold">Kepala Sekolah SMP IT NURUL HUDA</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Berita Terbaru Dinamis -->
    <div class="py-24 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-16">
                <div>
                    <h2 class="text-3xl sm:text-5xl font-extrabold text-navy dark:text-white">Berita & Informasi</h2>
                    <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg">Kabar kegiatan terbaru dan prestasi siswa-siswi kami.</p>
                </div>
                <div class="hidden sm:block">
                    <a href="{{ route('berita') }}" class="text-navy dark:text-blue-300 font-bold hover:text-blue-700 dark:hover:text-blue-200 flex items-center bg-white dark:bg-gray-800 px-6 py-3 rounded-full shadow-sm border border-gray-200 dark:border-gray-700">
                        Lihat Semua Berita <svg class="w-5 h-5 ml-2 border border-current rounded-full p-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                @forelse($latestPosts as $post)
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl hover:shadow-2xl dark:shadow-none dark:border dark:border-gray-700 overflow-hidden flex flex-col transition-all duration-300 transform hover:-translate-y-2">
                        <div class="h-60 bg-gray-200 dark:bg-gray-700 relative overflow-hidden group">
                            @if($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="Thumbnail" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center text-gray-400 dark:text-gray-500">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                </div>
                            @endif
                            <div class="absolute top-4 right-4 bg-yellow-500 text-navy font-bold px-4 py-1.5 rounded-full shadow-lg text-xs uppercase tracking-wide">
                                Informasi
                            </div>
                        </div>
                        <div class="p-8 flex-1 flex flex-col">
                            <span class="text-sm font-semibold text-blue-600 dark:text-blue-400 mb-3 block flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $post->created_at->format('d M Y') }}
                            </span>
                            <h3 class="text-2xl font-bold text-navy dark:text-white mb-4 hover:text-yellow-600 dark:hover:text-yellow-400 transition leading-snug">{{ $post->title }}</h3>
                            <p class="text-gray-600 dark:text-gray-300 line-clamp-3 mb-8 flex-1 leading-relaxed">
                                {{ Str::limit(strip_tags($post->content), 120) }}
                            </p>
                            <a href="#" class="text-navy dark:text-white font-bold hover:text-yellow-600 flex items-center pb-2 border-b-2 border-yellow-500 w-max border-opacity-30 hover:border-opacity-100 transition-all">
                                Baca Selengkapnya <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 lg:col-span-3 text-center text-gray-500 dark:text-gray-400 p-16 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-dashed border-gray-300 dark:border-gray-600">
                        <svg class="w-20 h-20 mx-auto mb-6 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        <p class="text-2xl font-bold text-navy dark:text-white mb-2">Belum ada Berita</p>
                        <p class="text-lg">Kabar dan pengumuman terbaru akan tampil di bagian ini.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-10 lg:hidden flex justify-center">
                <a href="{{ route('berita') }}" class="text-navy dark:text-blue-300 font-bold hover:text-blue-700 dark:hover:text-blue-200 flex items-center border border-navy dark:border-blue-300 px-6 py-2 rounded-full">
                    Lihat Semua Berita
                </a>
            </div>
        </div>
    </div>

    <!-- CTA Final -->
    <div class="bg-yellow-500 text-navy py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center">
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Siap Mengukir Masa Depan Gemilang?</h2>
            <p class="text-lg font-medium mb-8 max-w-2xl">Kuota pendaftaran terbatas! Segera daftarkan putra/putri Anda dan jadilah bagian dari keluarga besar SMP IT NURUL HUDA.</p>
            <a href="{{ route('ppdb.index') }}" class="bg-navy text-white text-lg font-bold py-4 px-10 rounded-full hover:bg-opacity-90 shadow-xl transition transform hover:-translate-y-1">
                Menuju Portal PPDB &rarr;
            </a>
        </div>
    </div>
@endsection
