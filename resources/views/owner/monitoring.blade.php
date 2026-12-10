<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=2') }}">
    <title>Audit Riwayat & Stok - kasir.in | Kuah Kuwi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=2') }}">
</head>
<body class="bg-[#F8F9FA] h-screen overflow-hidden flex flex-col text-gray-800">

    @include('owner.partials.sidebar', ['pageTitle' => 'Audit Riwayat & Stok'])

    <main class="flex-1 px-6 py-4 overflow-y-auto">
        <!-- Header & Switch Tab -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3.5">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Monitoring Lintas Divisi</h2>
                <p class="text-[11px] text-gray-500">Audit seluruh nota transaksi kasir dan ketersediaan bahan baku dapur</p>
            </div>

            <div class="bg-gray-200/80 p-1 rounded-xl flex items-center text-xs font-bold">
                <button type="button" id="tab-btn-transaksi" onclick="switchMonitoringTab('transaksi')"
                        class="px-4 py-1.5 rounded-lg transition {{ $activeTab === 'transaksi' ? 'bg-white text-[#D21F2B] shadow-sm' : 'text-gray-600' }}">
                    Riwayat Transaksi
                </button>
                <button type="button" id="tab-btn-stok" onclick="switchMonitoringTab('stok')"
                        class="px-4 py-1.5 rounded-lg transition {{ $activeTab === 'stok' ? 'bg-white text-[#D21F2B] shadow-sm' : 'text-gray-600' }}">
                    Stok Bahan Dapur
                    @if(($stokStats['habis'] + $stokStats['perluBelanja']) > 0)
                        <span class="ml-1 px-1.5 py-0.2 rounded-full bg-[#D21F2B] text-white text-[10px]">
                            {{ $stokStats['habis'] + $stokStats['perluBelanja'] }}
                        </span>
                    @endif
                </button>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- PANEL 1: RIWAYAT TRANSAKSI & AUDIT NOTA                   -->
        <!-- ========================================================= -->
        <div id="panel-transaksi" class="{{ $activeTab === 'transaksi' ? '' : 'hidden' }}">
            <!-- Ringkasan Hari Ini -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 mb-3.5">
                <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Nota Lunas Hari Ini</p>
                    <p class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $rekapHariIni['total_nota'] }} <span class="text-xs font-medium text-gray-400">Nota</span></p>
                </div>

                <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Total Pemasukan Hari Ini</p>
                    <p class="text-xl font-extrabold text-gray-900 mt-0.5">Rp {{ number_format($rekapHariIni['total_omzet'], 0, ',', '.') }}</p>
                    <div class="flex flex-wrap items-center gap-1.5 mt-2 pt-2 border-t border-gray-100 text-[11px]">
                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold">
                            Cash: Rp {{ number_format($rekapHariIni['total_cash'] ?? 0, 0, ',', '.') }} ({{ $rekapHariIni['count_cash'] ?? 0 }}x)
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 font-bold">
                            QRIS: Rp {{ number_format($rekapHariIni['total_qris'] ?? 0, 0, ',', '.') }} ({{ $rekapHariIni['count_qris'] ?? 0 }}x)
                        </span>
                    </div>
                </div>

                <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Open Ticket Belum Bayar</p>
                    <p class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $rekapHariIni['open_ticket'] }} <span class="text-xs font-medium text-gray-400">Tiket</span></p>
                </div>
            </div>

            <!-- Filter Pencarian Transaksi -->
            <form method="GET" action="{{ route('owner.monitoring') }}" class="bg-white p-3 rounded-2xl border border-gray-200 shadow-sm mb-3.5 flex flex-wrap items-center gap-2.5">
                <input type="hidden" name="tab" value="transaksi">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no nota, meja, nama kasir, atau menu..."
                       class="flex-1 min-w-[200px] px-3.5 py-1.5 rounded-xl bg-gray-100 focus:bg-white border border-transparent focus:border-[#D21F2B] focus:outline-none text-xs">

                <select name="status" class="px-3.5 py-1.5 rounded-xl bg-gray-100 text-xs font-semibold text-gray-700 focus:outline-none">
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open Ticket</option>
                </select>

                <!-- TAMBAHKAN FILTER METODE PEMBAYARAN -->
                <select name="payment_method" class="px-3.5 py-1.5 rounded-xl bg-gray-100 text-xs font-semibold text-gray-700 focus:outline-none">
                    <option value="all" {{ request('payment_method') === 'all' ? 'selected' : '' }}>Semua Metode</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>

                <input type="date" name="date" value="{{ request('date') }}"
                       class="px-3 py-1.5 rounded-xl bg-gray-100 text-xs font-semibold text-gray-700 focus:outline-none">

                <button type="submit" class="px-4 py-1.5 rounded-xl bg-[#D21F2B] hover:bg-[#b51924] text-white text-xs font-bold transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status', 'date']))
                    <a href="{{ route('owner.monitoring', ['tab' => 'transaksi']) }}" class="px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-semibold text-gray-700">
                        Reset
                    </a>
                @endif
            </form>

            <!-- Tabel Transaksi -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#590D12] text-white text-[11px] font-bold uppercase tracking-wider">
                                <th class="py-3 px-4">NO NOTA</th>
                                <th class="py-3 px-4">WAKTU</th>
                                <th class="py-3 px-4">MEJA / TIPE</th>
                                <th class="py-3 px-4">KASIR</th>
                                <th class="py-3 px-4">METODE</th>
                                <th class="py-3 px-4">STATUS</th>
                                <th class="py-3 px-4 text-right">TOTAL</th>
                                <th class="py-3 px-4 text-center">DETAIL</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($transactions as $trx)
                                <tr class="hover:bg-red-50/30 transition">
                                    <td class="py-3 px-4 font-extrabold text-gray-900">{{ $trx->receipt_number }}</td>
                                    <td class="py-3 px-4 text-gray-500">{{ \Carbon\Carbon::parse($trx->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                                    <td class="py-3 px-4 font-semibold text-gray-700">{{ $trx->table_number ?? 'Bawa Pulang' }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $trx->cashier->name ?? 'Kasir' }}</td>
                                    <td class="py-3 px-4">
                                        @if (in_array($trx->status, ['open', 'saved']) && empty($trx->payment_method))
                                            <span class="px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-500 font-bold text-[10px] uppercase">-</span>
                                        @elseif (strtolower($trx->payment_method ?? 'cash') === 'qris')
                                            <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-700 font-bold text-[10px] uppercase">QRIS</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold text-[10px] uppercase">CASH</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        @if (in_array($trx->status, ['open', 'saved']))
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 font-bold text-[10px] uppercase">Open Ticket</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold text-[10px] uppercase">Lunas</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right font-extrabold text-[#D21F2B]">
                                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <button type="button" onclick='openTrxDetailModal(@json($trx))'
                                                class="px-3 py-1 rounded-lg border border-gray-200 hover:border-[#D21F2B] hover:text-[#D21F2B] font-bold text-[11px] transition">
                                            Rincian
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-10 text-center text-gray-400 italic">Tidak ada data transaksi yang sesuai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- PANEL 2: PANTAUAN STOK BAHAN BAKU DAPUR                   -->
        <!-- ========================================================= -->
        <div id="panel-stok" class="{{ $activeTab === 'stok' ? '' : 'hidden' }}">
            <!-- 4 KPI Stok -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-3.5">
                <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-blue-700">Total Bahan Baku</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stokStats['total'] }} <span class="text-xs font-normal text-gray-400">Item</span></p>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Stok Aman</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stokStats['aman'] }} <span class="text-xs font-normal text-gray-400">Item</span></p>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-500">Perlu Belanja</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stokStats['perluBelanja'] }} <span class="text-xs font-normal text-gray-400">Item</span></p>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#D21F2B]">Habis</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stokStats['habis'] }} <span class="text-xs font-normal text-gray-400">Item</span></p>
                </div>
            </div>

            <!-- Tambah Bahan Khusus Menu Baru & Tombol Report Matriks -->
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3.5">
                <form action="{{ route('owner.ingredients.store') }}" method="POST" class="flex flex-wrap items-center gap-2 bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                    @csrf
                    <span class="text-xs font-extrabold text-gray-700 mr-1">Tambah Bahan (Khusus Menu Baru):</span>
                    <input type="text" name="name" required placeholder="Nama bahan baru..." class="border border-gray-300 rounded-xl px-3 py-1.5 text-xs focus:outline-none focus:border-[#D21F2B]">
                    <input type="text" name="current_qty" required placeholder="Jumlah awal (misal: 2 / ada)" class="border border-gray-300 rounded-xl px-3 py-1.5 text-xs focus:outline-none focus:border-[#D21F2B]">
                    <button type="submit" class="px-4 py-1.5 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-red-700 transition cursor-pointer">
                        + Tambah ke Daftar Tetap
                    </button>
                </form>

                <a href="{{ route('stok.report') }}" class="px-4 py-2.5 rounded-xl text-xs font-extrabold bg-gray-900 text-white hover:bg-gray-800 transition">
                    Lihat Report Matriks Stok
                </a>
            </div>

            <!-- Filter Instan Stok & Ekspor -->
            <div class="bg-white p-3 rounded-2xl border border-gray-200 shadow-sm mb-3.5 flex flex-wrap items-center justify-between gap-2.5">
                <div class="flex flex-wrap items-center gap-2.5 flex-1">
                    <input type="text" id="owner-stok-search" onkeyup="filterOwnerStok()" placeholder="Cari nama bahan atau SKU..."
                           class="flex-1 min-w-[200px] px-3.5 py-1.5 rounded-xl bg-gray-100 focus:bg-white border border-transparent focus:border-[#D21F2B] focus:outline-none text-xs">

                    <select id="owner-stok-cat" onchange="filterOwnerStok()"
                            class="px-3.5 py-1.5 rounded-xl bg-gray-100 text-xs font-semibold text-gray-700 focus:outline-none">
                        <option value="all">Semua Kategori</option>
                        @foreach ($stokCategories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>

                    <select id="owner-stok-status" onchange="filterOwnerStok()"
                            class="px-3.5 py-1.5 rounded-xl bg-gray-100 text-xs font-semibold text-gray-700 focus:outline-none">
                        <option value="all">Semua Status</option>
                        <option value="habis">Habis</option>
                        <option value="perlu_belanja">Perlu Belanja</option>
                        <option value="aman">Aman</option>
                    </select>
                </div>

                <a href="{{ route('owner.monitoring.stok.export') }}"
                   class="px-3.5 py-1.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-xs font-bold text-gray-700 transition">
                    Ekspor CSV Stok
                </a>
            </div>

            <!-- Tabel Stok Dapur -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#590D12] text-white text-[11px] font-bold uppercase tracking-wider">
                                <th class="py-3 px-4 text-center w-12">NO</th>
                                <th class="py-3 px-4">NAMA BAHAN / SKU</th>
                                <th class="py-3 px-4">KATEGORI</th>
                                <th class="py-3 px-4 text-center">STOK SAAT INI</th>
                                <th class="py-3 px-4 text-center">BATAS MIN</th>
                                <th class="py-3 px-4 text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody id="owner-stok-body" class="divide-y divide-gray-100 text-xs">
                            @foreach ($ingredients as $item)
                                <tr class="owner-stok-row hover:bg-gray-50 transition"
                                    data-search="{{ strtolower($item->name . ' ' . ($item->sku ?? '')) }}"
                                    data-category="{{ $item->category }}"
                                    data-status="{{ $item->status }}">
                                    <td class="stok-num py-3 px-4 text-center font-semibold text-gray-400">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-4">
                                        <p class="font-bold text-gray-900">{{ $item->name }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $item->sku ?? '-' }}</p>
                                    </td>
                                    <td class="py-3 px-4 text-gray-600">{{ $item->category }}</td>
                                    <td class="py-3 px-4 text-center font-extrabold {{ $item->stock <= 0 ? 'text-[#D21F2B]' : 'text-gray-900' }}">
                                        {{ $item->stock }} {{ $item->unit }}
                                    </td>
                                    <td class="py-3 px-4 text-center text-gray-500">{{ $item->min_stock }} {{ $item->unit }}</td>
                                    <td class="py-3 px-4 text-center">
                                        @if ($item->status === 'habis')
                                            <span class="px-3 py-1 rounded-md bg-[#D21F2B] text-white text-[10px] font-bold uppercase">Habis</span>
                                        @elseif ($item->status === 'perlu_belanja')
                                            <span class="px-3 py-1 rounded-md bg-amber-500 text-white text-[10px] font-bold uppercase">Perlu Belanja</span>
                                        @else
                                            <span class="px-3 py-1 rounded-md bg-[#1E7E34] text-white text-[10px] font-bold uppercase">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal Rincian Nota Transaksi -->
<div id="trx-detail-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-[2px] items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-3">
            <div>
                <h3 id="modal-trx-receipt" class="text-sm font-extrabold text-gray-900">Detail Nota</h3>
                <p id="modal-trx-meta" class="text-[11px] text-gray-500">-</p>
            </div>
            <button type="button" onclick="closeTrxDetailModal()" class="text-gray-400 hover:text-gray-700 text-xl font-bold leading-none">&times;</button>
        </div>

        <div id="modal-trx-note" class="hidden mb-3 px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 font-medium"></div>

        <div id="modal-trx-items" class="space-y-2 max-h-60 overflow-y-auto pr-1 mb-4"></div>

        <div class="border-t border-dashed border-gray-200 pt-3 flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500">Metode Pembayaran</span>
            <span id="modal-trx-method" class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase bg-gray-100 text-gray-700">-</span>
        </div>

        <div class="border-t border-dashed border-gray-200 pt-3 flex items-center justify-between mb-4">
            <span class="text-xs font-bold text-gray-600">Total Pembayaran</span>
            <span id="modal-trx-total" class="text-base font-extrabold text-[#D21F2B]">Rp 0</span>
        </div>

        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeTrxDetailModal()" class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-700">
                Tutup
            </button>
            <a id="modal-trx-struk-link" href="#" target="_blank"
               class="px-4 py-2 rounded-xl bg-[#D21F2B] hover:bg-[#b51924] text-white text-xs font-bold">
                Lihat Struk
            </a>
        </div>
    </div>
</div>

@include('owner.partials.setting-modal')

<script>
    function switchMonitoringTab(tab) {
        const isTrx = tab === 'transaksi';
        document.getElementById('panel-transaksi').classList.toggle('hidden', !isTrx);
        document.getElementById('panel-stok').classList.toggle('hidden', isTrx);

        const btnTrx = document.getElementById('tab-btn-transaksi');
        const btnStok = document.getElementById('tab-btn-stok');

        btnTrx.className = 'px-4 py-1.5 rounded-lg transition ' + (isTrx ? 'bg-white text-[#D21F2B] shadow-sm' : 'text-gray-600');
        btnStok.className = 'px-4 py-1.5 rounded-lg transition ' + (!isTrx ? 'bg-white text-[#D21F2B] shadow-sm' : 'text-gray-600');
    }

    function filterOwnerStok() {
        const kw = document.getElementById('owner-stok-search').value.toLowerCase().trim();
        const cat = document.getElementById('owner-stok-cat').value;
        const st = document.getElementById('owner-stok-status').value;
        const rows = document.querySelectorAll('#owner-stok-body .owner-stok-row');
        let idx = 1;

        rows.forEach(r => {
            const okSearch = r.getAttribute('data-search').includes(kw);
            const okCat = cat === 'all' || r.getAttribute('data-category') === cat;
            const okSt = st === 'all' || r.getAttribute('data-status') === st;
            if (okSearch && okCat && okSt) {
                r.style.display = '';
                r.querySelector('.stok-num').textContent = idx++;
            } else {
                r.style.display = 'none';
            }
        });
    }

    function openTrxDetailModal(trx) {
        document.getElementById('modal-trx-receipt').textContent = 'Nota ' + (trx.receipt_number || ('#' + trx.id));
        const kasirName = trx.cashier ? trx.cashier.name : 'Kasir';
        const meja = trx.table_number || 'Bawa Pulang';
        document.getElementById('modal-trx-meta').textContent = `${meja} • Kasir: ${kasirName}`;

        const noteEl = document.getElementById('modal-trx-note');
        if (trx.note) {
            noteEl.textContent = 'Catatan: ' + trx.note;
            noteEl.classList.remove('hidden');
        } else {
            noteEl.classList.add('hidden');
        }

        const container = document.getElementById('modal-trx-items');
        container.innerHTML = '';
        (trx.details || []).forEach(d => {
            const name = d.product ? d.product.name : 'Menu';
            const qty = d.quantity || 1;
            const sub = Number(d.subtotal || (d.price * qty));
            container.innerHTML += `
                <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-xl border border-gray-100 text-xs">
                    <div>
                        <p class="font-bold text-gray-800">${name} <span class="text-[#D21F2B]">${qty}x</span></p>
                        <p class="text-[11px] text-gray-400">@ Rp ${Number(d.price).toLocaleString('id-ID')}</p>
                    </div>
                    <span class="font-bold text-gray-900">Rp ${sub.toLocaleString('id-ID')}</span>
                </div>
            `;
        });

        const methodEl = document.getElementById('modal-trx-method');
            const isOpenTicket = ['open', 'saved'].includes(trx.status) && !trx.payment_method;
            if (isOpenTicket) {
                methodEl.textContent = 'Belum Bayar';
                methodEl.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase bg-amber-100 text-amber-700';
            } else if ((trx.payment_method || 'cash').toLowerCase() === 'qris') {
                methodEl.textContent = 'QRIS';
                methodEl.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase bg-sky-100 text-sky-700';
            } else {
                methodEl.textContent = 'CASH';
                methodEl.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase bg-emerald-100 text-emerald-700';
            }

        document.getElementById('modal-trx-total').textContent = 'Rp ' + Number(trx.total_amount).toLocaleString('id-ID');
        document.getElementById('modal-trx-struk-link').href = `/kasir/struk/${trx.id}`;

        const modal = document.getElementById('trx-detail-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeTrxDetailModal() {
        const modal = document.getElementById('trx-detail-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
</body>
</html>