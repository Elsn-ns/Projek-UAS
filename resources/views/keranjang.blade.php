<x-layout>
    <x-slot:title>Keranjang</x-slot>

    <div class="bg-gradient-to-b from-slate-900 to-slate-800 min-h-screen text-white">
        <div class="max-w-5xl mx-auto px-6 py-12">


            @if($items->count())
                <div class="space-y-4">
                    @php $total = 0; @endphp

                    @foreach ($items as $item)
                        @php
                            $subtotal = $item->produk->harga * $item->qty;
                            $total += $subtotal;
                        @endphp

                        <div class="flex flex-col md:flex-row items-center justify-between bg-slate-800 rounded-xl p-4 gap-4">

                            {{-- Info Produk --}}
                            <div class="flex-1">
                                <h3 class="font-semibold text-lg">
                                    {{ $item->produk->title }}
                                </h3>
                                <p class="text-slate-400 text-sm">
                                    Harga: Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            {{-- Update Qty --}}
                            <form action="{{ route('keranjang.update', $item->id) }}"
                                  method="POST"
                                  class="flex items-center gap-2">
                                @csrf
                                @method('PUT')

                                <input type="number"
                                       name="qty"
                                       value="{{ $item->qty }}"
                                       min="1"
                                       class="w-20 px-2 py-1 rounded bg-slate-700 border border-slate-600 text-center">

                                <button class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded">
                                    Update
                                </button>
                            </form>

                            {{-- Subtotal --}}
                            <div class="font-bold text-blue-400">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </div>

                            {{-- Hapus --}}
                            <form action="{{ route('keranjang.destroy', $item->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="text-red-400 hover:text-red-600">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{-- Total --}}
                <div class="mt-8 flex justify-between items-center bg-slate-900 p-6 rounded-xl">
                    <span class="text-lg font-semibold">Total</span>
                    <span class="text-2xl font-bold text-green-400">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Checkout --}}
                <form action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <button class="bg-green-600 px-6 py-3 rounded">
                        Checkout
                    </button>
                </form>



            @else
                {{-- Keranjang kosong --}}
                <div class="text-center text-slate-400 py-20">
                    <p class="text-lg mb-4">Keranjang kamu masih kosong 🛒</p>
                    <a href="/produks"
                       class="inline-block bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg">
                        Belanja Sekarang
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-layout>