<x-adminlayout>
    <x-slot:title>Tambah Produk</x-slot>

    <div class="max-w-2xl mx-auto p-6 bg-gray-800 rounded shadow-md text-white">
        <h1 class="text-3xl font-bold mb-6 text-center">Tambah Admin Baru</h1>

        <!-- Error validation -->
        @if ($errors->any())
            <div class="bg-red-600 p-4 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dataadmin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="mb-4">
            <label>Username</label>
                <input type="text" name="username" required
                class="w-full mt-1 px-4 py-2 rounded bg-slate-700">
            </div>

            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email" required
                    class="w-full mt-1 px-4 py-2 rounded bg-slate-700">
            </div>

            <div class="mb-4">
                <label>No. Telpon</label>
                <input type="number" name="noTelp" required
                    class="w-full mt-1 px-4 py-2 rounded bg-slate-700">
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" required
                    class="w-full mt-1 px-4 py-2 rounded bg-slate-700">
            </div>

            <div class="mb-4">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full mt-1 px-4 py-2 rounded bg-slate-700">
            </div>

            <button class="w-full bg-blue-600 py-2 rounded-lg hover:bg-blue-700">
                Register
            </button>
        </form>
    </div>
</x-adminlayout>
