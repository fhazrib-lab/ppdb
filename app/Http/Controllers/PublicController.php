<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Menampilkan Halaman Depan Website Resmi
    public function index()
    {
        // Ambil 3 berita terbaru yang diurutkan berdasar tanggal pembuatan terbaru
        $latestPosts = Post::latest()->take(3)->get();
        return view('public.home', compact('latestPosts'));
    }

    public function profil()
    {
        return view('public.profil');
    }

    public function akademik()
    {
        return view('public.akademik');
    }

    public function berita()
    {
        return view('public.berita');
    }

    public function galeri()
    {
        return view('public.galeri');
    }
}
