<x-loginLayout>
    <x-slot:title>Login</x-slot:title>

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
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-slate-900 to-slate-800 text-white">
        <div class="w-full max-w-md bg-slate-800 rounded-2xl shadow-lg p-8">

            <h1 class="text-2xl font-bold text-center mb-6">Login</h1>


            <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm mb-1">Username</label>
                    <input type="text" name="username" placeholder="Username"
                    class="block w-full mb-3 p-2 rounded bg-slate-700 text-white">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm mb-1">Password</label>
                    <input type="password"
                           name="password"
                           required
                           placeholder="********"
                           class="w-full px-4 py-2 rounded-lg bg-slate-700 border border-slate-600 focus:outline-none focus:ring focus:ring-blue-500">
                </div>

                {{-- Button --}}
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 py-2 rounded-lg font-semibold">
                    Login
                </button>
            </form>

            {{-- Register --}}
            <p class="text-center text-sm text-slate-400 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-400 hover:underline">Daftar</a>
            </p>

        </div>
    </div>
</x-layout>
