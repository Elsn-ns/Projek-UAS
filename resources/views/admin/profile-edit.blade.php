<x-adminLayout>
    <x-slot:title>Edit Profil</x-slot:title>

    <div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 flex items-center justify-center text-white px-4">

        <div class="w-full max-w-md bg-slate-800/80 backdrop-blur rounded-2xl shadow-xl p-8">

            <h2 class="text-2xl font-bold mb-6 text-center">
                Edit Profil
            </h2>

            {{-- Alert --}}
            @if(session('success'))
                <div class="bg-green-600/20 text-green-400 p-3 rounded-lg mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-600/20 text-red-400 p-3 rounded-lg mb-4 text-sm">
                    <ul class="list-disc ml-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" 
                enctype="multipart/form-data" class="space-y-4">

                @csrf

                {{-- Foto Profil --}}
                <div class="flex flex-col items-center mb-6">
                    <img id="preview"
                        src="{{ $user->photo ? asset('../images/'.$user->photo) : asset('default-avatar.png') }}"
                        class="w-24 h-24 rounded-full object-cover border-4 border-slate-600">

                    <label class="mt-3 cursor-pointer text-sm text-blue-400 hover:underline">
                        Ganti Foto Profil
                        <input type="file" name="photo" class="hidden"
                            onchange="previewImage(event)">
                    </label>
                </div>

                {{-- Username --}}
                <div>
                    <label class="text-sm text-slate-400">Username</label>
                    <input type="text" name="username"
                        value="{{ $user->username }}"
                        class="w-full mt-1 px-4 py-2 rounded-lg bg-slate-700 focus:outline-none focus:ring focus:ring-blue-500">
                </div>

                {{--noTelpon--}}
                <div>
                    <label class="text-sm text-slate-400">No Telp</label>
                    <input type="text" name="noTelp"
                        value="{{ $user->noTelp }}"
                        class="w-full mt-1 px-4 py-2 rounded-lg bg-slate-700 focus:outline-none focus:ring focus:ring-blue-500">
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="text-sm text-slate-400">Alamat</label>
                    <input type="text" name="alamat"
                        value="{{ $user->alamat }}"
                        class="w-full mt-1 px-4 py-2 rounded-lg bg-slate-700 focus:outline-none focus:ring focus:ring-blue-500">
                </div>

                {{-- Email --}}
                <div>
                    <label class="text-sm text-slate-400">Email</label>
                    <input type="email" name="email"
                        value="{{ $user->email }}"
                        class="w-full mt-1 px-4 py-2 rounded-lg bg-slate-700 focus:outline-none focus:ring focus:ring-blue-500">
                </div>

                {{-- Password --}}
                <div>
                    <label class="text-sm text-slate-400">
                        Password Baru <span class="text-xs">(opsional)</span>
                    </label>
                    <input type="password" name="password"
                        placeholder="Kosongkan jika tidak diubah"
                        class="w-full mt-1 px-4 py-2 rounded-lg bg-slate-700 focus:outline-none focus:ring focus:ring-blue-500">
                </div>

                {{-- Button --}}
                <div class="flex gap-3 pt-4">
                    <a href="/profile"
                    class="w-1/2 text-center py-2 rounded-lg bg-slate-600 hover:bg-slate-500">
                        Batal
                    </a>

                    <button type="submit" class="w-1/2 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 font-semibold">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-adminLayout>


<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
