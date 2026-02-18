<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Buku;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();
        $totalBuku = Buku::count();
        return view('dashboard', compact('totalKategori', 'totalBuku'));
    }
}
