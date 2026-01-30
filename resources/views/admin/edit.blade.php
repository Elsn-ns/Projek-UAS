<x-adminlayout>
    <x-slot:title>Edit Produk</x-slot>

    <div class="max-w-2xl mx-auto p-6 bg-gray-800 rounded-lg text-white">
        <h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

        @if ($errors->any())
        <div class="bg-red-900/20 border border-red-700 p-4 rounded mb-6">
            <ul class="list-disc list-inside text-red-300">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 text-sm font-medium">Nama Produk</label>
                <input type="text" 
                       name="title" 
                       value="{{ old('title', $produk->title) }}"
                       class="w-full p-2 rounded bg-gray-700 border border-gray-600"
                       required>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Harga</label>
                <input type="number" 
                       name="harga" 
                       value="{{ old('harga', $produk->harga) }}"
                       class="w-full p-2 rounded bg-gray-700 border border-gray-600"
                       required>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Kategori</label>
                <select name="kategori" class="w-full p-2 rounded bg-gray-700 border border-gray-600" required>
                    <option value="RAM" {{ $produk->kategori == 'RAM' ? 'selected' : '' }}>RAM</option>
                    <option value="CPU" {{ $produk->kategori == 'CPU' ? 'selected' : '' }}>CPU</option>
                    <option value="Motherboard" {{ $produk->kategori == 'Motherboard' ? 'selected' : '' }}>Motherboard</option>
                    <option value="VGA" {{ $produk->kategori == 'VGA' ? 'selected' : '' }}>VGA</option>
                    <option value="Laptop" {{ $produk->kategori == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Deskripsi</label>
                <textarea name="deskripsi" 
                          rows="3"
                          class="w-full p-2 rounded bg-gray-700 border border-gray-600">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>

            <div class="bg-gray-900 p-4 rounded">
                <label class="block mb-2 text-sm font-medium">Gambar Saat Ini</label>
                @php
                    $gambarArray = [];
                    
                    if (isset($produk->gambar)) {
                        if (is_array($produk->gambar)) {
                            $gambarArray = $produk->gambar;
                        } elseif (is_string($produk->gambar)) {
                            $decoded = json_decode($produk->gambar, true);
                            $gambarArray = is_array($decoded) ? $decoded : [$produk->gambar];
                        }
                    }
                @endphp
                
                @if(count($gambarArray) > 0)
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($gambarArray as $index => $gambar)
                        <div class="border border-gray-700 rounded p-1">
                            <img src="{{ asset('storage/produk/' . $gambar) }}" 
                                 alt="Gambar {{ $index + 1 }}"
                                 class="w-full h-full object-cover rounded">
                            <p class="text-xs text-gray-400 mt-1 text-center">Gambar {{ $index + 1 }}</p>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">Tidak ada gambar</p>
                @endif
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Simpan
                </button>
                <a href="{{ route('admin.produk') }}" class="px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-adminlayout>