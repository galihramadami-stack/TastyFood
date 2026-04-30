<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil berita terbaru (misal 4 buah)
        $recentNews = News::latest()->take(4)->get();
        
        // Ambil galeri terbaru (misal 6 buah)
        $recentGalleries = Gallery::latest()->take(6)->get();

        return view('home', compact('recentNews', 'recentGalleries'));
    }
}
