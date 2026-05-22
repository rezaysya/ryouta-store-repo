<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ryouta — Koleksi Eksklusif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="antialiased bg-[#F9FAFB] text-slate-900">

    <!-- Premium Navigation -->
    <nav class="glass border-b border-white/20 fixed w-full top-0 z-[100]">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="/" class="flex items-center gap-3">
                        <img src="<?php echo e(asset('storage/logo.png')); ?>" 
                             alt="Logo Ryouta" 
                             class="h-10 w-auto object-contain transition-transform hover:scale-105"
                             onerror="this.onerror=null; this.src='https://placehold.co/150x50?text=Logo+Error';">
                        
                        <span class="hidden sm:block text-2xl font-extrabold tracking-tighter text-slate-900 uppercase">
                            Ryouta
                        </span>
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-10 text-sm font-medium text-slate-600">
                    <a href="#" class="hover:text-indigo-600 transition-colors">Pria</a>
                    <a href="#" class="hover:text-indigo-600 transition-colors">Wanita</a>
                    <a href="#" class="hover:text-indigo-600 transition-colors">Terbaru</a>
                </div>

                <div class="flex items-center space-x-5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="text-sm font-semibold hover:text-indigo-600 transition-colors">Akun Saya</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="text-sm font-semibold hover:text-indigo-600 transition-colors">Masuk</a>
                        <a href="<?php echo e(route('register')); ?>" class="bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-slate-800 transition-all shadow-lg shadow-slate-200">
                            Gabung
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative pt-32 pb-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="flex-1 text-center lg:text-left">
    <span class="inline-block py-1 px-3 rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold uppercase tracking-widest mb-6">
        Eksklusif di Ryouta
    </span>
    <h1 class="text-5xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-8">
        Definisikan Diri Lewat <span class="text-indigo-600 italic">Ryouta.</span>
    </h1>
    <p class="text-lg text-slate-500 mb-10 max-w-xl mx-auto lg:mx-0 leading-relaxed">
        Menghadirkan kurasi pakaian esensial yang menggabungkan estetika modern dan kenyamanan maksimal untuk setiap langkahmu.
    </p>
    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
        <a href="#katalog" class="w-full sm:w-auto px-10 py-4 bg-indigo-600 text-white rounded-full font-bold hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 text-center">
            Jelajahi Koleksi
        </a>
    </div>
</div>
                <div class="flex-1 relative">
                    <div class="relative w-full max-w-md mx-auto">
                        <div class="absolute -top-10 -right-10 w-64 h-64 bg-indigo-100 rounded-full blur-3xl opacity-60"></div>
                        <div class="relative rounded-[2rem] overflow-hidden shadow-2xl rotate-2 hover:rotate-0 transition-transform duration-500">
                             <img src="<?php echo e(asset('storage/p.png')); ?>" alt="Hero Lifestyle" class="w-full h-[500px] object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Catalog Section -->
    <main id="katalog" class="max-w-7xl mx-auto px-6 lg:px-12 py-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 mb-4">Produk Pilihan</h2>
                <p class="text-slate-500">Dikurasi khusus untuk gaya hidup urban yang dinamis.</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-12">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group">
                    <div class="relative overflow-hidden rounded-2xl bg-slate-100 aspect-[3/4] mb-6">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" 
                                 alt="<?php echo e($product->name); ?>" 
                                 class="h-full w-full object-cover object-center transform transition-transform duration-700 group-hover:scale-110">
                        <?php else: ?>
                            <div class="flex items-center justify-center h-full bg-slate-200 text-slate-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        
                        <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <a href="<?php echo e(route('product.show', $product->id)); ?>" class="block w-full py-3 bg-white/90 backdrop-blur text-center text-slate-900 text-xs font-bold uppercase tracking-widest rounded-xl shadow-lg hover:bg-white transition-colors">
                                Lihat Detail
                            </a>
                        </div>

                        <!-- Tag Ukuran Baru (Looping dari JSON size_options) -->
                        <div class="absolute top-4 left-4 flex flex-wrap gap-1 max-w-[80%]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->size_options): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $product->size_options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($option['stock'] > 0): ?>
                                        <span class="bg-white/80 backdrop-blur px-2 py-1 rounded-md text-[9px] font-bold text-slate-900 shadow-sm border border-white/50">
                                            <?php echo e($option['size']); ?>

                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <h3 class="text-base font-bold text-slate-800 tracking-tight group-hover:text-indigo-600 transition-colors">
                            <a href="<?php echo e(route('product.show', $product->id)); ?>">
                                <?php echo e($product->name); ?>

                            </a>
                        </h3>
                        <div class="flex items-center justify-between">
                            <p class="text-lg font-extrabold text-slate-900">
                                Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?>

                            </p>
                            <?php
                                $totalStock = collect($product->size_options)->sum('stock');
                            ?>
                            <span class="text-[11px] font-bold <?php echo e($totalStock > 0 ? 'text-emerald-600' : 'text-red-500'); ?>">
                                <?php echo e($totalStock > 0 ? $totalStock . ' Tersedia' : 'Habis'); ?>

                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->isEmpty()): ?>
            <div class="bg-white rounded-3xl p-20 text-center border border-dashed border-slate-200">
                <h3 class="text-xl font-bold text-slate-900 mb-2">Katalog Kosong</h3>
                <p class="text-slate-500">Admin kami sedang menyiapkan koleksi terbaik untukmu.</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center">
            <a href="/" class="text-2xl font-extrabold tracking-tighter text-slate-900 mb-6 block uppercase">
                Ryouta<span class="text-indigo-600">.</span>
            </a>
            <p class="text-slate-500 text-sm max-w-md mx-auto mb-10">
                Destinasi fashion terpercaya untuk gaya hidup modern. Kualitas tanpa kompromi.
            </p>
            <div class="pt-8 border-t border-slate-50 text-xs text-slate-400 font-medium tracking-widest uppercase">
                &copy; <?php echo e(date('Y')); ?> RYOUTA STORE.
            </div>
        </div>
    </footer>

</body>
</html><?php /**PATH /home/ryon4929/resources/views/welcome.blade.php ENDPATH**/ ?>