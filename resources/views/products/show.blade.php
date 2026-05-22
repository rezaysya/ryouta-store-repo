<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} — Ryouta</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 antialiased">
    <nav class="bg-white border-b border-gray-100 py-6 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <a href="/" class="text-xl font-extrabold tracking-tighter">RYOUTA<span class="text-indigo-600">.</span></a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-12">
            <!-- Gambar -->
            <div class="rounded-3xl overflow-hidden bg-gray-200 aspect-[3/4] shadow-lg">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                @else
                    <div class="flex items-center justify-center h-full bg-gray-200 text-gray-400">No Image</div>
                @endif
            </div>

            <!-- Info -->
            <div class="mt-10 lg:mt-0">
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">{{ $product->name }}</h1>
                <p class="mt-4 text-2xl font-bold text-indigo-600 italic">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                
                <div class="mt-8">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest border-b pb-2">Deskripsi Produk</h3>
                    <div class="mt-4 text-gray-600 prose prose-sm leading-relaxed">
                        {!! $product->description !!}
                    </div>
                </div>

                <!-- PILIHAN UKURAN (Sesuai Database Baru) -->
                <div class="mt-10 border-t border-gray-200 pt-8">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-4">Pilih Ukuran</h3>
                    
                    <div class="grid grid-cols-4 gap-3 sm:grid-cols-6">
                        @if($product->size_options)
                            @foreach($product->size_options as $option)
                                <label class="relative">
                                    <input type="radio" name="selected_size" value="{{ $option['size'] }}" 
                                           class="peer sr-only" 
                                           {{ $option['stock'] <= 0 ? 'disabled' : '' }}
                                           onchange="updateCheckoutLink('{{ $option['size'] }}')">
                                    
                                    <div class="flex items-center justify-center rounded-xl border py-3 px-4 text-sm font-bold uppercase transition-all cursor-pointer
                                        {{ $option['stock'] > 0 
                                            ? 'bg-white border-gray-200 text-gray-900 peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:border-indigo-600 hover:bg-gray-50' 
                                            : 'bg-gray-100 border-gray-100 text-gray-400 cursor-not-allowed opacity-50' 
                                        }}">
                                        {{ $option['size'] }}
                                    </div>
                                    @if($option['stock'] > 0 && $option['stock'] < 5)
                                        <span class="absolute -top-2 -right-1 flex h-4 w-auto px-1 bg-red-100 text-red-600 text-[8px] font-bold rounded-full items-center">
                                            Sisa {{ $option['stock'] }}
                                        </span>
                                    @endif
                                </label>
                            @endforeach
                        @else
                            <p class="text-gray-500 text-sm">Ukuran tidak tersedia.</p>
                        @endif
                    </div>

                    <!-- TOMBOL PESAN -->
                    <div class="mt-10">
                        <a id="checkout-btn" href="javascript:void(0)" 
                           onclick="alert('Silakan pilih ukuran terlebih dahulu!')"
                           class="flex w-full items-center justify-center rounded-full bg-gray-300 px-8 py-4 text-base font-bold text-white transition-all duration-300">
                            Pesan Sekarang
                        </a>
                        <p class="mt-4 text-center text-xs text-gray-400">Pilih ukuran untuk melanjutkan pembayaran</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function updateCheckoutLink(size) {
            const btn = document.getElementById('checkout-btn');
            const baseUrl = "{{ route('checkout', $product->id) }}";
            
            // Ubah tampilan tombol menjadi aktif
            btn.href = `${baseUrl}?size=${size}`;
            btn.classList.remove('bg-gray-300');
            btn.classList.add('bg-indigo-600', 'hover:bg-indigo-700', 'shadow-xl', 'shadow-indigo-200');
            btn.removeAttribute('onclick');
            btn.innerText = `Pesan Sekarang (Size ${size})`;
        }
    </script>
</body>
</html>