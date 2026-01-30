<x-adminlayout>
    <x-slot:title>Manajemen Produk</x-slot>

    <div class="max-w-6xl mx-auto p-6 text-white">

        <a href="{{ route('admin.produk.create') }}" class="bg-green-600 px-4 py-2 rounded mb-4 inline-block hover:bg-green-700">
            Tambah Produk
        </a>

        <table class="min-w-full bg-gray-800 border border-gray-700 rounded overflow-hidden">
            <thead>
                <tr class="bg-gray-900">
                    <th class="px-4 py-2 text-left">Gambar</th>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Harga</th>
                    <th class="px-4 py-2 text-left">Kategori</th>
                    <th class="px-4 py-2 text-left">Deskripsi</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $p)
                <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                    <!-- Gambar -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            // Handle gambar sebagai array atau string
                            $gambarArray = is_array($p->gambar) ? $p->gambar : json_decode($p->gambar, true);
                            
                            // Jika tidak array, anggap sebagai string tunggal
                            if (!is_array($gambarArray)) {
                                $gambarArray = [$p->gambar];
                            }
                            
                            // Ambil gambar pertama untuk thumbnail
                            $thumbnail = !empty($gambarArray[0]) ? $gambarArray[0] : 'default.jpg';
                        @endphp
                        
                        <div class="flex items-center">
                            <img src="{{ Storage::url('produk/' . $thumbnail) }}" 
                                 alt="{{ $p->title }}" 
                                 class="h-10 w-10 object-cover rounded">
                                 
                            @if(count($gambarArray) > 1)
                            <span class="ml-2 bg-gray-200 text-gray-800 text-xs px-1 rounded">
                                +{{ count($gambarArray) - 1 }}
                            </span>
                            @endif
                        </div>
                    </td>

                    
                    <td class="px-4 py-3">
                        <span class="font-medium text-white">{{ $p->title }}</span>
                    </td>
                    
                    <td class="px-4 py-3">
                        <span class="text-green-400 font-semibold">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </span>
                    </td>
                    
                    <td class="px-4 py-3">
                        <span class="inline-block bg-gray-800 text-gray-300 px-3 py-1 rounded-full text-xs font-medium">
                            {{ $p->kategori }}
                        </span>
                    </td>
                    
                    <td class="px-4 py-3 max-w-xs">
                        <p class="text-gray-400 text-sm line-clamp-2">
                            {{ $p->deskripsi ?? '-' }}
                        </p>
                    </td>
                    
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.produk.edit', $p->id) }}" 
                            class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md text-sm transition duration-200 shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 min-w-[80px]">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit
                            </a>
                            
                            <form action="{{ route('admin.produk.destroy', $p->id) }}" 
                                method="POST" 
                                class="inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-2 rounded-md text-sm transition duration-200 shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50 min-w-[80px]">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-2 text-center text-gray-400">Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-adminlayout>
