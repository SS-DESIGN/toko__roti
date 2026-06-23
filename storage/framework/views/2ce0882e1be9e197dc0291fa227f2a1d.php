<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - RotiSedap Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2=family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800 flex h-screen overflow-hidden">

    <aside class="w-64 bg-gray-900 text-white flex flex-col">
        <div class="h-16 flex items-center justify-center border-b border-gray-700">
            <span class="text-xl font-bold text-amber-500">🍞 RotiSedap Admin</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
                class="block px-4 py-2 hover:bg-gray-800 rounded-md text-gray-300 font-medium transition">📊
                Dashboard</a>
            <a href="<?php echo e(route('admin.products')); ?>" class="block px-4 py-2 bg-amber-600 rounded-md font-semibold">🍞
                Kelola Menu</a>
            <a href="<?php echo e(route('home')); ?>"
                class="block px-4 py-2 hover:bg-gray-800 rounded-md text-gray-300 font-medium transition">🌐 Lihat
                Toko</a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8 flex-shrink-0">
            <h2 class="text-2xl font-semibold">Kelola Katalog Menu</h2>
            <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold">A
            </div>
        </header>

        <div class="p-8 space-y-6">

            <?php if(session('success')): ?>
                <div
                    class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-lg shadow-sm font-medium">
                    ✅ <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 pb-2 border-b">➕ Tambah Menu Baru</h3>

                    <form action="<?php echo e(route('admin.products.store')); ?>" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Roti/Kue</label>
                            <input type="text" name="name" required placeholder="Contoh: Donat Mesis Premium"
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Harga (Rp)</label>
                                <input type="number" name="price" required placeholder="15000"
                                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Stok Awal</label>
                                <input type="number" name="stock" required placeholder="30"
                                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">URL Link Gambar</label>
                            <input type="url" name="image_url" required placeholder="https://images.unsplash.com/..."
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Deskripsi Pendek</label>
                            <textarea name="description" rows="3" placeholder="Tuliskan komposisi kelezatan roti..."
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-amber-600 text-white font-bold py-2.5 rounded-lg hover:bg-amber-700 shadow-md transition text-sm">
                            Simpan ke Katalog
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-bold text-lg text-gray-800">Menu Tersedia di Toko</h3>
                    </div>

                    <?php if($products->count() > 0): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 text-gray-600 text-xs uppercase border-b">
                                        <th class="px-6 py-3 font-semibold">Gambar</th>
                                        <th class="px-6 py-3 font-semibold">Nama Roti</th>
                                        <th class="px-6 py-3 font-semibold">Harga</th>
                                        <th class="px-6 py-3 font-semibold">Stok</th>
                                        <th class="px-6 py-3 font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm divide-y">
                                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-3">
                                                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>"
                                                    class="w-12 h-12 object-cover rounded-lg border">
                                            </td>
                                            <td class="px-6 py-3 font-semibold text-gray-800"><?php echo e($product->name); ?></td>
                                            <td class="px-6 py-3 text-amber-600 font-bold">Rp
                                                <?php echo e(number_format($product->price, 0, ',', '.')); ?></td>
                                            <td class="px-6 py-3 font-medium text-gray-600"><?php echo e($product->stock); ?> Pcs</td>
                                            <td class="px-6 py-3">
                                                <?php if($product->stock > 0): ?>
                                                    <span
                                                        class="bg-emerald-100 text-emerald-800 text-xs px-2.5 py-1 rounded-full font-bold">Aktif
                                                        Dijual</span>
                                                <?php else: ?>
                                                    <span
                                                        class="bg-red-100 text-red-800 text-xs px-2.5 py-1 rounded-full font-bold">Habis</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="p-12 text-center text-gray-400">
                            Belum ada data menu roti apa pun. Sila isi form di samping kiri untuk mengaktifkan katalog
                            pertama!
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </main>

</body>

</html><?php /**PATH C:\xampp\htdocs\toko-roti\resources\views/admin/products.blade.php ENDPATH**/ ?>