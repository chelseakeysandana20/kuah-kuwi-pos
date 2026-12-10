<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Stock Opname Dapur - Kuah Kuwi</title>
    <script src="https://cdn.tailwindcss.com"></script>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="max-w-full mx-auto px-4 py-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 mb-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-gray-900">Report Stock Opname Dapur</h1>
                <p class="text-xs text-gray-500 mt-0.5">Periode: <span class="font-bold text-gray-800">{{ $monthLabel }}</span></p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form method="GET" action="{{ route('stok.report') }}" class="flex items-center gap-2">
                    <input type="month" name="month" value="{{ $monthInput }}" onchange="this.form.submit()"
                           class="bg-white border border-gray-300 rounded-xl px-3 py-2 text-xs font-bold text-gray-800">
                </form>

                <a href="{{ route('stok.report', ['month' => $monthInput, 'export' => 'excel']) }}"
                   class="px-4 py-2 rounded-xl text-xs font-extrabold bg-emerald-600 text-white hover:bg-emerald-700 transition">
                    Download Excel (.xls)
                </a>

                <a href="{{ url()->previous() }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold bg-white border border-gray-200 text-gray-700 hover:border-[#D21F2B] hover:text-[#D21F2B] transition">
                    Kembali
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-x-auto">
            <table class="w-full border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-900 text-white">
                        <th rowspan="2" class="py-3 px-3 border border-gray-700 text-center w-10 sticky left-0 bg-gray-900 z-20">NO</th>
                        <th rowspan="2" class="py-3 px-4 border border-gray-700 text-left min-w-[200px] sticky left-10 bg-gray-900 z-20">NAMA BARANG</th>
                        <th colspan="{{ max($dates->count(), 1) }}" class="py-2 px-3 border border-gray-700 text-center tracking-wider">TANGGAL</th>
                    </tr>
                    <tr class="bg-gray-800 text-gray-100">
                        @forelse($dates as $date)
                            <th class="py-2 px-3 border border-gray-700 text-center whitespace-nowrap font-bold">
                                {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                            </th>
                        @empty
                            <th class="py-2 px-4 border border-gray-700 text-center text-gray-400 italic">Belum ada data pada bulan ini</th>
                        @endforelse
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($ingredients as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-3 border border-gray-200 text-center font-bold text-gray-400 sticky left-0 bg-white z-10">{{ $loop->iteration }}</td>
                            <td class="py-2 px-4 border border-gray-200 font-bold text-gray-800 sticky left-10 bg-white z-10 whitespace-nowrap">{{ $item->name }}</td>

                            @forelse($dates as $date)
                                @php
                                    $cell = $matrix[$item->id][$date] ?? null;
                                    $cellClass = 'text-gray-400';
                                    if ($cell) {
                                        if ($cell->status === 'habis') {
                                            $cellClass = 'bg-red-100 text-[#D21F2B] font-extrabold';
                                        } elseif ($cell->status === 'perlu_belanja') {
                                            $cellClass = 'bg-amber-100 text-amber-800 font-bold';
                                        } else {
                                            $cellClass = 'text-gray-800 font-semibold';
                                        }
                                    }
                                @endphp
                                <td class="py-2 px-3 border border-gray-200 text-center whitespace-nowrap {{ $cellClass }}">
                                    {{ $cell ? $cell->qty_text : '-' }}
                                </td>
                            @empty
                                <td class="py-2 px-4 border border-gray-200 text-center text-gray-400">-</td>
                            @endforelse
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>