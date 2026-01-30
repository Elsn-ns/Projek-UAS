<x-loginlayout>
    <x-slot:title>Register</x-slot>

<div>
        @if ($errors->any())
        <div class="bg-red-600 p-3 rounded mb-4">
            <ul class="text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

<div class="min-h-screen flex items-center justify-center bg-slate-900">


    <form method="POST" action="{{ route('register.store') }}"
        class="bg-slate-800 p-8 rounded-xl w-full max-w-md text-white">

        @csrf

        <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>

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

        <p class="text-center text-sm mt-4 text-slate-400">
            Sudah punya akun?
            <a href="/login" class="text-blue-400">Login</a>
        </p>
    </form>
</div>

</x-loginlayout>
