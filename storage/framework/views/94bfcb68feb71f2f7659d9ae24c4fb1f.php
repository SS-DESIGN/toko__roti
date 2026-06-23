<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerbang Pembayaran - RotiSedap</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-orange-50 text-gray-800 flex items-center justify-center min-h-screen p-4">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        <div class="bg-amber-600 p-6 text-center text-white">
            <span class="text-sm uppercase tracking-widest opacity-80">Metode Pembayaran</span>
            <h1 class="text-2xl font-bold mt-1">Invoice #TRX-00<?php echo e($order->id); ?></h1>
        </div>

        <div class="p-6">
            <div class="bg-gray-50 rounded-xl p-4 text-center mb-6 border border-gray-100">
                <p class="text-xs text-gray-400 uppercase font-semibold">Total Yang Harus Dibayar</p>
                <p class="text-3xl font-extrabold text-amber-600 mt-1">Rp
                    <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></p>
                <p class="text-sm text-gray-600 mt-2 font-medium">Atas Nama: <span
                        class="text-gray-900 font-bold"><?php echo e($order->customer_name); ?></span></p>
            </div>

            <div class="space-y-4 mb-6">
                <label
                    class="flex items-center p-4 bg-white border-2 border-amber-500 rounded-xl cursor-pointer hover:bg-orange-50/50 transition">
                    <input type="radio" name="payment_method" checked
                        class="h-4 w-4 text-amber-600 focus:ring-amber-500">
                    <div class="ml-4">
                        <span class="block font-bold text-gray-800">QRIS Instant Pay</span>
                        <span class="block text-xs text-gray-400">Konfirmasi otomatis tanpa upload struk</span>
                    </div>
                </label>

                <div
                    class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <div
                        class="w-40 h-40 bg-white border border-gray-200 p-2 rounded-lg flex items-center justify-center shadow-sm">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=RotiSedap-Order-<?php echo e($order->id); ?>"
                            alt="QRIS Code" class="w-full h-full">
                    </div>
                    <span class="text-xs text-gray-400 mt-2">Pindai QRIS di atas untuk simulasi aplikasi
                        m-banking</span>
                </div>
            </div>

            <form action="<?php echo e(route('cart.execute-payment', $order->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit"
                    class="w-full bg-emerald-500 text-white font-bold py-3.5 rounded-xl hover:bg-emerald-600 shadow-lg shadow-emerald-500/20 transition text-center block text-lg">
                    🟢 Bayar Sekarang
                </button>
            </form>

            <a href="<?php echo e(route('home')); ?>"
                class="block text-center text-sm text-gray-400 hover:text-gray-600 mt-4 font-medium">
                Bayar Nanti & Kembali ke Toko
            </a>
        </div>
    </div>

</body>

</html><?php /**PATH C:\xampp\htdocs\toko-roti\resources\views/customer/payment.blade.php ENDPATH**/ ?>