<x-adminLayout>
    <x-slot:title>Profil</x-slot:title>
    <div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 
                flex items-center justify-center text-white px-4">

        <div class="w-full max-w-md bg-slate-800/80 backdrop-blur 
                    rounded-2xl shadow-xl p-8">

            {{-- Avatar --}}
            <div class="flex flex-col items-center mb-6">
                <img
                    src="{{ auth()->user()->photo 
                        ? asset('../images/' . auth()->user()->photo) 
                        : asset('default-avatar.png') }}"
                    alt="Foto Profil"
                    class="w-24 h-24 rounded-full object-cover border-4 border-slate-600"
                >

                <h2 class="mt-3 text-xl font-semibold">
                    {{ auth()->user()->username }}
                </h2>

                <span class="text-sm text-slate-400">
                    {{ auth()->user()->email }}
                </span>
            </div>


            {{-- Info --}}
            <div class="space-y-4">

                <div class="flex justify-between items-center 
                            bg-slate-700/50 p-3 rounded-lg">
                    <span class="text-slate-400 text-sm">No Telp</span>
                    <span class="capitalize font-medium">
                        {{ auth()->user()->noTelp }}
                    </span>
                </div>
                <div class="flex justify-between items-center 
                            bg-slate-700/50 p-3 rounded-lg">
                    <span class="text-slate-400 text-sm">Alamat</span>
                    <span class="capitalize font-medium">
                        {{ auth()->user()->alamat }}
                    </span>
                </div>
                <div class="flex justify-between items-center 
                            bg-slate-700/50 p-3 rounded-lg">
                    <span class="text-slate-400 text-sm">Role</span>
                    <span class="capitalize font-medium">
                        {{ auth()->user()->role }}
                    </span>
                </div>

                <div class="flex justify-between items-center 
                            bg-slate-700/50 p-3 rounded-lg">
                    <span class="text-slate-400 text-sm">Status Akun</span>
                    <span class="capitalize font-medium 
                        {{ auth()->user()->status === 'active' ? 'text-green-400' : 'text-red-400' }}">
                        {{ auth()->user()->status }}
                    </span>
                </div>

                <div class="flex justify-between items-center 
                            bg-slate-700/50 p-3 rounded-lg">
                    <span class="text-slate-400 text-sm">Bergabung</span>
                    <span class="text-sm">
                        {{ auth()->user()->created_at->format('d M Y') }}
                    </span>
                </div>
                    <a href="{{ route('admin.profile.edit') }}" 
                    class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md text-sm transition duration-200 shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 min-w-[80px]">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                            Edit
                    </a>               
                </div>

        </div>
    </div>
</x-adminLayout>
