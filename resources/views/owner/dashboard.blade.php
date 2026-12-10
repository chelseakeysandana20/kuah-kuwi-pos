<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=2') }}">
    <title>Owner Dashboard - kasir.in | Kuah Kuwi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=2') }}">
</head>
<body class="bg-[#F8F9FA] h-screen overflow-hidden flex flex-col text-gray-800">

    @include('owner.partials.sidebar', ['pageTitle' => 'Dashboard'])

    <!-- Konten Utama -->
    <main class="flex-1 px-6 py-4 overflow-y-auto">
        <!-- Header Overview & Filter -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Dashboard Overview</h2>
                <p class="text-[11px] text-gray-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Diperbarui {{ now('Asia/Jakarta')->format('H:i') }} WIB
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <!-- Tab Periode -->
                <div class="bg-gray-200/80 p-1 rounded-xl flex items-center text-xs font-semibold">
                    <a href="{{ route('owner.dashboard', ['period' => 'hari_ini']) }}"
                       class="px-3.5 py-1 rounded-lg transition {{ $period === 'hari_ini' ? 'bg-white text-[#D21F2B] shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        Hari Ini
                    </a>
                    <a href="{{ route('owner.dashboard', ['period' => 'minggu_ini']) }}"
                       class="px-3.5 py-1 rounded-lg transition {{ $period === 'minggu_ini' ? 'bg-white text-[#D21F2B] shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        Minggu Ini
                    </a>
                    <a href="{{ route('owner.dashboard', ['period' => 'bulan_ini']) }}"
                       class="px-3.5 py-1 rounded-lg transition {{ $period === 'bulan_ini' ? 'bg-white text-[#D21F2B] shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        Bulan Ini
                    </a>
                </div>

                <!-- Tombol Ekspor Laporan -->
                <a href="{{ route('owner.export', ['period' => $period]) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 shadow-sm transition">
                    <svg class="w-3.5 h-3.5 text-[#D21F2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span>Ekspor Laporan</span>
                </a>
            </div>
        </div>

        <!-- Baris Status Operasional Lintas Divisi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3.5">
            <a href="{{ route('owner.monitoring', ['tab' => 'stok']) }}"
               class="bg-white px-4 py-2.5 rounded-xl border {{ ($stokHabisCount + $stokKritisCount) > 0 ? 'border-red-200 bg-red-50/40' : 'border-gray-200' }} flex items-center justify-between hover:border-[#D21F2B] transition">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full {{ $stokHabisCount > 0 ? 'bg-[#D21F2B] animate-pulse' : ($stokKritisCount > 0 ? 'bg-amber-500' : 'bg-emerald-500') }}"></span>
                    <span class="text-xs font-bold text-gray-700">Stok Dapur:</span>
                    <span class="text-xs font-semibold {{ $stokHabisCount > 0 ? 'text-[#D21F2B]' : 'text-gray-600' }}">
                        {{ $stokHabisCount }} Habis • {{ $stokKritisCount }} Menipis
                    </span>
                </div>
                <span class="text-[11px] font-bold text-[#D21F2B]">Cek Stok →</span>
            </a>

            <a href="{{ route('owner.monitoring', ['tab' => 'transaksi', 'status' => 'open']) }}"
               class="bg-white px-4 py-2.5 rounded-xl border border-gray-200 flex items-center justify-between hover:border-[#D21F2B] transition">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full {{ $openTicketCount > 0 ? 'bg-amber-500' : 'bg-gray-300' }}"></span>
                    <span class="text-xs font-bold text-gray-700">Open Ticket Kasir:</span>
                    <span class="text-xs font-semibold text-gray-600">{{ $openTicketCount }} Meja Aktif</span>
                </div>
                <span class="text-[11px] font-bold text-[#D21F2B]">Audit Nota →</span>
            </a>

            <a href="{{ route('owner.menu') }}"
               class="bg-white px-4 py-2.5 rounded-xl border border-gray-200 flex items-center justify-between hover:border-[#D21F2B] transition">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full {{ $menuNonaktifCount > 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                    <span class="text-xs font-bold text-gray-700">Katalog Menu:</span>
                    <span class="text-xs font-semibold text-gray-600">{{ $menuNonaktifCount }} Menu Nonaktif</span>
                </div>
                <span class="text-[11px] font-bold text-[#D21F2B]">Kelola →</span>
            </a>
        </div>

        <!-- 4 Kartu KPI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 mb-3.5">
            <!-- Total Pesanan -->
            <div class="bg-white p-3.5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Total Pesanan</p>
                        <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ number_format($totalPesanan, 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-red-50 text-[#D21F2B] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $pesananGrowth >= 0 ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">
                        {{ $pesananGrowth >= 0 ? '↗ +' : '↘ ' }}{{ $pesananGrowth }}%
                    </span>
                </div>
            </div>

            <!-- Total Nota -->
            <div class="bg-white p-3.5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Total Nota</p>
                        <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ number_format($totalNota, 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-red-50 text-[#D21F2B] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $notaGrowth >= 0 ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">
                        {{ $notaGrowth >= 0 ? '↗ +' : '↘ ' }}{{ $notaGrowth }}%
                    </span>
                </div>
            </div>

            <!-- Pendapatan Kotor + Rincian Cash/QRIS + Target Harian -->
            <div class="bg-white p-3.5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Pendapatan Kotor</p>
                        <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">Rp{{ number_format($pendapatanKotor, 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-red-50 text-[#D21F2B] flex items-center justify-center font-bold text-xs">
                        Rp
                    </div>
                </div>

                <!-- Rincian Nominal Cash & QRIS -->
                <div class="grid grid-cols-2 gap-1.5 my-2 pt-2 border-t border-gray-100">
                    <div class="bg-emerald-50/70 border border-emerald-100 rounded-lg px-2 py-1">
                        <div class="flex items-center justify-between text-[9px] font-bold text-emerald-700">
                            <span>CASH</span>
                            <span>{{ $countCash ?? 0 }}x</span>
                        </div>
                        <p class="text-[11px] font-extrabold text-emerald-900 truncate">
                            Rp{{ number_format($totalCash ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="bg-sky-50/70 border border-sky-100 rounded-lg px-2 py-1">
                        <div class="flex items-center justify-between text-[9px] font-bold text-sky-700">
                            <span>QRIS</span>
                            <span>{{ $countQris ?? 0 }}x</span>
                        </div>
                        <p class="text-[11px] font-extrabold text-sky-900 truncate">
                            Rp{{ number_format($totalQris ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between text-[10px] font-semibold text-gray-500 mb-0.5">
                        <span>Target Harian</span>
                        <span id="target-percent-label" class="text-[#D21F2B] font-bold">0%</span>
                    </div>
                    <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div id="target-progress-bar" class="h-full bg-[#D21F2B] rounded-full transition-all" style="width: 0%"></div>
                    </div>
                    <p id="target-nominal-label" class="text-[10px] text-gray-400 mt-0.5">Target: Rp 1.500.000</p>
                </div>
            </div>

            <!-- Best Seller -->
            <div class="bg-white p-3.5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Best Seller</p>
                    <h3 class="text-sm font-bold text-gray-900 mt-1 line-clamp-1">
                        {{ $bestSeller ? $bestSeller->name : 'Belum ada data' }}
                    </h3>
                </div>
                <p class="text-base font-extrabold text-[#D21F2B] mt-2">
                    {{ $bestSeller ? $bestSeller->total_qty . ' pesanan' : '0 pesanan' }}
                </p>
            </div>
        </div>

        <!-- Baris Bawah: Grafik & Top Selling Items -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3.5">
            <!-- Grafik Arus Penjualan & Pendapatan Per Jam -->
            <div class="lg:col-span-2 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <h3 class="text-sm font-bold text-gray-900">Arus Penjualan & Pendapatan Per Jam</h3>

                    <div class="flex items-center gap-4 text-[11px]">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#D21F2B]"></span>
                            <span class="font-semibold text-gray-700">Makan di Tempat</span>
                            <span class="text-gray-400">(Rp{{ number_format($totalDineIn, 0, ',', '.') }})</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#590D12]"></span>
                            <span class="font-semibold text-gray-700">Bawa Pulang</span>
                            <span class="text-gray-400">(Rp{{ number_format($totalTakeAway, 0, ',', '.') }})</span>
                        </div>
                    </div>
                </div>

                <div class="h-44">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Top Selling Items -->
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-bold text-gray-900">Top selling items</h3>
                    <span class="text-xs font-semibold text-[#D21F2B]">Top {{ $topItems->count() }}</span>
                </div>

                <div class="space-y-1.5 flex-1">
                    @forelse($topItems as $index => $item)
                        <div class="flex items-center justify-between gap-2.5 pb-1.5 border-b border-gray-100 last:border-b-0 last:pb-0">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-7 h-7 rounded-lg bg-red-50 text-[#D21F2B] font-extrabold text-[11px] flex items-center justify-center shrink-0">
                                    #{{ $index + 1 }}
                                </div>
                                <p class="text-xs font-bold text-gray-800 leading-snug truncate">
                                    {{ $item->name }}
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-xs font-extrabold text-gray-900">{{ $item->total_qty }}</span>
                                <span class="text-[10px] text-gray-400">porsi</span>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex items-center justify-center text-xs text-gray-400 italic py-6">
                            Belum ada transaksi pada periode ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</div>

@include('owner.partials.setting-modal')

<script>
    const revenueCurrent = {{ (int) $pendapatanKotor }};

    function updateTargetProgress() {
        const target = Number(localStorage.getItem('owner_daily_target') || 1500000);
        const pct = target > 0 ? Math.min(100, Math.round((revenueCurrent / target) * 100)) : 0;
        document.getElementById('target-percent-label').innerText = pct + '%';
        document.getElementById('target-progress-bar').style.width = pct + '%';
        document.getElementById('target-nominal-label').innerText = 'Target: Rp ' + target.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', updateTargetProgress);

    const ctx = document.getElementById('salesChart').getContext('2d');
    const redGradient = ctx.createLinearGradient(0, 0, 0, 200);
    redGradient.addColorStop(0, 'rgba(210, 31, 43, 0.25)');
    redGradient.addColorStop(1, 'rgba(210, 31, 43, 0.0)');

    const darkGradient = ctx.createLinearGradient(0, 0, 0, 200);
    darkGradient.addColorStop(0, 'rgba(89, 13, 18, 0.22)');
    darkGradient.addColorStop(1, 'rgba(89, 13, 18, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($hourLabels),
            datasets: [
                {
                    label: 'Makan di Tempat',
                    data: @json($dineInData),
                    borderColor: '#D21F2B',
                    backgroundColor: redGradient,
                    borderWidth: 2.5,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 2.5,
                    pointHoverRadius: 5
                },
                {
                    label: 'Bawa Pulang',
                    data: @json($takeAwayData),
                    borderColor: '#590D12',
                    backgroundColor: darkGradient,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 2.5,
                    pointHoverRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1F2937',
                    padding: 10,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10 }, color: '#6B7280' }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#F3F4F6' },
                    ticks: {
                        font: { size: 10 },
                        color: '#9CA3AF',
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
</body>
</html>