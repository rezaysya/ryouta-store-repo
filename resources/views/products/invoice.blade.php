<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice #{{ $order->order_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-50 antialiased">
    <div class="max-w-3xl mx-auto px-6 py-16">
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/60 overflow-hidden border border-slate-100">
            <div class="bg-indigo-600 p-10 text-white text-center">
                <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-md">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h1 class="text-2xl font-black uppercase tracking-widest">Pesanan Berhasil!</h1>
                <p class="text-indigo-100 mt-1 opacity-80">Nomor Pesanan: {{ $order->order_number }}</p>
            </div>

            <div class="p-10">
                <div class="space-y-6">
                    <div class="flex justify-between items-center pb-6 border-b border-dashed border-slate-200">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Pembayaran</p>
                            <p class="text-3xl font-black text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status</p>
                            <span class="px-4 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold uppercase tracking-tighter">Menunggu Verifikasi</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8 py-4">
                        <div>
                            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Detail Pengiriman</h3>
                            <p class="text-sm text-slate-600 leading-relaxed font-medium">
                                {!! nl2br(e($order->shipping_address)) !!}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Metode</h3>
                            <p class="text-sm text-slate-600 font-bold">Transfer Bank Mandiri</p>
                            <p class="text-[10px] text-slate-400 mt-1 uppercase italic">Bukti telah diunggah</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12 p-8 bg-slate-50 rounded-[2rem] border border-slate-100 text-center">
                    <h2 class="font-bold text-slate-900 mb-2">Konfirmasi Sekarang</h2>
                    <p class="text-sm text-slate-500 mb-6">Klik tombol di bawah untuk mengirim bukti dan mempercepat proses pengiriman.</p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="https://wa.me/628123456789?text=Halo%20Admin%2C%20saya%20ingin%20konfirmasi%20pesanan%20{{ $order->order_number }}" 
                           target="_blank"
                           class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-[#25D366] text-white rounded-full font-bold hover:scale-105 transition-transform shadow-lg shadow-green-100">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            WhatsApp Admin
                        </a>
                        <a href="mailto:support@bajuku.com?subject=Konfirmasi Pesanan {{ $order->order_number }}" 
                           class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-slate-900 text-white rounded-full font-bold hover:bg-slate-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Kirim Email
                        </a>
                    </div>
                </div>

                <div class="mt-10 text-center">
                    <a href="{{ route('catalog') }}" class="text-xs font-bold text-slate-400 hover:text-indigo-600 transition-colors uppercase tracking-widest">
                         Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>