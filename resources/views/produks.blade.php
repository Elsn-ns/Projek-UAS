<x-layout>
    <x-slot:title>{{$title}}</x-slot>
    <div class="bg-gradient-to-b from-slate-900 to-slate-800 min-h-screen text-white">


        {{-- Filter & Search --}}
        <section class="max-w-7xl mx-auto px-6 mb-8">
            <form method="GET" action="{{ route('produks.index') }}"
                class="flex flex-col md:flex-row gap-4">

                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari produk..."
                    class="w-full md:w-1/3 px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 focus:outline-none">

                <select name="kategori"
                    class="w-full md:w-1/4 px-4 py-2 rounded-lg bg-slate-800 border border-slate-700">
                    <option value="">Semua Kategori</option>
                    <option value="RAM" {{ request('kategori') == 'RAM' ? 'selected' : '' }}>RAM</option>
                    <option value="CPU" {{ request('kategori') == 'CPU' ? 'selected' : '' }}>CPU</option>
                    <option value="Motherboard" {{ request('kategori') == 'Motherboard' ? 'selected' : '' }}>Motherboard</option>
                    <option value="VGA" {{ request('kategori') == 'VGA' ? 'selected' : '' }}>VGA</option>
                    <option value="Laptop" {{ request('kategori') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                </select>

                <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition-colors duration-200">
                    Cari
                </button>
            </form>
        </section>


        {{-- Daftar Produk --}}
        <section class="max-w-7xl mx-auto px-6 pb-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                @foreach ($produks as $produk)
                @php
                    // Ambil array gambar dari model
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
                
                <div class="group bg-slate-800 rounded-xl shadow hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    
                    {{-- Bagian Gambar --}}
                    <div class="h-65 bg-slate-700 rounded-t-xl overflow-hidden relative">
                        
                        @if($gambarCount === 0)
                            {{-- No Image --}}
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-600 to-slate-800">
                                <div class="text-center">
                                    <div class="text-4xl mb-2">📷</div>
                                    <p class="text-slate-400 text-sm">No Image</p>
                                </div>
                            </div>
                        
                        @elseif($gambarCount === 1)
                            {{-- Single Image --}}
                            <img src="{{ asset('storage/produk/' . $gambarArray[0]) }}" 
                                 alt="{{ $produk->title }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        
                        @elseif($gambarCount === 2)
                            {{-- Dua Gambar: Hover Effect --}}
                            <div class="relative w-full h-full">
                                <!-- Gambar 1 -->
                                <div class="absolute inset-0 w-full h-full">
                                    <img src="{{ asset('storage/produk/' . $gambarArray[0]) }}" 
                                         alt="{{ $produk->title }} - 1"
                                         class="w-full h-full object-cover opacity-100 group-hover:opacity-0 transition-opacity duration-500">
                                </div>
                                
                                <!-- Gambar 2 (Muncul saat hover) -->
                                <div class="absolute inset-0 w-full h-full">
                                    <img src="{{ asset('storage/produk/' . $gambarArray[1]) }}" 
                                         alt="{{ $produk->title }} - 2"
                                         class="w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                </div>
                                
                                <!-- Indicator -->
                                <div class="absolute top-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-lg">
                                    <span class="inline group-hover:hidden">1</span>
                                    <span class="hidden group-hover:inline">2</span>/2
                                </div>
                                
                            </div>
                        @endif
                        
                        <!-- Status Stok -->
                        <div class="absolute top-3 left-3">
                            <span class="bg-green-600/90 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                                Tersedia
                            </span>
                        </div>
                    </div>

                    {{-- Info Produk --}}
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1 truncate" title="{{ $produk->title }}">
                            {{ $produk->title }}
                        </h3>
                        
                        <p class="text-slate-400 text-sm mb-3 line-clamp-2" title="{{ $produk->deskripsi }}">
                            {{ $produk->deskripsi }}
                        </p>
                        
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-blue-400 font-bold text-lg">
                                {{ $produk->harga_formatted ?? 'Rp ' . number_format($produk->harga, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <div class="flex gap-2">
                            <a href="{{ route('produks.show', $produk->id) }}"
                               class="flex-1 text-center bg-slate-700 hover:bg-slate-600 py-2 rounded-lg text-sm transition-colors duration-200">
                                Detail
                            </a>
                            
                            <form action="{{ route('keranjang.store') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                                <input type="hidden" name="qty" value="1">
                                
                                <button type="submit"
                                        class="w-full bg-blue-600 hover:bg-blue-700 py-2 rounded-lg text-sm transition-colors duration-200">
                                    + Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
            
            {{-- Empty State --}}
            @if($produks->isEmpty())
            <div class="text-center py-16">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-700 mb-4">
                    <span class="text-3xl">🔍</span>
                </div>
                <h3 class="text-xl font-semibold mb-2">Produk tidak ditemukan</h3>
                <p class="text-slate-400 mb-4">Coba gunakan kata kunci atau kategori yang berbeda</p>
                <a href="{{ route('produks.index') }}" 
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <span>🔄</span>
                    <span>Reset Pencarian</span>
                </a>
            </div>
            @endif
        </section>

    </div>
</x-layout>