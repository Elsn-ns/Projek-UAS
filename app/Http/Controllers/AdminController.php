<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class AdminController extends Controller
{
    public function index()
    {
        $produks = Produk::all(); // ambil data produk
        return view('admin.produk', compact('produks'));
    }
}
