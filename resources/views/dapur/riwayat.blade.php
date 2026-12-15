<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penjualan - kasir.in | Kuah Kuwi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
</head>
<body class="bg-[#F8F9FA] text-gray-800 antialiased min-h-screen flex flex-col">

    <!-- TOP HEADER BAR -->
    <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between sticky top-0 z-30 shrink-0">
        <div class="flex items-center h-full">
            <div class="w-auto lg:w-56 px-4 lg:px-6 flex items-center gap-3 h-full">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <a href="{{ route('dapur.stok') }}" class="text-xl font-extrabold tracking-tight text-[#D21F2B]">
                    kasir.in
                </a>
            </div>

            <div class="flex items-center gap-2.5 pl-2 lg:pl-4">
                <h1 class="text-base sm:text-lg font-extrabold text-gray-900">Riwayat Penjualan</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-red-50 text-[#D21F2B] border border-red-100">
                    DAPUR PANEL
                </span>
            </div>
        </div>

        <div class="px-4 lg:px-8 flex items-center gap-2.5">
            <div class="hidden sm:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl border border-gray-200 bg-white text-xs font-bold text-gray-800 shadow-2xs">
                <svg class="w-3.5 h-3.5 text-[#D21F2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18l-1.5 9h-15L3 3zm2 9v8h14v-8M9 20v-5h6v5"/>
                </svg>
                <span>Kuah Kuwi</span>
            </div>

            @php
                $initials = collect(explode(' ', auth()->user()->name ?? 'SD'))
                    ->filter()
                    ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                    ->take(2)
                    ->implode('');
            @endphp
            <div title="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full bg-[#4A0E13] text-white text-xs font-extrabold flex items-center justify-center shadow-2xs select-none">
                {{ $initials ?: 'SD' }}
            </div>

            <!-- Tombol Logout di Header -->
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" title="Keluar" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-red-200 bg-red-50/70 hover:bg-[#D21F2B] text-[#D21F2B] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <!-- BODY WRAPPER -->
    <div class="flex-1 flex relative">
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-20 hidden lg:hidden"></div>

        <!-- SIDEBAR MAROON -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 top-16 lg:top-0 z-20 w-56 bg-[#4A0E13] text-white flex flex-col justify-between p-4 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 shrink-0">
            <nav class="space-y-1.5 mt-1">
                <a href="{{ route('dapur.stok') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('dapur.stok') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Stok Bahan</span>
                </a>

                <a href="{{ route('dapur.riwayat') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('dapur.riwayat*') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Riwayat</span>
                </a>
            </nav>
        </aside>

        <!-- KONTEN UTAMA & PANEL DETAIL -->
        <div class="flex-1 flex flex-col xl:flex-row overflow-hidden">
            <!-- Area Tabel Riwayat -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Daftar Riwayat Pesanan</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Arsip permanen seluruh transaksi penjualan Kuah Kuwi</p>
                </div>

                <!-- Filter Bulan & Pencarian Nota -->
                <form method="GET" action="{{ route('dapur.riwayat') }}" class="w-full bg-white p-3 rounded-2xl border border-gray-200 shadow-2xs flex flex-wrap items-center justify-between gap-3">
                    <div class="relative flex-1 min-w-[220px]">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nota, meja, atau nama menu..."
                            class="w-full text-xs border border-gray-200 bg-gray-50 focus:bg-white rounded-xl pl-10 pr-3.5 py-2 text-gray-800 focus:outline-none focus:border-[#D21F2B] transition">
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="month" name="month" value="{{ request('month') }}" title="Pilih Bulan Riwayat"
                            class="text-xs border border-gray-200 bg-gray-50 focus:bg-white rounded-xl px-3 py-2 text-gray-700 focus:outline-none focus:border-[#D21F2B] transition">

                        <button type="submit" class="bg-[#D21F2B] hover:bg-[#b51924] text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-2xs cursor-pointer">
                            Filter
                        </button>

                        @if(request()->hasAny(['search', 'month']))
                            <a href="{{ route('dapur.riwayat') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-3.5 py-2 rounded-xl border border-gray-200 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <div class="bg-white rounded-2xl shadow-2xs border border-gray-200 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#4A0E13] text-white text-xs uppercase tracking-wider">
                                <th class="py-3.5 px-5 font-bold">Nota</th>
                                <th class="py-3.5 px-5 font-bold">Meja / Tipe</th>
                                <th class="py-3.5 px-5 font-bold">Date</th>
                                <th class="py-3.5 px-5 font-bold">Total</th>
                                <th class="py-3.5 px-5 font-bold">Pembayaran</th>
                                <th class="py-3.5 px-5 font-bold text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($riwayatTransaksi as $trx)
                            <tr class="hover:bg-red-50/40 transition">
                                <td class="py-3.5 px-5 font-bold text-gray-900">{{ $trx->receipt_number }}</td>
                                <td class="py-3.5 px-5 text-gray-600 font-medium">{{ $trx->table_number ?? '-' }}</td>
                                <td class="py-3.5 px-5 text-gray-500 text-xs">{{ $trx->created_at->format('d-m-Y H:i:s') }}</td>
                                <td class="py-3.5 px-5 font-bold text-[#D21F2B]">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5">
                                    <span class="bg-red-50 text-[#D21F2B] border border-red-100 font-bold px-2.5 py-1 rounded-full text-[11px] uppercase">
                                        {{ $trx->payment_method ?? 'CASH' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <button type="button" onclick='showDetail(@json($trx))' class="bg-white border border-gray-200 hover:border-[#D21F2B] hover:text-[#D21F2B] text-gray-700 text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-2xs transition cursor-pointer">
                                        Lihat Detail
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-gray-400 italic text-sm">
                                    Belum ada riwayat transaksi yang sesuai.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div>
                    {{ $riwayatTransaksi->links() }}
                </div>
            </main>

            <!-- Panel Kanan: Detail Pesanan -->
            <aside class="w-full xl:w-96 bg-white p-6 border-t xl:border-t-0 xl:border-l border-gray-200 flex flex-col justify-between shrink-0">
                <div>
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
                        <div>
                            <h2 class="text-base font-extrabold text-[#D21F2B]">Detail Pesanan</h2>
                            <p id="detail-meta" class="text-[11px] font-semibold text-gray-400 mt-0.5 hidden"></p>
                        </div>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-red-50 text-[#D21F2B]">Kuah Kuwi</span>
                    </div>

                    <div id="detail-note-box" class="hidden mb-3 bg-amber-50 border border-amber-200 rounded-xl p-3">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Catatan Pesanan</p>
                        <p id="detail-note-text" class="text-xs font-semibold text-amber-900 mt-0.5"></p>
                    </div>
                    
                    <div id="detail-items-container" class="space-y-3 max-h-[420px] overflow-y-auto pr-1 mb-4">
                        <div class="text-gray-400 text-center py-16 text-xs italic">
                            Pilih "Lihat Detail" pada tabel untuk melihat rincian pesanan
                        </div>
                    </div>
                </div>

                <div id="detail-footer" class="border-t border-dashed border-gray-200 pt-4 hidden">
                    <div class="flex justify-between text-xs text-gray-500 mb-2">
                        <span>Sub Total</span>
                        <span id="detail-subtotal" class="font-bold text-gray-800">Rp 0</span>
                    </div>
                    <div class="flex justify-between font-extrabold text-base text-gray-900">
                        <span>Total</span>
                        <span id="detail-total" class="text-[#D21F2B]">Rp 0</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;

            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function showDetail(trx) {
            const container = document.getElementById('detail-items-container');
            container.innerHTML = '';

            const metaEl = document.getElementById('detail-meta');
            metaEl.innerText = `${trx.receipt_number ?? '-'} • ${trx.table_number ?? 'Takeaway'}`;
            metaEl.classList.remove('hidden');

            const noteBox = document.getElementById('detail-note-box');
            const noteText = document.getElementById('detail-note-text');
            if (trx.note && trx.note.trim() !== '') {
                noteText.innerText = trx.note;
                noteBox.classList.remove('hidden');
            } else {
                noteBox.classList.add('hidden');
            }

            if (!trx.details || trx.details.length === 0) {
                container.innerHTML = `<div class="text-gray-400 text-center py-10 text-xs italic">Tidak ada item pada transaksi ini.</div>`;
            } else {
                trx.details.forEach(detail => {
                    const productName = detail.product ? detail.product.name : (detail.product_name || 'Menu Terhapus');
                    const qty = detail.quantity ?? 1;
                    const price = Number(detail.price ?? 0);
                    const subtotal = Number(detail.subtotal ?? (price * qty));

                    container.innerHTML += `
                        <div class="flex justify-between items-start bg-gray-50 p-3 rounded-xl border border-gray-100">
                            <div>
                                <h4 class="font-bold text-xs text-gray-800">${productName} <span class="text-[#D21F2B] ml-1">${qty}x</span></h4>
                                <p class="text-[11px] text-gray-400 mt-0.5">Harga: Rp ${price.toLocaleString('id-ID')}</p>
                            </div>
                            <span class="font-bold text-xs text-gray-800">Rp ${subtotal.toLocaleString('id-ID')}</span>
                        </div>
                    `;
                });
            }

            document.getElementById('detail-subtotal').innerText = `Rp ${Number(trx.total_amount).toLocaleString('id-ID')}`;
            document.getElementById('detail-total').innerText = `Rp ${Number(trx.total_amount).toLocaleString('id-ID')}`;
            document.getElementById('detail-footer').classList.remove('hidden');
        }
    </script>
</body>
</html>