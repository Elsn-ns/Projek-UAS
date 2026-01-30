<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Keranjang;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    // tombol checkout
    public function proses()
    {
        $items = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->back();
        }

        $total = 0;
        foreach ($items as $item) {
            $total += $item->produk->harga * $item->qty;
        }

        $pesanan = Pesanan::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'status' => 'diproses'
        ]);

        foreach ($items as $item) {
            PesananItem::create([
                'pesanan_id' => $pesanan->id,
                'produk_id' => $item->produk_id,
                'qty' => $item->qty,
                'harga' => $item->produk->harga,
            ]);
        }

        Keranjang::where('user_id', auth()->id())->delete();

        return redirect()->route('pesanan.proses');
    }

    // halaman pesanan diproses
    public function index()
    {
        $pesanans = Pesanan::with('items.produk')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get(); // <-- WAJIB get()

        return view('pesanan', compact('pesanans'));
    }

    public function checkout(Request $request)
    {
        // logika simpan pesanan dari keranjang
        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan sedang diproses');
    }

}
