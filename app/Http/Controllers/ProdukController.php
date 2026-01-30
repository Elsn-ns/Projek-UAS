<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $produks = Produk::query();

        if ($request->search) {
            $produks->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->kategori) {
            $produks->where('kategori', $request->kategori);
        }

        return view('produks', [
            'title' => 'Produk',
            'produks' => $produks->get()
        ]);
    }

    public function adminIndex()
    {
        $produks = Produk::all();
        return view('admin.produk', compact('produks'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
            'gambar' => 'required',
        ]);

        $gambarPaths = [];

        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $extension = $file->getClientOriginalExtension();
                $imageName = time() . '-' . Str::random(10) . '.' . $extension;
                $path = $file->storeAs('produk', $imageName, 'public');
                $gambarPaths[] = $imageName;
            }
        }

        Produk::create([
            'title' => $request->title,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPaths,
            'thumbnail' => $gambarPaths[0] ?? null,
        ]);

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil ditambahkan');
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk', compact('produk'));
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // Ubah ke array
        ]);

        $produk = Produk::findOrFail($id);
        $gambarPaths = $produk->gambar ?? [];

        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $extension = $file->getClientOriginalExtension();
                $imageName = time() . '-' . Str::random(10) . '.' . $extension;
                $path = $file->storeAs('produk', $imageName, 'public');
                $gambarPaths[] = $imageName;
            }
        }

        $produk->title = $request->title;
        $produk->harga = $request->harga;
        $produk->kategori = $request->kategori;
        $produk->deskripsi = $request->deskripsi;
        $produk->gambar = $gambarPaths;
        $produk->thumbnail = $gambarPaths[0] ?? $produk->thumbnail;
        $produk->save();

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil diupdate');
    }
    
    public function hapusGambar($id, $index)
    {
        $produk = Produk::findOrFail($id);
        $gambar = $produk->gambar;
        
        if (isset($gambar[$index])) {
            Storage::delete('public/produk/' . $gambar[$index]);
            
            array_splice($gambar, $index, 1);
            
            $produk->gambar = $gambar;
            $produk->thumbnail = $gambar[0] ?? null;
            $produk->save();
            
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false], 404);
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        
        $gambarArray = [];
        
        if (isset($produk->gambar)) {
            if (is_array($produk->gambar)) {
                $gambarArray = $produk->gambar;
            } elseif (is_string($produk->gambar)) {
                $decoded = json_decode($produk->gambar, true);
                $gambarArray = is_array($decoded) ? $decoded : [$produk->gambar];
            }
            
            foreach ($gambarArray as $gambar) {
                if ($gambar && Storage::exists('public/produk/' . $gambar)) {
                    Storage::delete('public/produk/' . $gambar);
                }
            }
        }
        
        $produk->delete();
        
        return redirect()->route('admin.produk')->with('success', 'Produk berhasil dihapus');
    }


}


