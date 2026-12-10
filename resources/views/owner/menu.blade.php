<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
    <title>Kelola Menu & Harga - kasir.in | Kuah Kuwi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
</head>
<body class="bg-[#F8F9FA] h-screen overflow-hidden flex flex-col text-gray-800">

    @include('owner.partials.sidebar', ['pageTitle' => 'Kelola Menu & Harga'])

    <main class="flex-1 px-6 py-4 overflow-y-auto">
        @if (session('success'))
            <div class="mb-3 px-4 py-2.5 rounded-xl bg-green-50 border border-green-200 text-green-700 text-xs font-semibold flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-3 px-4 py-2.5 rounded-xl bg-red-50 border border-red-200 text-[#D21F2B] text-xs font-semibold flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">&times;</button>
            </div>
        @endif

        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3.5">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Katalog Menu & Harga</h2>
                <p class="text-[11px] text-gray-500">Perubahan harga & status menu otomatis tersinkron ke layar POS Kasir</p>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" onclick="openCategoryModal()"
                        class="px-3.5 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-xs font-bold text-gray-700 shadow-sm transition">
                    + Kategori
                </button>
                <button type="button" onclick="openMenuModal()"
                        class="px-4 py-2 rounded-xl bg-[#D21F2B] hover:bg-[#b51924] text-white text-xs font-bold shadow-sm transition">
                    + Tambah Menu
                </button>
            </div>
        </div>

        <!-- 4 Kartu KPI Menu -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-3.5">
            <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-blue-700">Total Menu</p>
                <div class="flex items-baseline gap-1.5 mt-1">
                    <span class="text-2xl font-extrabold text-gray-900">{{ $totalMenu }}</span>
                    <span class="text-[11px] text-gray-400">Item</span>
                </div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Menu Aktif (Tampil di Kasir)</p>
                <div class="flex items-baseline gap-1.5 mt-1">
                    <span id="kpi-menu-aktif" class="text-2xl font-extrabold text-gray-900">{{ $menuAktif }}</span>
                    <span class="text-[11px] text-gray-400">Item</span>
                </div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#D21F2B]">Nonaktif / Habis</p>
                <div class="flex items-baseline gap-1.5 mt-1">
                    <span id="kpi-menu-nonaktif" class="text-2xl font-extrabold text-gray-900">{{ $menuNonaktif }}</span>
                    <span class="text-[11px] text-gray-400">Item</span>
                </div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Total Kategori</p>
                <div class="flex items-baseline gap-1.5 mt-1">
                    <span class="text-2xl font-extrabold text-gray-900">{{ $totalKategori }}</span>
                    <span class="text-[11px] text-gray-400">Kategori</span>
                </div>
            </div>
        </div>

        <!-- Toolbar Filter Instan -->
        <div class="bg-white p-3 rounded-2xl border border-gray-200 shadow-sm mb-3.5 flex flex-wrap items-center gap-2.5">
            <div class="relative flex-1 min-w-[200px]">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" id="menu-search-input" onkeyup="filterMenuTable()" placeholder="Cari nama menu..."
                       class="w-full pl-9 pr-3 py-1.5 rounded-xl bg-gray-100 focus:bg-white border border-transparent focus:border-[#D21F2B] focus:outline-none text-xs transition">
            </div>

            <select id="menu-category-filter" onchange="filterMenuTable()"
                    class="px-3.5 py-1.5 rounded-xl bg-gray-100 text-xs font-semibold text-gray-700 focus:outline-none cursor-pointer">
                <option value="all">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->products_count }})</option>
                @endforeach
            </select>

            <select id="menu-status-filter" onchange="filterMenuTable()"
                    class="px-3.5 py-1.5 rounded-xl bg-gray-100 text-xs font-semibold text-gray-700 focus:outline-none cursor-pointer">
                <option value="all">Semua Status</option>
                <option value="1">Aktif di Kasir</option>
                <option value="0">Nonaktif / Habis</option>
            </select>
        </div>

        <!-- Tabel Daftar Menu -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#590D12] text-white text-[11px] font-bold uppercase tracking-wider">
                            <th class="py-3 px-4 text-center w-12">NO</th>
                            <th class="py-3 px-4">NAMA MENU</th>
                            <th class="py-3 px-4">KATEGORI</th>
                            <th class="py-3 px-4 text-right">HARGA JUAL</th>
                            <th class="py-3 px-4 text-center">TAMPIL DI KASIR</th>
                            <th class="py-3 px-4 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="menu-table-body" class="divide-y divide-gray-100 text-xs">
                        @forelse ($products as $product)
                            <tr class="menu-row hover:bg-red-50/30 transition"
                                data-name="{{ strtolower($product->name) }}"
                                data-category="{{ $product->category_id }}"
                                data-status="{{ $product->is_available ? '1' : '0' }}">
                                <td class="row-num py-3 px-4 text-center font-semibold text-gray-400">{{ $loop->iteration }}</td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-gray-900">{{ $product->name }}</p>
                                    @if ($product->description && $product->description !== 'Menu Kuah Kuwi')
                                        <p class="text-[11px] text-gray-400">{{ $product->description }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 font-semibold text-[11px]">
                                        {{ $product->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-extrabold text-gray-900">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <button type="button" onclick="toggleAvailability({{ $product->id }}, this)"
                                            class="toggle-btn px-3 py-1 rounded-full text-[11px] font-bold transition {{ $product->is_available ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-red-100 text-[#D21F2B] hover:bg-red-200' }}">
                                        {{ $product->is_available ? '● Aktif' : '○ Nonaktif' }}
                                    </button>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick='openEditMenuModal(@json($product))'
                                                class="px-3 py-1 rounded-lg border border-gray-200 hover:border-[#D21F2B] hover:text-[#D21F2B] font-bold text-[11px] transition">
                                            Edit
                                        </button>
                                        <form action="{{ route('owner.menu.destroy', $product->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus menu {{ $product->name }} secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-[#D21F2B] text-[#D21F2B] hover:text-white font-bold text-[11px] transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-gray-400 italic">Belum ada data menu.</td>
                            </tr>
                        @endforelse
                        <tr id="menu-empty-row" class="hidden">
                            <td colspan="6" class="py-10 text-center text-gray-400 italic">Menu yang dicari tidak ditemukan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal Tambah / Edit Menu -->
<div id="menu-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-[2px] items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
            <h3 id="menu-modal-title" class="text-sm font-extrabold text-gray-900">Tambah Menu Baru</h3>
            <button type="button" onclick="closeMenuModal()" class="text-gray-400 hover:text-gray-700 text-xl font-bold leading-none">&times;</button>
        </div>

        <form id="menu-form" action="{{ route('owner.menu.store') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <input type="hidden" id="menu-method-input" name="_method" value="POST">

            <div>
                <label class="block font-bold text-gray-700 mb-1">Nama Menu</label>
                <input type="text" id="menu-name" name="name" required placeholder="Contoh: Bakmi Kuah Spesial"
                       class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Kategori</label>
                    <select id="menu-category" name="category_id" required
                            class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Harga Jual (Rp)</label>
                    <input type="number" id="menu-price" name="price" required min="0" step="500" placeholder="15000"
                           class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Keterangan Singkat (Opsional)</label>
                <input type="text" id="menu-description" name="description" placeholder="Menu Kuah Kuwi"
                       class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
            </div>

            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-gray-50 border border-gray-200 cursor-pointer">
                <input type="checkbox" id="menu-available" name="is_available" checked class="w-4 h-4 accent-[#D21F2B]">
                <span class="font-bold text-gray-800">Tampilkan langsung di layar POS Kasir</span>
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeMenuModal()" class="px-4 py-2 rounded-xl border border-gray-300 font-bold text-gray-600 hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#D21F2B] hover:bg-[#b51924] text-white font-bold shadow-sm">
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="category-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-[2px] items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl p-6">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
            <h3 class="text-sm font-extrabold text-gray-900">Tambah Kategori Menu</h3>
            <button type="button" onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-700 text-xl font-bold leading-none">&times;</button>
        </div>

        <form action="{{ route('owner.category.store') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" required placeholder="Contoh: Dimsum / Snack"
                       class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Deskripsi (Opsional)</label>
                <input type="text" name="description" placeholder="Aneka pelengkap Kuah Kuwi"
                       class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 rounded-xl border border-gray-300 font-bold text-gray-600">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#D21F2B] text-white font-bold">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

@include('owner.partials.setting-modal')

<script>
    function filterMenuTable() {
        const keyword = document.getElementById('menu-search-input').value.toLowerCase().trim();
        const cat = document.getElementById('menu-category-filter').value;
        const status = document.getElementById('menu-status-filter').value;
        const rows = document.querySelectorAll('#menu-table-body .menu-row');
        let idx = 1;

        rows.forEach(row => {
            const matchName = row.getAttribute('data-name').includes(keyword);
            const matchCat = cat === 'all' || row.getAttribute('data-category') === cat;
            const matchStatus = status === 'all' || row.getAttribute('data-status') === status;

            if (matchName && matchCat && matchStatus) {
                row.style.display = '';
                row.querySelector('.row-num').textContent = idx++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('menu-empty-row').classList.toggle('hidden', idx > 1);
    }

    async function toggleAvailability(id, btn) {
        btn.disabled = true;
        try {
            const res = await fetch(`/owner/menu/${id}/toggle`, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const data = await res.json();
            if (data.success) {
                const row = btn.closest('tr');
                row.setAttribute('data-status', data.is_available ? '1' : '0');
                btn.className = 'toggle-btn px-3 py-1 rounded-full text-[11px] font-bold transition ' +
                    (data.is_available ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-red-100 text-[#D21F2B] hover:bg-red-200');
                btn.textContent = data.is_available ? '● Aktif' : '○ Nonaktif';

                document.getElementById('kpi-menu-aktif').textContent = data.aktifCount;
                document.getElementById('kpi-menu-nonaktif').textContent = data.nonaktifCount;
                filterMenuTable();
                showOwnerToast(data.is_available ? 'Menu diaktifkan di Kasir.' : 'Menu dinonaktifkan dari Kasir.');
            }
        } catch (e) {
            console.error(e);
        } finally {
            btn.disabled = false;
        }
    }

    function openMenuModal() {
        document.getElementById('menu-modal-title').textContent = 'Tambah Menu Baru';
        document.getElementById('menu-form').action = "{{ route('owner.menu.store') }}";
        document.getElementById('menu-method-input').value = 'POST';
        document.getElementById('menu-name').value = '';
        document.getElementById('menu-price').value = '';
        document.getElementById('menu-description').value = '';
        document.getElementById('menu-available').checked = true;

        const modal = document.getElementById('menu-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditMenuModal(product) {
        document.getElementById('menu-modal-title').textContent = 'Edit Menu & Harga';
        document.getElementById('menu-form').action = `/owner/menu/${product.id}`;
        document.getElementById('menu-method-input').value = 'PUT';
        document.getElementById('menu-name').value = product.name;
        document.getElementById('menu-category').value = product.category_id;
        document.getElementById('menu-price').value = product.price;
        document.getElementById('menu-description').value = product.description || '';
        document.getElementById('menu-available').checked = Boolean(product.is_available);

        const modal = document.getElementById('menu-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeMenuModal() {
        const modal = document.getElementById('menu-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openCategoryModal() {
        const modal = document.getElementById('category-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCategoryModal() {
        const modal = document.getElementById('category-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
</body>
</html>