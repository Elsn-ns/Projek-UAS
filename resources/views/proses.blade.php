<x-layout>
    <x-slot:title>Pesanan Diproses</x-slot>

    <div class="bg-gradient-to-b from-slate-900 to-slate-800 min-h-screen text-white">
        <div class="max-w-5xl mx-auto px-6 py-12">

            <h1 class="text-2xl font-bold mb-6">
                Pesanan Sedang Diproses ⏳
            </h1>

            @if($pesanan)
                @php $total = 0; @endphp

                <div class="space-y-4">
                    @foreach ($pesanan->items as $item)
                        @php
                            $subtotal = $item->harga * $item->qty;
                            $total += $subtotal;
                        @endphp

                        <div class="flex flex-col md:flex-row justify-between bg-slate-800 p-4 rounded-xl gap-4">

                            {{-- Nama Produk --}}
                            <div class="flex-1">
                                <h3 class="font-semibold text-lg">
                                    {{ $item->produk->title }}
                                </h3>
                                <p class="text-slate-400 text-sm">
                                    {{ $item->qty }} x Rp {{ number_format($item->harga,0,',','.') }}
                                </p>
                            </div>

                            {{-- Subtotal --}}
                            <div class="font-bold text-blue-400">
                                Rp {{ number_format($subtotal,0,',','.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Total --}}
                <div class="mt-8 flex justify-between bg-slate-900 p-6 rounded-xl">
                    <span class="text-lg font-semibold">Total</span>
                    <span class="text-2xl font-bold text-green-400">
                        Rp {{ number_format($total,0,',','.') }}
                    </span>
                </div>

                <div class="mt-4 text-right text-yellow-400 font-semibold">
                    Status: DIPROSES
                </div>

            @else
                <p class="text-slate-400">
                    Belum ada pesanan yang sedang diproses.
                </p>
            @endif

        </div>
    </div>
</x-layout>
