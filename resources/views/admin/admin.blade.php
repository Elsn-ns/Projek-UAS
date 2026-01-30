<x-adminlayout>
    <x-slot:title>Data Admin</x-slot>
    
    <div class="p-6">
        <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="grid grid-cols-2 items-center px-6 py-4 border-b border-gray-700">
                <div>
                    <h2 class="text-xl font-bold text-white">Data Admin</h2>
                </div>
                <div class="row-span-2 text-right">
                    <a href="{{ route('dataadmin.create') }}" class="bg-green-600 px-4 py-2 rounded mb-4 inline-block hover:bg-green-700">
                        Tambah Admin
                    </a>
                </div>
                <div>
                <p class="text-gray-400 text-sm mt-1">Total: {{ $admins->total() }} admin</p>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">No. Telepon</th>
                            <th class="px6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Bergabung</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($admins as $admin)
                        <tr class="hover:bg-gray-750 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-gray-400 font-mono">#{{ $admin->id }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-900 rounded-full flex items-center justify-center">
                                        <img src="{{ asset('../images/' . $admin->photo) }}" alt="" class="w-9 h-9 rounded-full object-cover ring-2 ring-white/20">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">{{ $admin->name }}</div>
                                        <div class="text-sm text-gray-400">{{ $admin->username ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-white">{{ $admin->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-300">{{ $admin->noTelp ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-300">
                                    {{ $admin->created_at->format('d M Y') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $admin->created_at->diffForHumans() }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($admin->status == 'active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900 text-green-300">
                                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></span>
                                    Aktif
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-900 text-red-300">
                                    <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-1.5"></span>
                                    Nonaktif
                                </span>
                                @endif
                            </td>
                            <td>
                            <form action="{{ route('dataadmin.destroy', $admin->id) }}" 
                                method="POST" 
                                class="inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin ini?');">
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
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0c-.66 0-1.293.103-1.887.295l-3.113.93a4 4 0 01-2.823 0l-3.113-.93a9 9 0 00-1.887-.295"></path>
                                    </svg>
                                    <h3 class="mt-4 text-lg font-medium text-gray-400">Belum ada admin</h3>
                                    <p class="mt-1 text-gray-500">Data admin akan muncul di sini</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer/Pagination -->
            <div class="px-6 py-4 border-t border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-400">
                        Menampilkan {{ $admins->firstItem() }} - {{ $admins->lastItem() }} dari {{ $admins->total() }} admin
                    </div>
                    <div>
                        {{ $admins->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-adminlayout>