<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - kasir.in | Kuah Kuwi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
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
                <a href="{{ route('owner.dashboard') }}" class="text-xl font-extrabold tracking-tight text-[#D21F2B]">
                    kasir.in
                </a>
            </div>

            <div class="flex items-center gap-2.5 pl-2 lg:pl-4">
                <h1 class="text-base sm:text-lg font-extrabold text-gray-900">Riwayat</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-red-50 text-[#D21F2B] border border-red-100">
                    OWNER PANEL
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
                $initials = collect(explode(' ', auth()->user()->name ?? 'OW'))
                    ->filter()
                    ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                    ->take(2)
                    ->implode('');
            @endphp
            <div title="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full bg-[#4A0E13] text-white text-xs font-extrabold flex items-center justify-center shadow-2xs select-none">
                {{ $initials ?: 'OW' }}
            </div>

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

    <div class="flex-1 flex relative">
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-20 hidden lg:hidden"></div>

        <!-- SIDEBAR MAROON OWNER -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 top-16 lg:top-0 z-20 w-56 bg-[#4A0E13] text-white flex flex-col justify-between p-4 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 shrink-0">
            <nav class="space-y-1.5 mt-1">
                <a href="{{ route('owner.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('owner.dashboard') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('owner.menu') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('owner.menu*') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Kelola Menu</span>
                </a>

                <a href="{{ route('owner.riwayat') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('owner.riwayat') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Riwayat</span>
                </a>

                <a href="{{ route('owner.stok') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('owner.stok') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Stok Bahan</span>
                </a>

                <a href="{{ route('owner.staff') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('owner.staff*') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Kelola Staff</span>
                </a>
            </nav>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Riwayat Transaksi</h2>
                    <p class="text-[11px] font-medium text-gray-400 mt-0.5">Rekap penjualan harian & metode pembayaran</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <form method="GET" action="{{ route('owner.riwayat') }}" class="flex flex-wrap items-center gap-2">
                        <div class="bg-white border border-gray-200 rounded-xl px-3 py-1.5 flex items-center gap-2 shadow-2xs">
                            <span class="text-[11px] font-bold text-gray-500">Tanggal:</span>
                            <input type="date"
                                   name="date"
                                   value="{{ $selectedDate }}"
                                   onchange="this.form.submit()"
                                   class="text-xs font-extrabold text-[#D21F2B] bg-transparent focus:outline-none cursor-pointer">
                        </div>

                        <select name="payment" onchange="this.form.submit()" class="bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 shadow-2xs focus:outline-none">
                            <option value="all" {{ $paymentFilter === 'all' ? 'selected' : '' }}>Semua Metode</option>
                            <option value="cash" {{ $paymentFilter === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="qris" {{ $paymentFilter === 'qris' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </form>

                    <a href="{{ route('owner.export', ['date' => $selectedDate]) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 shadow-2xs transition">
                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Export Laporan</span>
                    </a>
                </div>
            </div>

            <!-- 3 KPI RINGKASAN PENDAPATAN -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">TOTAL OMZET</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-gray-400 mt-2">{{ $transactions->count() }} transaksi selesai</p>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">PEMBAYARAN CASH</p>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp{{ number_format($totalCash, 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-gray-400 mt-2">Tunai laci kasir</p>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">PEMBAYARAN QRIS</p>
                    <p class="text-2xl font-extrabold text-blue-600 mt-1">Rp{{ number_format($totalQris, 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-gray-400 mt-2">Non-tunai QRIS</p>
                </div>
            </div>

            <!-- TABEL TRANSAKSI -->
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8F9FA] border-b border-gray-200/80 text-[10px] font-extrabold uppercase tracking-wider text-gray-400">
                                <th class="py-3 px-4">No. Nota</th>
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-4">Tipe / Meja</th>
                                <th class="py-3 px-4">Rincian Menu</th>
                                <th class="py-3 px-4 text-center">Metode</th>
                                <th class="py-3 px-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($transactions as $trx)
                                @php
                                    $amount = $trx->total_amount ?? $trx->total ?? 0;
                                    $invoice = $trx->invoice_number ?? $trx->invoice ?? ('KK-' . $trx->id);
                                @endphp
                                <tr class="hover:bg-gray-50/70 transition">
                                    <td class="py-3 px-4 font-extrabold text-gray-900">{{ $invoice }}</td>
                                    <td class="py-3 px-4 text-gray-500 font-medium">{{ $trx->created_at->format('H:i') }} WIB</td>
                                    <td class="py-3 px-4 font-bold text-gray-700">
                                        {{ $trx->order_type ?? 'Dine In' }}
                                        @if (!empty($trx->table_number))
                                            <span class="ml-1 px-2 py-0.5 rounded-md bg-gray-100 text-[10px] font-extrabold text-gray-700">
                                                Meja {{ $trx->table_number }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-gray-600">
                                        @foreach ($trx->details as $detail)
                                            <span class="inline-block mr-2">
                                                {{ $detail->product->name ?? $detail->menu_name ?? 'Menu' }}
                                                <strong>x{{ $detail->quantity ?? $detail->qty ?? 1 }}</strong>
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if ($trx->status !== 'paid')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-amber-50 text-amber-700">
                                                Open Ticket
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ strtolower($trx->payment_method) === 'qris' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700' }}">
                                                {{ $trx->payment_method }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right font-extrabold text-gray-900">
                                        Rp{{ number_format($amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-gray-400 font-semibold">
                                        Belum ada transaksi selesai pada tanggal {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar')?.classList.toggle('-translate-x-full');
            document.getElementById('sidebar-backdrop')?.classList.toggle('hidden');
        }
    </script>
</body>
</html>