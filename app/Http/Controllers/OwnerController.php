<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function dashboard(Request $request)
    {
        $dbTz = config('app.timezone', 'UTC');
        $wibTz = 'Asia/Jakarta';

        $period = $request->get('period', 'hari_ini');
        $now = Carbon::now($wibTz);

        if ($period === 'minggu_ini') {
            $startDate = $now->copy()->startOfWeek()->timezone($dbTz);
            $endDate   = $now->copy()->endOfWeek()->timezone($dbTz);
            $prevStart = $now->copy()->subWeek()->startOfWeek()->timezone($dbTz);
            $prevEnd   = $now->copy()->subWeek()->endOfWeek()->timezone($dbTz);
        } elseif ($period === 'bulan_ini') {
            $startDate = $now->copy()->startOfMonth()->timezone($dbTz);
            $endDate   = $now->copy()->endOfMonth()->timezone($dbTz);
            $prevStart = $now->copy()->subMonth()->startOfMonth()->timezone($dbTz);
            $prevEnd   = $now->copy()->subMonth()->endOfMonth()->timezone($dbTz);
        } else {
            $startDate = $now->copy()->startOfDay()->timezone($dbTz);
            $endDate   = $now->copy()->endOfDay()->timezone($dbTz);
            $prevStart = $now->copy()->subDay()->startOfDay()->timezone($dbTz);
            $prevEnd   = $now->copy()->subDay()->endOfDay()->timezone($dbTz);
        }

        // Deteksi otomatis nama kolom nominal di tabel transactions
        $amountCol = Schema::hasColumn('transactions', 'total_amount') ? 'total_amount'
                   : (Schema::hasColumn('transactions', 'total_price') ? 'total_price' : 'total');

        // Deteksi otomatis nama kolom jumlah di tabel transaction_details
        $qtyCol = Schema::hasColumn('transaction_details', 'quantity') ? 'quantity' : 'qty';

        // Query transaksi lunas (abaikan yang berstatus 'open' / belum bayar)
        $ordersQuery = DB::table('transactions')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'open');

        $prevOrdersQuery = DB::table('transactions')
            ->whereBetween('created_at', [$prevStart, $prevEnd])
            ->where('status', '!=', 'open');

        // 1. Total Nota
        $totalNota     = (clone $ordersQuery)->count();
        $prevTotalNota = (clone $prevOrdersQuery)->count();
        $notaGrowth    = $this->calculateGrowth($totalNota, $prevTotalNota);

        // 2. Pendapatan Kotor
        $pendapatanKotor     = (clone $ordersQuery)->sum($amountCol);
        $prevPendapatanKotor = (clone $prevOrdersQuery)->sum($amountCol);
        $pendapatanGrowth    = $this->calculateGrowth($pendapatanKotor, $prevPendapatanKotor);

        // 3. Total Pesanan (Item Terjual)
        $transactionIds     = (clone $ordersQuery)->pluck('id');
        $prevTransactionIds = (clone $prevOrdersQuery)->pluck('id');

        $totalPesanan     = DB::table('transaction_details')->whereIn('transaction_id', $transactionIds)->sum($qtyCol);
        $prevTotalPesanan = DB::table('transaction_details')->whereIn('transaction_id', $prevTransactionIds)->sum($qtyCol);
        $pesananGrowth    = $this->calculateGrowth($totalPesanan, $prevTotalPesanan);

        // 4. Top Selling Items & Best Seller
        $topItems = DB::table('transaction_details')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereIn('transaction_details.transaction_id', $transactionIds)
            ->select('products.name', DB::raw("SUM(transaction_details.{$qtyCol}) as total_qty"))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $bestSeller = $topItems->first();

        // 5. Grafik Arus Penjualan & Pendapatan Per Jam (WIB)
        $ordersForChart = (clone $ordersQuery)->get()->map(function ($order) use ($dbTz, $wibTz) {
            $order->wib_hour = Carbon::parse($order->created_at, $dbTz)->timezone($wibTz)->hour;
            return $order;
        });

        // Rentang jam standar 11.00 - 23.00 WIB, otomatis melebar jika ada transaksi di luar jam tersebut
        $minHour = $ordersForChart->isNotEmpty() ? min(11, $ordersForChart->min('wib_hour')) : 11;
        $maxHour = $ordersForChart->isNotEmpty() ? max(23, $ordersForChart->max('wib_hour')) : 23;
        $hours = range($minHour, $maxHour);

        $hourLabels = [];
        $dineInData = [];
        $takeAwayData = [];

        $isTakeAway = function ($order) {
            $tipe = strtolower(trim((string) ($order->table_number ?? '')));
            return $tipe === ''
                || str_contains($tipe, 'takeaway')
                || str_contains($tipe, 'take away')
                || str_contains($tipe, 'bawa pulang');
        };

        foreach ($hours as $h) {
            $hourLabels[] = $h === 12 ? '12.00 (Makan Siang)' : sprintf('%02d.00', $h);

            $hourlyOrders = $ordersForChart->filter(fn($order) => $order->wib_hour === $h);

            $dineInSum   = $hourlyOrders->reject($isTakeAway)->sum($amountCol);
            $takeAwaySum = $hourlyOrders->filter($isTakeAway)->sum($amountCol);

            $dineInData[]   = (int) $dineInSum;
            $takeAwayData[] = (int) $takeAwaySum;
        }

        $totalDineIn   = array_sum($dineInData);
        $totalTakeAway = array_sum($takeAwayData);

        return view('owner.dashboard', compact(
            'period',
            'totalPesanan',
            'pesananGrowth',
            'totalNota',
            'notaGrowth',
            'pendapatanKotor',
            'pendapatanGrowth',
            'bestSeller',
            'topItems',
            'hourLabels',
            'dineInData',
            'takeAwayData',
            'totalDineIn',
            'totalTakeAway'
        ));
    }

    public function exportLaporan(Request $request)
    {
        $dbTz = config('app.timezone', 'UTC');
        $wibTz = 'Asia/Jakarta';

        $period = $request->get('period', 'hari_ini');
        $now = Carbon::now($wibTz);

        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $bulanSingkat = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        if ($period === 'minggu_ini') {
            $startWib     = $now->copy()->startOfWeek();
            $endWib       = $now->copy()->endOfWeek();
            $periodSlug   = 'mingguan';
            $jenisLaporan = 'Laporan Mingguan';
            $periodeTgl   = $startWib->format('d') . ' ' . $bulanSingkat[$startWib->month] . ' ' . $startWib->format('Y')
                          . ' - '
                          . $endWib->format('d') . ' ' . $bulanSingkat[$endWib->month] . ' ' . $endWib->format('Y');
        } elseif ($period === 'bulan_ini') {
            $startWib     = $now->copy()->startOfMonth();
            $endWib       = $now->copy()->endOfMonth();
            $periodSlug   = 'bulanan';
            $jenisLaporan = 'Laporan Bulanan';
            $periodeTgl   = $bulanIndo[$now->month] . ' ' . $now->format('Y');
        } else {
            $startWib     = $now->copy()->startOfDay();
            $endWib       = $now->copy()->endOfDay();
            $periodSlug   = 'harian';
            $jenisLaporan = 'Laporan Harian';
            $periodeTgl   = $now->format('d') . ' ' . $bulanIndo[$now->month] . ' ' . $now->format('Y');
        }

        $startDate = $startWib->copy()->timezone($dbTz);
        $endDate   = $endWib->copy()->timezone($dbTz);

        $amountCol = Schema::hasColumn('transactions', 'total_amount') ? 'total_amount'
                   : (Schema::hasColumn('transactions', 'total_price') ? 'total_price' : 'total');

        $qtyCol = Schema::hasColumn('transaction_details', 'quantity') ? 'quantity' : 'qty';

        $orders = DB::table('transactions')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'open')
            ->orderByDesc('created_at')
            ->get();

        $transactionIds = $orders->pluck('id');
        $detailsByTrx = DB::table('transaction_details')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereIn('transaction_details.transaction_id', $transactionIds)
            ->select(
                'transaction_details.transaction_id',
                'products.name',
                "transaction_details.{$qtyCol} as qty"
            )
            ->get()
            ->groupBy('transaction_id');

        $totalNota       = $orders->count();
        $totalItemSemua  = $detailsByTrx->flatten()->sum('qty');
        $pendapatanKotor = $orders->sum($amountCol);

        $filename = "laporan-kuahkuwi-{$periodSlug}-" . $now->format('Ymd') . ".csv";

        $headers = [
            "Content-Type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($orders, $detailsByTrx, $amountCol, $dbTz, $wibTz, $jenisLaporan, $periodeTgl, $totalNota, $totalItemSemua, $pendapatanKotor, $now) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            $sep = ';';

            // Blok Ringkasan
            fputcsv($file, ['LAPORAN PENJUALAN KUAH KUWI'], $sep);
            fputcsv($file, ['Jenis Laporan', $jenisLaporan], $sep);
            fputcsv($file, ['Periode', $periodeTgl], $sep);
            fputcsv($file, ['Waktu Unduh', $now->format('d-m-Y H:i') . ' WIB'], $sep);
            fputcsv($file, ['Total Nota', $totalNota], $sep);
            fputcsv($file, ['Total Pesanan (Item)', $totalItemSemua], $sep);
            fputcsv($file, ['Pendapatan Kotor (Rp)', $pendapatanKotor], $sep);
            fputcsv($file, [], $sep);

            // Header Tabel Utama
            fputcsv($file, [
                'ID Nota',
                'No. Struk',
                'Waktu Transaksi (WIB)',
                'Meja / Tipe',
                'Metode Pembayaran',
                'Rincian Menu',
                'Jumlah Item',
                'Total (Rp)',
            ], $sep);

            foreach ($orders as $order) {
                $waktuWib    = Carbon::parse($order->created_at, $dbTz)->timezone($wibTz)->format('d-m-Y H:i:s');
                $tipePesanan = !empty($order->table_number) ? $order->table_number : 'Takeaway';

                $items = $detailsByTrx->get($order->id, collect());
                $rincianMenu = $items->map(fn($item) => "{$item->name} ({$item->qty}x)")->implode(', ');
                $jumlahItem  = $items->sum('qty');

                fputcsv($file, [
                    '#' . $order->id,
                    $order->receipt_number ?? '-',
                    $waktuWib,
                    $tipePesanan,
                    strtoupper($order->payment_method ?? '-'),
                    $rincianMenu ?: '-',
                    $jumlahItem,
                    $order->{$amountCol} ?? 0,
                ], $sep);
            }

            // Baris Total Bawah
            fputcsv($file, [], $sep);
            fputcsv($file, [
                'TOTAL',
                '',
                '',
                '',
                '',
                '',
                $totalItemSemua,
                $pendapatanKotor,
            ], $sep);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}