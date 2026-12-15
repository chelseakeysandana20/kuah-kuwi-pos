<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Bahan - kasir.in | Kuah Kuwi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FA] h-screen overflow-hidden flex flex-col text-gray-800 antialiased">

    @include('owner.partials.sidebar', ['pageTitle' => 'Stok Bahan'])

    <!-- KONTEN UTAMA -->
    <main class="flex-1 px-6 py-4 overflow-y-auto space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-gray-900">Monitoring Stok Bahan</h2>
                <p class="text-[11px] font-medium text-gray-400 mt-0.5">Pantauan ketersediaan bahan baku dapur & daftar belanja</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="bg-white border border-gray-200 rounded-xl px-3 py-1.5 flex items-center gap-2 shadow-2xs">
                    <span class="text-[11px] font-bold text-gray-500">Tanggal:</span>
                    <input type="date"
                           value="{{ $selectedDate }}"
                           onchange="window.location.href='{{ route('owner.stok') }}?date=' + this.value"
                           class="text-xs font-extrabold text-[#D21F2B] bg-transparent focus:outline-none cursor-pointer">
                </div>

                <a href="{{ route('owner.stok.export', ['date' => $selectedDate]) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 shadow-2xs transition">
                    <svg class="w-3.5 h-3.5 text-[#D21F2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Export Stok</span>
                </a>

                <a href="{{ route('stok.report') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 shadow-2xs transition">
                    <svg class="w-3.5 h-3.5 text-[#D21F2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Report Matriks</span>
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-extrabold cursor-pointer">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- 4 KPI CARDS STOK -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
            <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">TOTAL BAHAN</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $ingredients->count() }}</p>
                <p class="text-[11px] font-semibold text-gray-400 mt-2">Daftar bahan baku</p>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">STOK AMAN</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $amanCount }}</p>
                <p class="text-[11px] font-bold text-emerald-600 mt-2">Tersedia di dapur</p>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">PERLU BELANJA</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $perluBelanjaCount }}</p>
                <p class="text-[11px] font-bold text-amber-600 mt-2">Stok menipis</p>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">STOK HABIS</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $habisCount }}</p>
                <p class="text-[11px] font-bold text-[#D21F2B] mt-2">Segera restock</p>
            </div>
        </div>

        <!-- TABEL MONITORING STOK -->
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-2xs overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                    <div class="relative w-full sm:w-64">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                        <input type="text"
                               id="search-stok-owner"
                               onkeyup="filterStokOwner()"
                               placeholder="Cari nama bahan..."
                               class="w-full pl-9 pr-3.5 py-2 bg-[#F8F9FA] border border-gray-200 rounded-xl text-xs font-medium text-gray-800 focus:bg-white focus:outline-none focus:border-[#D21F2B]">
                    </div>

                    <select id="filter-status-owner" onchange="filterStokOwner()" class="bg-[#F8F9FA] border border-gray-200 rounded-xl px-3.5 py-2 text-xs font-bold text-gray-700 focus:outline-none">
                        <option value="all">Semua Status</option>
                        <option value="habis">Habis</option>
                        <option value="perlu_belanja">Perlu Belanja</option>
                        <option value="aman">Aman</option>
                    </select>
                </div>

                <button type="button"
                        onclick="openAddIngredientModal()"
                        class="px-4 py-2 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-[#b81924] shadow-2xs transition cursor-pointer">
                    + Tambah Bahan
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FA] border-b border-gray-200/80 text-[10px] font-extrabold uppercase tracking-wider text-gray-400">
                            <th class="py-3 px-4 w-12 text-center">No</th>
                            <th class="py-3 px-4">Nama Bahan</th>
                            <th class="py-3 px-4 text-center">Jumlah Riil</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs">
                        @foreach ($ingredients as $index => $item)
                            @php
                                $log = $logsByDate->get($item->id);
                                $qtyValue = $log ? $log->qty_text : ($item->current_qty ?? '-');
                                $statusValue = $log ? $log->status : ($item->status ?? 'aman');
                            @endphp
                            <tr class="stok-owner-row hover:bg-gray-50/70 transition"
                                data-name="{{ strtolower($item->name) }}"
                                data-status="{{ $statusValue }}">
                                <td class="py-3 px-4 text-center font-bold text-gray-400">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-bold text-gray-900">{{ $item->name }}</td>
                                <td class="py-3 px-4 text-center font-extrabold text-gray-800">{{ $qtyValue !== '' ? $qtyValue : '-' }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold
                                        {{ $statusValue === 'habis' ? 'bg-red-50 text-[#D21F2B]' : ($statusValue === 'perlu_belanja' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ $statusValue === 'habis' ? 'Habis' : ($statusValue === 'perlu_belanja' ? 'Perlu Belanja' : 'Aman') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- MODAL TAMBAH BAHAN BARU -->
<div id="add-ingredient-modal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-[2px] items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6 relative">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3.5 mb-4">
            <h3 class="text-base font-extrabold text-gray-900">Tambah Bahan Baku</h3>
            <button type="button" onclick="closeAddIngredientModal()" class="text-gray-400 hover:text-gray-700 text-xl font-bold leading-none cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('owner.ingredients.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="new-ingredient-name" class="block text-xs font-bold text-gray-700 mb-1.5">Nama Bahan Baku</label>
                <input type="text"
                       id="new-ingredient-name"
                       name="name"
                       required
                       placeholder="Contoh: Kulit Gyoza"
                       class="w-full px-3.5 py-2.5 bg-[#F8F9FA] border border-gray-200 rounded-xl text-xs font-semibold text-gray-900 focus:bg-white focus:outline-none focus:border-[#D21F2B]">
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeAddIngredientModal()" class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#D21F2B] hover:bg-[#b81924] text-white text-xs font-extrabold transition shadow-2xs cursor-pointer">
                    Simpan Bahan
                </button>
            </div>
        </form>
    </div>
</div>

@include('owner.partials.setting-modal')

<script>
    function filterStokOwner() {
        const keyword = (document.getElementById('search-stok-owner')?.value || '').toLowerCase().trim();
        const statusFilter = document.getElementById('filter-status-owner')?.value || 'all';

        document.querySelectorAll('.stok-owner-row').forEach(row => {
            const name = row.getAttribute('data-name') || '';
            const status = row.getAttribute('data-status') || '';
            const matchName = name.includes(keyword);
            const matchStatus = statusFilter === 'all' || status === statusFilter;

            row.classList.toggle('hidden', !(matchName && matchStatus));
        });
    }

    function openAddIngredientModal() {
        const modal = document.getElementById('add-ingredient-modal');
        modal?.classList.remove('hidden');
        modal?.classList.add('flex');
        setTimeout(() => document.getElementById('new-ingredient-name')?.focus(), 50);
    }

    function closeAddIngredientModal() {
        const modal = document.getElementById('add-ingredient-modal');
        modal?.classList.add('hidden');
        modal?.classList.remove('flex');
    }
</script>
</body>
</html>