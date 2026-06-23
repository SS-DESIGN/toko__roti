<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Roti Sedap - Beranda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-orange-50 text-gray-800">

    <?php if(session('payment_success')): ?>
        <div
            class="fixed top-20 right-4 z-50 max-w-sm bg-emerald-500 text-white px-6 py-4 rounded-xl shadow-xl flex items-center space-x-3 transition transform animate-bounce">
            <span class="text-xl">✅</span>
            <p class="font-medium text-sm"><?php echo e(session('payment_success')); ?></p>
        </div>
    <?php endif; ?>

    <nav class="bg-white shadow-md fixed w-full z-10 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="<?php echo e(route('home')); ?>" class="flex-shrink-0 flex items-center cursor-pointer">
                    <span class="text-2xl font-bold text-amber-600">🍞 RotiSedap</span>
                </a>

                <div class="hidden md:flex space-x-8">
                    <a href="<?php echo e(route('home')); ?>" class="text-amber-600 font-semibold">Beranda</a>
                    <a href="#menu-toko" class="text-gray-500 hover:text-amber-600 font-semibold transition">Katalog
                        Roti</a>
                    <a href="#tentang-kami" class="text-gray-500 hover:text-amber-600 font-semibold transition">Tentang
                        Kami</a>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="<?php echo e(route('cart.index')); ?>" class="relative text-gray-600 hover:text-amber-600 block">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        <span id="cart-count"
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                            <?php echo e(session()->has('cart') ? count(session('cart')) : 0); ?>

                        </span>
                    </a>

                    <a href="/admin/dashboard"
                        class="bg-amber-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-amber-700 transition">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="mt-16 bg-amber-100 py-20 px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Roti Hangat Setiap Hari!</h1>
        <p class="text-lg text-gray-700 mb-8 max-w-2xl mx-auto">Nikmati kelembutan roti premium yang dipanggang segar
            dengan bahan pilihan terbaik. Pesan sekarang dan nikmati promo spesial akhir pekan.</p>
        <a href="#menu-toko"
            class="inline-block bg-amber-600 text-white px-8 py-3 rounded-full font-bold text-lg hover:bg-amber-700 shadow-lg transition">Lihat
            Menu</a>
    </div>

    <div id="menu-toko" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 scroll-mt-20">
        <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">🔥 Menu Terlaris</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2"><?php echo e($product->name); ?></h3>
                        <p class="text-amber-600 font-bold text-lg mb-4">
                            Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?>

                        </p>
                        <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                class="w-full bg-amber-100 text-amber-700 font-semibold py-2 rounded-md hover:bg-amber-600 hover:text-white transition border border-amber-600">
                                + Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div
                    class="col-span-3 text-center py-12 bg-white rounded-lg shadow-inner border border-dashed border-gray-300">
                    <p class="text-gray-500 mb-2">Belum ada menu terunggah di database.</p>
                    <p class="text-sm text-amber-600 font-semibold">Tips: Jalankan 'php artisan db:seed
                        --class=ProductSeeder' di terminal Anda!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer id="tentang-kami" class="bg-gray-900 text-white py-12 text-center scroll-mt-20">
        <div class="max-w-3xl mx-auto px-4">
            <h3 class="text-xl font-bold text-amber-500 mb-2">Tentang RotiSedap</h3>
            <p class="text-gray-400 text-sm mb-6 leading-relaxed">Kami berdedikasi menyajikan kue dan roti premium
                berkualitas tinggi yang dipanggang segar langsung dari oven setiap hari untuk menjaga cita rasa terbaik.
            </p>
            <div class="border-t border-gray-800 pt-6 text-gray-500 text-xs">
                &copy; 2026 Toko Roti Sedap. All rights reserved.
            </div>
        </div>
    </footer>

</body>

</html><?php /**PATH C:\xampp\htdocs\toko-roti\resources\views/customer/home.blade.php ENDPATH**/ ?>