<x-adminlayout>
    <x-slot:title>Tambah Produk</x-slot>

    <div class="max-w-xl mx-auto p-6 bg-gray-800 rounded-lg text-white">
        <h1 class="text-2xl font-bold mb-6">Tambah Produk Baru</h1>

        <!-- Error validation -->
        @if ($errors->any())
            <div class="bg-red-600/20 border border-red-600 p-4 rounded-lg mb-6">
                <p class="font-semibold text-red-400 mb-2">Perbaiki kesalahan berikut:</p>
                <ul class="list-disc list-inside text-red-300">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Nama Produk -->
            <div>
                <label class="block mb-1 text-sm font-medium">Nama Produk</label>
                <input type="text" 
                       name="title" 
                       value="{{ old('title') }}" 
                       class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-blue-500" 
                       required>
            </div>

            <!-- Harga -->
            <div>
                <label class="block mb-1 text-sm font-medium">Harga</label>
                <input type="number" 
                       name="harga" 
                       value="{{ old('harga') }}" 
                       class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-blue-500" 
                       required>
            </div>
            
            <!-- Kategori -->
            <div>
                <label class="block mb-1 text-sm font-medium">Kategori</label>
                <select name="kategori" 
                        class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-blue-500" 
                        required>
                    <option value="">Pilih Kategori</option>
                    <option value="RAM" {{ old('kategori') == 'RAM' ? 'selected' : '' }}>RAM</option>
                    <option value="CPU" {{ old('kategori') == 'CPU' ? 'selected' : '' }}>CPU</option>
                    <option value="Motherboard" {{ old('kategori') == 'Motherboard' ? 'selected' : '' }}>Motherboard</option>
                    <option value="VGA" {{ old('kategori') == 'VGA' ? 'selected' : '' }}>VGA</option>
                    <option value="Laptop" {{ old('kategori') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                </select>
            </div>
            
            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 text-sm font-medium">Deskripsi</label>
                <textarea name="deskripsi" 
                          rows="3"
                          class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-blue-500">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Gambar (Multiple) -->
            <div>
                <label class="block mb-1 text-sm font-medium">Gambar Produk</label>
                <input type="file" 
                       name="gambar[]" 
                       multiple
                       accept="image/*" 
                       class="w-full text-sm text-gray-300 p-1 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-blue-600 file:text-white hover:file:bg-blue-700" 
                       required>
                <p class="text-gray-400 text-xs mt-1">Pilih satu atau beberapa gambar (max 5)</p>
            </div>

            <!-- Tombol -->
            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded text-sm font-medium transition-colors">
                    Simpan Produk
                </button>
                <a href="{{ route('admin.produk') }}" 
                   class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded text-sm font-medium transition-colors">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</x-adminlayout>