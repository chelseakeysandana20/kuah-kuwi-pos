<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Opname Dapur - Kuah Kuwi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="max-w-6xl mx-auto px-4 py-6">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 mb-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-xl font-extrabold text-gray-900">Stock Opname Dapur</h1>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-red-50 text-[#D21F2B]">{{ $ingredients->count() }} Item Tetap</span>
                </div>
                <p class="text-xs text-gray-500 mt-1">Update jumlah stok riil & tanggal setiap hari. Item yang berstatus Habis otomatis muncul di layar Kasir.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('stok.report') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-gray-900 text-white hover:bg-gray-800 transition">
                    Lihat Report Matriks
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-white border border-gray-200 text-gray-600 hover:border-[#D21F2B] hover:text-[#D21F2B] transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold px-4 py-3 rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        <!-- Ringkasan Status -->
        <div class="grid grid-cols-3 gap-4 mb-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-semibold">Stok Aman</p>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-0.5">{{ $amanCount }}</p>
                </div>
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-semibold">Perlu Belanja</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-0.5">{{ $perluBelanjaCount }}</p>
                </div>
                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-semibold">Stok Habis (Alert Kasir)</p>
                    <p class="text-2xl font-extrabold text-[#D21F2B] mt-0.5">{{ $habisCount }}</p>
                </div>
                <span class="w-3 h-3 rounded-full bg-[#D21F2B]"></span>
            </div>
        </div>

        <!-- Form Update Harian -->
        <form action="{{ route('stok.bulk-update') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            @csrf
            <div class="p-4 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <label for="recorded_date" class="text-xs font-extrabold text-gray-700">Tanggal Update:</label>
                    <input type="date"
                           id="recorded_date"
                           name="recorded_date"
                           value="{{ $selectedDate }}"
                           onchange="window.location.href='{{ route('dapur.stok') }}?date=' + this.value"
                           class="bg-white border border-gray-300 rounded-xl px-3 py-1.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-[#D21F2B]">
                    <span class="text-[11px] text-gray-500">Isi angka (<code class="bg-gray-200 px-1 rounded">0</code>, <code class="bg-gray-200 px-1 rounded">2</code>, <code class="bg-gray-200 px-1 rounded">1/2</code>) atau teks (<code class="bg-gray-200 px-1 rounded">ada</code>, <code class="bg-gray-200 px-1 rounded">sapi 1 ayam 1</code>)</span>
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-red-700 shadow-sm transition cursor-pointer">
                    Simpan Update Stok
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-[11px] uppercase tracking-wider text-gray-500 bg-white">
                            <th class="py-3 px-4 w-12">No</th>
                            <th class="py-3 px-4">Nama Barang</th>
                            <th class="py-3 px-4 w-48">Jumlah Riil</th>
                            <th class="py-3 px-4 w-48">Status Sistem</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($ingredients as $item)
                            @php
                                $log = $logsByDate->get($item->id);
                                $qtyValue = $log ? $log->qty_text : $item->current_qty;
                                $statusValue = $log ? $log->status : $item->status;
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-2.5 px-4 text-xs font-bold text-gray-400">{{ $loop->iteration }}</td>
                                <td class="py-2.5 px-4 font-bold text-gray-800">{{ $item->name }}</td>
                                <td class="py-2.5 px-4">
                                    <input type="text"
                                           name="items[{{ $item->id }}][qty_text]"
                                           value="{{ $qtyValue }}"
                                           oninput="autoDetectStatus(this, 'status-{{ $item->id }}')"
                                           placeholder="Contoh: 2 / 0 / ada"
                                           class="w-full bg-white border border-gray-300 rounded-xl px-3 py-1.5 text-xs font-bold text-gray-900 focus:outline-none focus:border-[#D21F2B]">
                                </td>
                                <td class="py-2.5 px-4">
                                    <select id="status-{{ $item->id }}"
                                            name="items[{{ $item->id }}][status]"
                                            onchange="styleStatusSelect(this)"
                                            class="status-select w-full rounded-xl px-3 py-1.5 text-xs font-extrabold border focus:outline-none">
                                        <option value="aman" {{ $statusValue === 'aman' ? 'selected' : '' }}>Aman</option>
                                        <option value="perlu_belanja" {{ $statusValue === 'perlu_belanja' ? 'selected' : '' }}>Perlu Belanja</option>
                                        <option value="habis" {{ $statusValue === 'habis' ? 'selected' : '' }}>Habis</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 bg-gray-50 border-t border-gray-200 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-extrabold bg-[#D21F2B] text-white hover:bg-red-700 shadow-sm transition cursor-pointer">
                    Simpan Update Stok
                </button>
            </div>
        </form>
    </div>

    <script>
        function styleStatusSelect(el) {
            el.classList.remove(
                'bg-emerald-50', 'text-emerald-700', 'border-emerald-200',
                'bg-amber-50', 'text-amber-700', 'border-amber-200',
                'bg-red-50', 'text-[#D21F2B]', 'border-red-200'
            );

            if (el.value === 'habis') {
                el.classList.add('bg-red-50', 'text-[#D21F2B]', 'border-red-200');
            } else if (el.value === 'perlu_belanja') {
                el.classList.add('bg-amber-50', 'text-amber-700', 'border-amber-200');
            } else {
                el.classList.add('bg-emerald-50', 'text-emerald-700', 'border-emerald-200');
            }
        }

        function autoDetectStatus(input, selectId) {
            const val = input.value.trim().toLowerCase();
            const select = document.getElementById(selectId);
            if (!select || val === '') return;

            if (val === '0' || /\b0\b/.test(val) || val.includes('habis') || val.includes('gada')) {
                select.value = 'habis';
            } else if (['1', '0.5', '1/2', 'sedikit', 'dikit'].includes(val) || (!isNaN(val) && parseFloat(val) > 0 && parseFloat(val) <= 1)) {
                select.value = 'perlu_belanja';
            } else {
                select.value = 'aman';
            }

            styleStatusSelect(select);
        }

        document.querySelectorAll('.status-select').forEach(styleStatusSelect);
    </script>
</body>
</html>