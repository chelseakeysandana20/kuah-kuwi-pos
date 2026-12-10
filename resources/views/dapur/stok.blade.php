<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Bahan Dapur - Kuah Kuwi POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

<div class="min-h-screen flex">
    <!-- Backdrop Mobile -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

    <!-- SIDEBAR STAFF DAPUR -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white border-r border-gray-200 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <div>
            <!-- Brand -->
            <div class="h-16 px-6 flex items-center justify-between border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#D21F2B] text-white flex items-center justify-center font-extrabold text-sm shadow-sm">
                        KK
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-gray-900 leading-tight">Kuah Kuwi</p>
                        <p class="text-[11px] font-semibold text-gray-400">Panel Dapur</p>
                    </div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-gray-400 hover:text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Menu Navigasi -->
            <nav class="p-4 space-y-1.5">
                <p class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-gray-400 mb-2">Menu Dapur</p>

                <a href="{{ route('dapur.stok') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-extrabold transition {{ request()->routeIs('dapur.stok') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Stok Bahan</span>
                </a>

                <a href="{{ route('dapur.riwayat') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-extrabold transition {{ request()->routeIs('dapur.riwayat') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Riwayat</span>
                </a>
            </nav>
        </div>

        <!-- Profil & Tombol Keluar -->
        <div class="p-4 border-t border-gray-100 space-y-3">
            <div class="px-3 py-2 rounded-xl bg-gray-50 border border-gray-100">
                <p class="text-xs font-extrabold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                <p class="text-[11px] font-medium text-gray-400">Staff Dapur</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-extrabold text-red-600 hover:bg-red-50 transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- HEADER ATAS -->
        <header class="h-16 bg-white border-b border-gray-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-base lg:text-lg font-extrabold text-gray-900">Stok Bahan Dapur</h1>
                    <p class="text-[11px] text-gray-500 hidden sm:block">Perbarui jumlah riil bahan baku harian dengan tombol - / + atau ketik langsung</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <span class="hidden md:inline-block text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-1.5 rounded-xl">
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}
                </span>
                <a href="{{ route('stok.report') }}" class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-gray-900 text-white hover:bg-gray-800 transition flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Report Matriks</span>
                </a>
            </div>
        </header>

        <!-- BODY KONTEN -->
        <main class="p-4 lg:p-8 max-w-6xl w-full mx-auto space-y-5">
            @if (session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-extrabold">✕</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM UPDATE STOK HARIAN -->
            <form action="{{ route('stok.bulk-update') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Toolbar Tanggal, Pencarian, & Simpan -->
                <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="flex items-center gap-2">
                            <label for="recorded_date" class="text-xs font-extrabold text-gray-700">Tanggal:</label>
                            <input type="date"
                                   id="recorded_date"
                                   name="recorded_date"
                                   value="{{ $selectedDate }}"
                                   onchange="window.location.href='{{ route('dapur.stok') }}?date=' + this.value"
                                   class="bg-gray-50 border border-gray-300 rounded-xl px-3 py-1.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-[#D21F2B]">
                        </div>

                        <input type="text"
                               id="search-bahan"
                               onkeyup="filterBahan()"
                               placeholder="Cari nama bahan..."
                               class="bg-gray-50 border border-gray-300 rounded-xl px-3 py-1.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-[#D21F2B] w-48 sm:w-60">
                    </div>

                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-red-700 shadow-sm transition cursor-pointer">
                        Simpan Stok Hari Ini
                    </button>
                </div>

                <!-- Tabel Daftar Bahan Baku -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-500">
                                    <th class="py-3 px-4 w-12 text-center">No</th>
                                    <th class="py-3 px-4">Nama Bahan</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                    <th class="py-3 px-4 text-center">Jumlah Riil</th>
                                    <th class="py-3 px-4 text-center w-24">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-bahan" class="divide-y divide-gray-100 text-xs">
                                @foreach ($ingredients as $index => $item)
                                    @php
                                        $log = $logsByDate->get($item->id);
                                        $qtyValue = $log ? $log->qty_text : ($item->current_qty ?? '');
                                        $statusValue = $log ? $log->status : ($item->status ?? 'aman');
                                    @endphp
                                    <tr class="bahan-row hover:bg-gray-50/70 transition" data-name="{{ strtolower($item->name) }}">
                                        <td class="py-3 px-4 text-center font-bold text-gray-400">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="py-3 px-4 font-bold text-gray-900">
                                            {{ $item->name }}
                                        </td>

                                        <td class="py-3 px-4 text-center">
                                            <span id="badge-{{ $item->id }}"
                                                  class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold
                                                  {{ $statusValue === 'habis' ? 'bg-red-100 text-red-700' : ($statusValue === 'perlu_belanja' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">
                                                {{ $statusValue === 'habis' ? 'Habis' : ($statusValue === 'perlu_belanja' ? 'Perlu Belanja' : 'Aman') }}
                                            </span>
                                        </td>

                                        <td class="py-3 px-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button type="button"
                                                        onclick="adjustQty({{ $item->id }}, -1)"
                                                        class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-red-100 text-gray-700 hover:text-[#D21F2B] font-extrabold text-sm flex items-center justify-center transition cursor-pointer select-none">
                                                    &minus;
                                                </button>

                                                <input type="text"
                                                       id="qty-{{ $item->id }}"
                                                       name="items[{{ $item->id }}][qty_text]"
                                                       value="{{ $qtyValue }}"
                                                       oninput="updateStatusBadge({{ $item->id }}, this.value)"
                                                       placeholder="0 / ada"
                                                       class="w-24 text-center bg-gray-50 border border-gray-300 rounded-xl py-1.5 px-2 text-xs font-extrabold text-gray-900 focus:bg-white focus:outline-none focus:border-[#D21F2B]">

                                                <button type="button"
                                                        onclick="adjustQty({{ $item->id }}, 1)"
                                                        class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-emerald-100 text-gray-700 hover:text-emerald-700 font-extrabold text-sm flex items-center justify-center transition cursor-pointer select-none">
                                                    +
                                                </button>
                                            </div>
                                        </td>

                                        <td class="py-3 px-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <!-- Icon Edit -->
                                                <button type="button"
                                                        onclick="openEditModal({{ $item->id }}, @js($item->name))"
                                                        title="Edit nama bahan"
                                                        class="p-2 rounded-xl text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </button>

                                                <!-- Icon Tempat Sampah -->
                                                <button type="button"
                                                        onclick="confirmDeleteIngredient({{ $item->id }}, @js($item->name))"
                                                        title="Hapus bahan"
                                                        class="p-2 rounded-xl text-gray-500 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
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
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-red-700 shadow-sm transition cursor-pointer">
                        Simpan Stok Hari Ini
                    </button>
                </div>
            </form>
        </main>
    </div>
</div>

<!-- MODAL EDIT NAMA BAHAN (Di luar form utama agar tidak nested form) -->
<div id="edit-modal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-gray-900">Edit Nama Bahan</h3>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-700 font-bold">✕</button>
        </div>

        <form id="edit-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Bahan Baku</label>
                <input type="text" id="edit-name-input" name="name" required
                       class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-gray-900 focus:outline-none focus:border-[#D21F2B]">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl text-xs font-bold bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-red-700 cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- FORM HAPUS TERSEMBUNYI -->
<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }

    function adjustQty(id, delta) {
        const input = document.getElementById('qty-' + id);
        const raw = input.value.trim();
        let nextVal;

        if (raw === '' || isNaN(Number(raw))) {
            nextVal = delta > 0 ? 1 : 0;
        } else {
            const current = parseFloat(raw);
            nextVal = Math.max(0, Math.round((current + delta) * 100) / 100);
        }

        input.value = nextVal;
        updateStatusBadge(id, String(nextVal));
    }

    function updateStatusBadge(id, val) {
        const badge = document.getElementById('badge-' + id);
        const normalized = val.trim().toLowerCase();

        let label = 'Aman';
        let classes = 'bg-emerald-100 text-emerald-700';

        if (['0', 'habis', 'kosong', '-', 'tidak ada', 'abis'].includes(normalized)) {
            label = 'Habis';
            classes = 'bg-red-100 text-red-700';
        } else if (normalized !== '' && !isNaN(Number(normalized))) {
            const num = parseFloat(normalized);
            if (num <= 0) {
                label = 'Habis';
                classes = 'bg-red-100 text-red-700';
            } else if (num <= 1) {
                label = 'Perlu Belanja';
                classes = 'bg-amber-100 text-amber-700';
            }
        } else if (normalized.includes('menipis') || normalized.includes('sedikit') || normalized.includes('kurang')) {
            label = 'Perlu Belanja';
            classes = 'bg-amber-100 text-amber-700';
        }

        badge.textContent = label;
        badge.className = 'inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold ' + classes;
    }

    function filterBahan() {
        const keyword = document.getElementById('search-bahan').value.toLowerCase();
        document.querySelectorAll('.bahan-row').forEach(row => {
            const name = row.getAttribute('data-name');
            row.style.display = name.includes(keyword) ? '' : 'none';
        });
    }

    function openEditModal(id, name) {
        const modal = document.getElementById('edit-modal');
        const form = document.getElementById('edit-form');
        const input = document.getElementById('edit-name-input');

        form.action = '/dapur/stok/ingredient/' + id;
        input.value = name;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        input.focus();
    }

    function closeEditModal() {
        const modal = document.getElementById('edit-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmDeleteIngredient(id, name) {
        if (confirm('Yakin ingin menghapus "' + name + '" dari daftar stok bahan?')) {
            const form = document.getElementById('delete-form');
            form.action = '/dapur/stok/ingredient/' + id;
            form.submit();
        }
    }
</script>
</body>
</html>