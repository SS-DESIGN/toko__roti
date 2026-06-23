<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Toko Roti Sedap</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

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
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 bg-amber-600 rounded-md font-semibold">📊
                Dashboard</a>
            <a href="{{ route('admin.products') }}"
                class="block px-4 py-2 hover:bg-gray-800 rounded-md text-gray-300 font-medium transition">🍞 Kelola
                Menu</a>
            <a href="{{ route('home') }}"
                class="block px-4 py-2 hover:bg-gray-800 rounded-md text-gray-300 font-medium transition">🌐 Lihat
                Toko</a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8">
            <h2 class="text-2xl font-semibold">Dashboard Utama</h2>
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold">A
                </div>
            </div>
        </header>

        <div class="p-8 flex-1">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-gray-500 text-sm font-medium">Total Pesanan Masuk</h3>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalOrders }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-gray-500 text-sm font-medium">Estimasi Total Pendapatan</h3>
                    <p class="text-4xl font-bold text-green-600 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-lg text-gray-800">Daftar Pesanan Terbaru</h3>
                </div>

                @if($recentOrders->count() > 0)
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 text-sm border-b">
                                <th class="px-6 py-3 font-medium">ID Pesanan</th>
                                <th class="px-6 py-3 font-medium">Nama Pelanggan</th>
                                <th class="px-6 py-3 font-medium">Total Harga</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium">Waktu Pesan</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @foreach($recentOrders as $order)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-bold text-amber-600">#TRX-00{{ $order->id }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-800">{{ $order->customer_name }}</td>
                                    <td class="px-6 py-4 font-semibold text-gray-700">Rp
                                        {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($order->status == 'Belum Bayar')
                                            <span
                                                class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">{{ $order->status }}</span>
                                        @else
                                            <span
                                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">{{ $order->status }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">{{ $order->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="p-8 text-center text-gray-500">
                        Belum ada pesanan yang masuk.
                    </div>
                @endif
            </div>

        </div>
    </main>
</body>

</html>