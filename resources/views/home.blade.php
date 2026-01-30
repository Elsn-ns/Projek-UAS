<x-layout>
    <x-slot:title>{{$title}}</x-slot>
    <div class="bg-gradient-to-b from-slate-900 to-slate-800 text-white min-h-screen">

    {{-- Hero Section --}}
    <section class="max-w-7xl mx-auto px-6 py-20 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">
            Belanja Mudah, Cepat, & Terpercaya
        </h1>
        <p class="text-slate-300 max-w-2xl mx-auto mb-8">
            Temukan berbagai produk pilihan dengan harga terbaik dan kualitas terjamin.
            Semua kebutuhanmu ada di satu tempat.
        </p>
        <div class="flex justify-center gap-4">
            <a href="/produks"
               class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold">
                Lihat Produk
            </a>
            <a href="/keranjang"
               class="bg-slate-700 hover:bg-slate-600 px-6 py-3 rounded-lg font-semibold">
                Keranjang Anda
            </a>
        </div>
    </section>

    
    {{-- Keunggulan --}}
    <section class="bg-slate-900 py-16">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-10">
                Kenapa Pilih Kami?
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center">
                <div class="bg-slate-800 p-6 rounded-xl">
                    <p class="text-3xl mb-2">✅</p>
                    <h4 class="font-semibold">Produk Berkualitas</h4>
                </div>
                <div class="bg-slate-800 p-6 rounded-xl">
                    <p class="text-3xl mb-2">🚚</p>
                    <h4 class="font-semibold">Pengiriman Cepat</h4>
                </div>
                <div class="bg-slate-800 p-6 rounded-xl">
                    <p class="text-3xl mb-2">💳</p>
                    <h4 class="font-semibold">Pembayaran Aman</h4>
                </div>
                <div class="bg-slate-800 p-6 rounded-xl">
                    <p class="text-3xl mb-2">📞</p>
                    <h4 class="font-semibold">Layanan Responsif</h4>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="max-w-7xl mx-auto px-6 py-20 text-center">
        <h2 class="text-3xl font-bold mb-4">
            Siap Mulai Belanja?
        </h2>
        <p class="text-slate-300 mb-8">
            Jelajahi semua produk kami dan temukan yang kamu butuhkan sekarang.
        </p>
        <a href="/produks"
           class="bg-blue-600 hover:bg-blue-700 px-8 py-4 rounded-lg font-semibold">
            Ke Halaman Produk
        </a>
    </section>

    </div>
</x-layout>