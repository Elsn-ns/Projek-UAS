<x-layout>
    <x-slot:title>Detail Produk</x-slot>
    
    <div class="min-h-screen bg-gray-900 text-white">
        <!-- Back Button -->
        <div class="max-w-4xl mx-auto px-4 py-6">
            <a href="{{ route('produks.index') }}" 
               class="inline-flex items-center text-blue-400 hover:text-blue-300">
                ← Kembali
            </a>
        </div>
        
        <!-- Product Detail -->
        <div class="max-w-4xl mx-auto px-4 py-8">
            <div class="bg-gray-800 rounded-xl p-6">
                <!-- Images -->
                <div class="mb-8">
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
                    
                    $gambarCount = count($gambarArray);
                    @endphp
                    
                    @if($gambarCount > 0)
                        <div class="mb-4">
                            <img src="{{ asset('storage/produk/' . $gambarArray[0]) }}" 
                                 alt="{{ $produk->title }}"
                                 class="w-full h-full object-cover rounded-lg">
                        </div>
                        
                        @if($gambarCount > 1)
                        <div class="grid grid-cols-4 gap-2">
                            @foreach($gambarArray as $index => $gambar)
                            <img src="{{ asset('storage/produk/' . $gambar) }}" 
                                 alt="{{ $produk->title }} - {{ $index + 1 }}"
                                 class="w-full h-full object-cover rounded border {{ $index === 0 ? 'border-blue-500' : 'border-gray-700' }}">
                            @endforeach
                        </div>
                        @endif
                    @else
                        <div class="h-96 bg-gray-700 rounded-lg flex items-center justify-center">
                            <p class="text-gray-400">Tidak ada gambar</p>
                        </div>
                    @endif
                </div>
                
                <!-- Info -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="bg-blue-600 text-white text-sm px-3 py-1 rounded">
                            {{ $produk->kategori }}
                        </span>
                        <span class="bg-green-600 text-white text-sm px-3 py-1 rounded">
                            Tersedia
                        </span>
                    </div>
                    
                    <h1 class="text-3xl font-bold">{{ $produk->title }}</h1>
                    
                    <p class="text-2xl font-bold text-blue-400">
                        {{ $produk->harga_formatted }}
                    </p>
                    
                    <div class="bg-gray-700 rounded p-4">
                        <h3 class="font-semibold mb-2">Deskripsi</h3>
                        <p class="text-gray-300">{{ $produk->deskripsi ?: '-' }}</p>
                    </div>
                    
                    <!-- Add to Cart -->
                    <form action="{{ route('keranjang.store') }}" method="POST" class="pt-4">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                        <input type="hidden" name="qty" value="1">
                        
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg">
                            + Tambah ke Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>
