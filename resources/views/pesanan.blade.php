<x-layout>
    <x-slot:title>Pesanan Saya</x-slot>

    <div class="bg-gradient-to-b from-slate-900 to-slate-800 min-h-screen text-white">
        <div class="max-w-5xl mx-auto px-6 py-12">

            <h1 class="text-2xl font-bold mb-6">Pesanan Saya</h1>

            @if($pesanans->count())
                <div class="space-y-6">

                    @foreach($pesanans as $pesanan)
                        @php $total = 0; @endphp

                        <div class="bg-slate-800 rounded-xl p-6">
                            <div class="flex justify-between mb-4">
                                <span class="text-sm text-slate-400">
                                    Kode Pesanan: <b>{{ $pesanan->kode_pesanan }}</b>
                                </span>
                                <span class="text-yellow-400 font-semibold">
                                    {{ ucfirst($pesanan->status) }}
                                </span>
                            </div>

                            <div class="space-y-3">
                                @foreach($pesanan->items as $item)
                                    @php
                                        $subtotal = $item->harga * $item->qty;
                                        $total += $subtotal;
                                    @endphp

                                    <div class="flex justify-between items-center border-b border-slate-700 pb-2">
                                        <div>
                                            <p class="font-semibold">{{ $item->produk->title }}</p>
                                            <p class="text-sm text-slate-400">
                                                {{ $item->qty }} x Rp {{ number_format($item->harga,0,',','.') }}
                                            </p>
                                        </div>

                                        <span class="text-blue-400 font-semibold">
                                            Rp {{ number_format($subtotal,0,',','.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex justify-between mt-4 pt-4 border-t border-slate-700">
                                <span class="font-semibold">Total</span>
                                <span class="text-green-400 font-bold text-lg">
                                    Rp {{ number_format($total,0,',','.') }}
                                </span>
                            </div>
                        </div>
                    @endforeach

                </div>
            @else
                <div class="text-center text-slate-400 py-20">
                    <p class="text-lg mb-4">Belum ada pesanan 📦</p>
                    <a href="/produks"
                       class="inline-block bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg">
                        Belanja Sekarang
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-layout>
