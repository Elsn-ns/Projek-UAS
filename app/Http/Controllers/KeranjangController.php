<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        return view('keranjang', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'required|integer|min:1'
        ]);


        $item = Keranjang::where('user_id', auth()->id())
            ->where('produk_id', $request->produk_id)
            ->first();

        if ($item) {
            $item->increment('qty', $request->qty);
        } else {
            Keranjang::create([
                'user_id'   => auth()->id(),
                'produk_id' => $request->produk_id,
                'qty' => $request->qty
            ]);
        }

        return redirect()->route('keranjang.index');
    }


    public function update(Request $request, $id)
    {
        $request->validate(['qty' => 'required|integer|min:1']);

        Keranjang::where('id', $id)
            ->where('user_id', auth()->id())
            ->update(['qty' => $request->qty]);

        return back();
    }

    public function destroy($id)
    {
        Keranjang::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return back();
    }
}