<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout — {{ $product->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#F9FAFB] antialiased text-slate-900">
    <div class="max-w-5xl mx-auto px-6 py-12">
        <div class="mb-12 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight">Selesaikan Pesanan</h1>
            
            <!-- BLOK ERROR (Untuk Mengetahui Kenapa Redirect) -->
            @if ($errors->any() || session('error'))
            <div class="max-w-xl mx-auto mt-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-2xl text-sm text-left">
                <p class="font-bold mb-1">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                    @if(session('error'))
                        <li>{{ session('error') }}</li>
                    @endif
                </ul>
            </div>
            @endif
        </div>

        <div class="grid lg:grid-cols-12 gap-12">
            <!-- Kiri: Ringkasan -->
            <div class="lg:col-span-5 space-y-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <h2 class="text-lg font-bold mb-6 flex items-center gap-2">Ringkasan Belanja</h2>
                    <div class="flex gap-4 mb-6">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-24 h-32 rounded-2xl object-cover bg-slate-100">
                        <div class="flex flex-col justify-center">
                            <h3 class="font-bold">{{ $product->name }}</h3>
                            <p class="text-xs text-slate-400">Ukuran: {{ $selectedSize }}</p>
                            <p class="text-xl font-extrabold text-indigo-600 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Form -->
            <div class="lg:col-span-7">
                <div class="bg-white p-8 lg:p-10 rounded-3xl shadow-xl border border-slate-100">
                    <form action="{{ route('checkout.store', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        <input type="hidden" name="selected_size" value="{{ $selectedSize }}">
                        
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-3">Jumlah</label>
                                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ $availableStock }}" 
                                    class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 font-bold">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-3">Ukuran</label>
                                <div class="w-full bg-slate-100 rounded-2xl py-4 px-6 text-indigo-600 font-black">{{ $selectedSize }}</div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-3">WhatsApp</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" required placeholder="0812..."
                                class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 font-bold">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-3">Alamat Lengkap</label>
                            <textarea name="shipping_address" rows="4" required class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6">{{ old('shipping_address') }}</textarea>
                        </div>

                        <!-- Upload Proof -->
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-3">Bukti Bayar</label>
                            <div class="relative bg-white border-2 border-dashed border-slate-200 rounded-2xl p-4">
                                <input type="file" name="payment_proof" id="payment_proof" required accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" onchange="previewImage(this)">
                                <div id="placeholder-content" class="py-6 text-center">
                                    <p class="text-sm font-bold">Pilih Foto Bukti</p>
                                </div>
                                <div id="preview-container" class="hidden relative z-10 w-full rounded-xl overflow-hidden text-center">
                                    <img id="image-preview" src="#" class="max-h-64 mx-auto object-contain">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 py-5 text-white rounded-full font-bold uppercase tracking-widest hover:bg-indigo-600 transition-all">
                            Konfirmasi & Bayar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image-preview').src = e.target.result;
                    document.getElementById('preview-container').classList.remove('hidden');
                    document.getElementById('placeholder-content').classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>