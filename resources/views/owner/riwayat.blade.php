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
<body class="bg-[#F8F9FA] h-screen overflow-hidden flex flex-col text-gray-800 antialiased">

    @include('owner.partials.sidebar', ['pageTitle' => 'Riwayat'])

    <!-- KONTEN UTAMA -->
    <main class="flex-1 px-6 py-4 overflow-y-auto space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-gray-900">Riwayat Transaksi</h2>
                <p class="text-[11px] font-medium text-gray-400 mt-0.5">Rekap penjualan harian, open ticket & metode pembayaran</p>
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

                    <select name="status" onchange="this.form.submit()" class="bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 shadow-2xs focus:outline-none">
                        <option value="all" {{ ($statusFilter ?? 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="paid" {{ ($statusFilter ?? 'all') === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                        <option value="open" {{ ($statusFilter ?? 'all') === 'open' ? 'selected' : '' }}>Open Ticket</option>
                    </select>

                    <select name="payment" onchange="this.form.submit()" class="bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 shadow-2xs focus:outline-none">
                        <option value="all" {{ $paymentFilter === 'all' ? 'selected' : '' }}>Semua Metode</option>
                        <option value="cash" {{ $paymentFilter === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="qris" {{ $paymentFilter === 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </form>

                <a href="{{ route('owner.export', ['date' => $selectedDate]) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 shadow-2xs transition">
                    <svg class="w-3.5 h-3.5 text-[#D21F2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <p class="text-[11px] font-semibold text-gray-400 mt-2">{{ $transactions->count() }} transaksi ditampilkan</p>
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
                                    Belum ada transaksi pada tanggal {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

@include('owner.partials.setting-modal')
</body>
</html>