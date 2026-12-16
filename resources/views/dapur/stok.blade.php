<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Bahan - kasir.in | Kuah Kuwi</title>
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
                <h1 class="text-base sm:text-lg font-extrabold text-gray-900">Stok Bahan</h1>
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
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('dapur.riwayat') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Riwayat</span>
                </a>
            </nav>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-5">

            <!-- Section Heading & Controls -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Stok Bahan Overview</h2>
                    <p class="text-[11px] font-medium text-gray-400 flex items-center gap-1 mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Diperbarui {{ \Carbon\Carbon::now()->format('H:i') }} WIB • {{ auth()->user()->name }}</span>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="bg-white border border-gray-200 rounded-xl px-3 py-1.5 flex items-center gap-2 shadow-2xs">
                        <span class="text-[11px] font-bold text-gray-500">Tanggal:</span>
                        <input type="date"
                               id="date-picker-top"
                               value="{{ $selectedDate }}"
                               onchange="window.location.href='{{ route('dapur.stok') }}?date=' + this.value"
                               class="text-xs font-extrabold text-[#D21F2B] bg-transparent focus:outline-none cursor-pointer">
                    </div>

                    <a href="{{ route('stok.report') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 shadow-2xs transition">
                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Report Matriks</span>
                    </a>
                </div>
            </div>

            <!-- Alert Notifikasi -->
            @if (session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-extrabold">✕</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- 4 KPI CARDS -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs flex items-start justify-between">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">TOTAL BAHAN</p>
                        <p id="count-total" class="text-2xl font-extrabold text-gray-900 mt-1">{{ $ingredients->count() }}</p>
                        <p class="text-[11px] font-semibold text-gray-400 mt-2">Daftar bahan baku</p>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-red-50 text-[#D21F2B] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs flex items-start justify-between">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">STOK AMAN</p>
                        <p id="count-aman" class="text-2xl font-extrabold text-gray-900 mt-1">{{ $amanCount ?? $ingredients->where('status', 'aman')->count() }}</p>
                        <p class="text-[11px] font-semibold text-emerald-600 mt-2">Tersedia di dapur</p>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs flex items-start justify-between">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">PERLU BELANJA</p>
                        <p id="count-belanja" class="text-2xl font-extrabold text-gray-900 mt-1">{{ $perluBelanjaCount ?? $ingredients->where('status', 'perlu_belanja')->count() }}</p>
                        <p class="text-[11px] font-semibold text-amber-600 mt-2">Stok menipis</p>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs flex items-start justify-between">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">STOK HABIS</p>
                        <p id="count-habis" class="text-2xl font-extrabold text-gray-900 mt-1">{{ $habisCount ?? $ingredients->where('status', 'habis')->count() }}</p>
                        <p class="text-[11px] font-semibold text-[#D21F2B] mt-2">Segera restock</p>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-red-50 text-[#D21F2B] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- FORM UPDATE STOK HARIAN -->
            <form action="{{ route('stok.bulk-update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="recorded_date" value="{{ $selectedDate }}">

                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-2xs overflow-hidden">
                    <!-- Toolbar Pencarian & Simpan -->
                    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="relative w-full sm:w-72">
                            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                            <input type="text"
                                   id="search-bahan"
                                   onkeyup="filterBahan()"
                                   placeholder="Cari nama bahan..."
                                   class="w-full pl-9 pr-3.5 py-2 bg-[#F8F9FA] border border-gray-200 rounded-xl text-xs font-medium text-gray-800 focus:bg-white focus:outline-none focus:border-[#D21F2B]">
                        </div>

                        <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-[#b81924] shadow-2xs transition cursor-pointer">
                            Simpan Stok Hari Ini
                        </button>
                    </div>

                    <!-- Tabel Daftar Bahan -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F8F9FA] border-b border-gray-200/80 text-[10px] font-extrabold uppercase tracking-wider text-gray-400">
                                    <th class="py-3 px-4 w-12 text-center">No</th>
                                    <th class="py-3 px-4">Nama Bahan</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                    <th class="py-3 px-4 text-center">Jumlah Riil</th>
                                    <th class="py-3 px-4 text-center w-24">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-bahan" class="divide-y divide-gray-100 text-xs">
                                @foreach ($ingredients as $index =>$item)
                                    @php
                                        $log = ($logsByDate ?? collect())->get($item->id);
                                        $qtyValue =$log ? $log->qty_text : ($item->current_qty ?? '');
                                        $statusValue =$log ? $log->status : ($item->status ?? 'aman');
                                    @endphp
                                    <tr class="bahan-row hover:bg-gray-50/70 transition" data-name="{{ strtolower($item->name) }}">
                                        <td class="py-3 px-4 text-center font-bold text-gray-400">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="py-3 px-4 font-bold text-gray-900">
                                            {{ $item->name }}
                                        </td>

                                        <td class="py-3 px-4 text-center">
                                            <input type="hidden"
                                                   id="status-{{ $item->id }}"
                                                   name="items[{{ $item->id }}][status]"
                                                   value="{{ $statusValue }}">

                                            <span id="badge-{{ $item->id }}"
                                                  class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold
                                                  {{ $statusValue === 'habis' ? 'bg-red-50 text-[#D21F2B]' : ($statusValue === 'perlu_belanja' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                                {{ $statusValue === 'habis' ? 'Habis' : ($statusValue === 'perlu_belanja' ? 'Perlu Belanja' : 'Aman') }}
                                            </span>
                                        </td>

                                        <td class="py-3 px-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button type="button"
                                                        onclick="adjustQty({{ $item->id }}, -1)"
                                                        class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-[#D21F2B] font-extrabold text-sm flex items-center justify-center transition cursor-pointer select-none">
                                                    &minus;
                                                </button>

                                                <input type="text"
                                                       id="qty-{{ $item->id }}"
                                                       name="items[{{ $item->id }}][qty_text]"
                                                       value="{{ $qtyValue }}"
                                                       oninput="updateStatusBadge({{ $item->id }}, this.value)"
                                                       placeholder="0 / ada"
                                                       class="w-24 text-center bg-[#F8F9FA] border border-gray-200 rounded-xl py-1.5 px-2 text-xs font-extrabold text-gray-900 focus:bg-white focus:outline-none focus:border-[#D21F2B]">

                                                <button type="button"
                                                        onclick="adjustQty({{ $item->id }}, 1)"
                                                        class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-emerald-50 text-gray-700 hover:text-emerald-700 font-extrabold text-sm flex items-center justify-center transition cursor-pointer select-none">
                                                    +
                                                </button>
                                            </div>
                                        </td>

                                        <td class="py-3 px-4">
                                            <div class="flex items-center justify-center gap-1">
                                                <button type="button"
                                                        data-id="{{ $item->id }}"
                                                        data-name="{{ $item->name }}"
                                                        onclick="openEditModal(this)"
                                                        title="Edit nama bahan"
                                                        class="p-2 rounded-xl text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </button>

                                                <button type="button"
                                                        data-id="{{ $item->id }}"
                                                        data-name="{{ $item->name }}"
                                                        onclick="confirmDeleteIngredient(this)"
                                                        title="Hapus bahan"
                                                        class="p-2 rounded-xl text-gray-400 hover:text-[#D21F2B] hover:bg-red-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Simpan Bawah -->
                    <div class="p-4 border-t border-gray-100 bg-[#F8F9FA]/50 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-[#b81924] shadow-2xs transition cursor-pointer">
                            Simpan Stok Hari Ini
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <!-- MODAL EDIT NAMA BAHAN -->
    <div id="edit-modal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-[2px] items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6 relative">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3.5 mb-4">
                <h3 class="text-base font-extrabold text-gray-900">Edit Nama Bahan</h3>
                <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-700 text-xl font-bold leading-none cursor-pointer">&times;</button>
            </div>

            <form id="edit-ingredient-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit-ingredient-name" class="block text-xs font-bold text-gray-700 mb-1.5">Nama Bahan Baku</label>
                    <input type="text"
                           id="edit-ingredient-name"
                           name="name"
                           required
                           maxlength="100"
                           class="w-full px-3.5 py-2.5 bg-[#F8F9FA] border border-gray-200 rounded-xl text-xs font-bold text-gray-900 focus:bg-white focus:outline-none focus:border-[#D21F2B]">
                </div>

                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#D21F2B] hover:bg-[#b81924] text-white text-xs font-extrabold transition shadow-2xs cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- FORM HAPUS BAHAN (TERSEMBUNYI) -->
    <form id="delete-ingredient-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;

            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function filterBahan() {
            const keyword = (document.getElementById('search-bahan')?.value || '').toLowerCase().trim();
            document.querySelectorAll('.bahan-row').forEach(row => {
                const name = row.getAttribute('data-name') || '';
                row.classList.toggle('hidden', !name.includes(keyword));
            });
        }

        function adjustQty(id, delta) {
            const input = document.getElementById('qty-' + id);
            if (!input) return;

            const raw = input.value.trim();
            const parsed = parseFloat(raw.replace(',', '.'));
            let nextVal;

            if (raw === '' || isNaN(parsed)) {
                nextVal = delta > 0 ? 1 : 0;
            } else {
                nextVal = Math.max(0, Math.round((parsed + delta) * 100) / 100);
            }

            input.value = nextVal;
            updateStatusBadge(id, String(nextVal));
        }

        function resolveStatusFromQty(value) {
            const val = (value || '').trim().toLowerCase();
            const num = parseFloat(val.replace(',', '.'));

            // 1. Kondisi Habis: kosong, '-', 0, 'habis', 'kosong', atau angka <= 0
            if (
                val === '' ||
                val === '-' ||
                val === '0' ||
                val === 'habis' ||
                val === 'kosong' ||
                (!isNaN(num) && num <= 0)
            ) {
                return 'habis';
            }

            // 2. Kondisi Perlu Belanja: mengandung kata tipis/kurang/belanja, atau angka > 0 dan <= 1
            if (
                val.includes('belanja') ||
                val.includes('tipis') ||
                val.includes('sedikit') ||
                val.includes('kurang') ||
                (!isNaN(num) && num > 0 && num <= 1)
            ) {
                return 'perlu_belanja';
            }

            // 3. Kondisi Aman: tulisan 'ada', 'tersedia', atau angka > 1 (misal: 2, 3, dst.)
            return 'aman';
        }

        function updateStatusBadge(id, value) {
            const badge = document.getElementById('badge-' + id);
            const statusInput = document.getElementById('status-' + id);
            if (!badge) return;

            const status = resolveStatusFromQty(value);

            // Wajib update input hidden agar status terbaru ikut tersimpan ke database
            if (statusInput) {
                statusInput.value = status;
            }

            badge.className = 'inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold ' +
                (status === 'habis'
                    ? 'bg-red-50 text-[#D21F2B]'
                    : (status === 'perlu_belanja' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700'));

            badge.textContent = status === 'habis'
                ? 'Habis'
                : (status === 'perlu_belanja' ? 'Perlu Belanja' : 'Aman');

                recalculateSummaryCards();
        }

        // Sinkronkan ulang seluruh badge & input hidden saat halaman dibuka
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('input[id^="qty-"]').forEach(input => {
                const id = input.id.replace('qty-', '');
                updateStatusBadge(id, input.value);
            });
        });

        function closeEditModal() {
            const modal = document.getElementById('edit-modal');
            if (!modal) return;

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function confirmDeleteIngredient(button) {
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name') || 'bahan ini';

            if (!confirm(`Yakin ingin menghapus "${name}" dari daftar stok bahan?`)) {
                return;
            }

            const form = document.getElementById('delete-ingredient-form');
            if (!form) return;

            form.action = deleteUrlTemplate.replace('__ID__', id);
            form.submit();
        }

        function recalculateSummaryCards() {
            const statusInputs = document.querySelectorAll('input[id^="status-"]');
            let total = 0;
            let aman = 0;
            let belanja = 0;
            let habis = 0;

            statusInputs.forEach(input => {
                total++;
                if (input.value === 'aman') {
                    aman++;
                } else if (input.value === 'perlu_belanja') {
                    belanja++;
                } else {
                    habis++;
                }
            });

            const elTotal = document.getElementById('count-total');
            const elAman = document.getElementById('count-aman');
            const elBelanja = document.getElementById('count-belanja');
            const elHabis = document.getElementById('count-habis');

            if (elTotal) elTotal.textContent = total;
            if (elAman) elAman.textContent = aman;
            if (elBelanja) elBelanja.textContent = belanja;
            if (elHabis) elHabis.textContent = habis;
        }
    </script>
</body>
</html>