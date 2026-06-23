<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Toko Roti Sedap</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-orange-50 text-gray-800 flex flex-col min-h-screen">

    <nav class="bg-white shadow-md fixed w-full z-10 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="<?php echo e(route('home')); ?>" class="text-2xl font-bold text-amber-600">🍞 RotiSedap</a>
                <div class="hidden md:flex space-x-8">
                    <a href="<?php echo e(route('home')); ?>" class="text-gray-500 hover:text-amber-600 font-semibold">Beranda</a>
                    <a href="<?php echo e(route('home')); ?>#menu-toko" class="text-gray-500 hover:text-amber-600">Katalog Roti</a>
                    <a href="<?php echo e(route('home')); ?>#tentang-kami" class="text-gray-500 hover:text-amber-600">Tentang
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

    <main class="flex-grow pt-28 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
            <div class="flex justify-between items-center mb-8 border-b pb-4">
                <h1 class="text-3xl font-bold text-amber-600">🛒 Keranjang Belanja</h1>
                <a href="<?php echo e(route('home')); ?>" class="text-gray-500 hover:text-amber-600 font-semibold">⬅ Kembali ke
                    Toko</a>
            </div>

            <?php if(session('cart')): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2 space-y-4">
                        <?php $total = 0; ?>
                        <?php $__currentLoopData = session('cart'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $total += $details['price'] * $details['quantity']; ?>
                            <div class="flex items-center bg-gray-50 p-4 rounded-lg border border-gray-100">
                                <img src="<?php echo e($details['image_url']); ?>" alt="<?php echo e($details['name']); ?>"
                                    class="w-20 h-20 object-cover rounded-md">
                                <div class="ml-4 flex-1">
                                    <h3 class="text-lg font-bold"><?php echo e($details['name']); ?></h3>
                                    <p class="text-gray-500 text-sm">Rp <?php echo e(number_format($details['price'], 0, ',', '.')); ?> x
                                        <?php echo e($details['quantity']); ?></p>
                                </div>
                                <div class="text-lg font-bold text-amber-600">
                                    Rp <?php echo e(number_format($details['price'] * $details['quantity'], 0, ',', '.')); ?>

                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="bg-amber-50 p-6 rounded-lg border border-amber-200 h-fit">
                        <h3 class="text-xl font-bold mb-4">Ringkasan Pesanan</h3>
                        <div class="flex justify-between text-lg font-bold mb-6 border-b border-amber-200 pb-4">
                            <span>Total:</span>
                            <span class="text-amber-600">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></span>
                        </div>

                        <form action="<?php echo e(route('cart.checkout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemesan</label>
                                <input type="text" name="customer_name" required placeholder="Masukkan nama Anda..."
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-amber-500">
                            </div>
                            <button type="submit"
                                class="w-full bg-amber-600 text-white font-bold py-3 rounded-md hover:bg-amber-700 transition">
                                Proses Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <p class="text-xl text-gray-500 mb-4">Keranjang Anda masih kosong 😥</p>
                    <a href="<?php echo e(route('home')); ?>"
                        class="inline-block bg-amber-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-amber-700">Mulai
                        Belanja</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-gray-900 text-white py-8 text-center mt-auto">
        <p>&copy; 2026 Toko Roti Sedap. Dibuat dengan cinta dan tepung pilihan.</p>
    </footer>

</body>

</html><?php /**PATH C:\xampp\htdocs\toko-roti\resources\views/customer/cart.blade.php ENDPATH**/ ?>