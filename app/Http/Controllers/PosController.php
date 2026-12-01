<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
// Tambahan baru untuk fitur checkout:
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Ingredient;

class PosController extends Controller
{
    public function index(Request $request)
    {
    // Mengambil semua kategori untuk ditampilkan di sidebar
    $categories = Category::all();

    // Tentukan kategori aktif awal (default kategori pertama, misal: Noodle)
    $defaultCategory = $categories->first();
    $categoryId = $request->get('category_id') ?? ($defaultCategory ? $defaultCategory->id : null);

    // Ambil semua produk yang tersedia (is_available = 1) agar pindah tab tanpa reload halaman
    $products = Product::with('category')
        ->where('is_available', 1)
        ->get();

    // Hitung Rekap Penjualan Hari Ini untuk Modal Tutup Kasir
    $today = Carbon::today();
    $amountCol = Schema::hasColumn('transactions', 'total_amount') ? 'total_amount'
               : (Schema::hasColumn('transactions', 'total_price') ? 'total_price' : 'total');

    $todayTransactions = DB::table('transactions')
        ->whereDate('created_at', $today)
        ->where('status', '!=', 'open')
        ->get();

    $rekapHariIni = [
        'report_id'       => 'RPT' . $today->format('dmY'),
        'tanggal'         => $today->translatedFormat('d F Y'),
        'total_transaksi' => $todayTransactions->count(),
        'total_income'    => $todayTransactions->sum($amountCol),
        'total_cash'      => $todayTransactions->filter(fn($t) => strtolower($t->payment_method ?? '') === 'cash')->sum($amountCol),
        'total_qris'      => $todayTransactions->filter(fn($t) => strtolower($t->payment_method ?? '') === 'qris')->sum($amountCol),
    ];

    $habisIngredients = Ingredient::where('stock', '<=', 0)
        ->orderBy('name', 'asc')
        ->pluck('name');

    // Mengirim data ke view kasir/pos.blade.php
    return view('kasir.pos', compact('categories', 'products', 'categoryId', 'rekapHariIni', 'habisIngredients'));
    }

    // Fungsi baru untuk memproses pembayaran dan menyimpan ke database
    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            // Tambahkan validasi untuk nomor meja
            'table_number' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                $totalAmount += $product->price * $item['quantity'];
            }

            // Tentukan status transaksi (Apakah dari tombol "Simpan" atau "Bayar")
            $statusTransaksi = $request->status == 'saved' ? 'saved' : 'paid';

            // 1. Simpan ke tabel transactions
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'receipt_number' => 'KK-' . strtoupper(Str::random(6)), 
                'total_amount' => $totalAmount,
                'note' => $request->note,
                'table_number' => $request->table_number, // Simpan nomor meja
                'status'         => $statusTransaksi,
                'payment_method' => $statusTransaksi === 'paid' ? ($request->payment_method ?? 'CASH') : null,
            ]);

            // 2. Simpan ke tabel transaction_details
            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['quantity'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses! No Nota: ' . $transaction->receipt_number,
                'transaction_id' => $transaction->id 
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cetakStruk($id)
    {
        $transaction = Transaction::with('details.product')->findOrFail($id);

        $dbTz  = config('app.timezone', 'UTC');
        $wibTz = 'Asia/Jakarta';

        $trxWib       = Carbon::parse($transaction->created_at, $dbTz)->timezone($wibTz);
        $startOfDayDb = $trxWib->copy()->startOfDay()->timezone($dbTz);
        $endOfDayDb   = $trxWib->copy()->endOfDay()->timezone($dbTz);

        // Nomor urut pembeli/transaksi pada hari itu (1, 2, 3, 4, dst.)
        $nomorUrut = Transaction::whereBetween('created_at', [$startOfDayDb, $endOfDayDb])
            ->where('id', '<=', $transaction->id)
            ->count();

        return view('kasir.struk', compact('transaction', 'nomorUrut'));
    }

    public function openTicket()
    {
        // Ambil transaksi yang statusnya 'saved' beserta detail produknya
        $openTickets = Transaction::with('details.product')
                        ->where('status', 'saved')
                        ->latest()
                        ->get();

        return view('kasir.openticket', compact('openTickets'));
    }

    public function completeTicket(Request $request, $id)
    {
        try {
            $transaction = Transaction::findOrFail($id);
            // Ubah status menjadi 'paid' dan simpan metode pembayaran yang dipilih kasir
            $transaction->update([
                'status'         => 'paid',
                'payment_method' => $request->payment_method ?? $transaction->payment_method ?? 'CASH',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tiket berhasil diselesaikan!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function riwayat(Request $request)
    {
        $query = \App\Models\Transaction::with('details.product')
            ->where('status', 'paid')
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan bulan & tahun (format YYYY-MM dari input type="month")
        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
        }

        // Pencarian kode nota, nomor meja, atau nama menu
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                  ->orWhere('table_number', 'like', "%{$search}%")
                  ->orWhereHas('details.product', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $riwayatTransaksi = $query->paginate(20)->withQueryString();

        return view('kasir.riwayat', compact('riwayatTransaksi'));
    }

    public function downloadLaporanTutupKasir()
    {
        $dbTz  = config('app.timezone', 'UTC');
        $wibTz = 'Asia/Jakarta';
        $now   = Carbon::now($wibTz);

        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $startDate = $now->copy()->startOfDay()->timezone($dbTz);
        $endDate   = $now->copy()->endOfDay()->timezone($dbTz);

        $amountCol = Schema::hasColumn('transactions', 'total_amount') ? 'total_amount'
                   : (Schema::hasColumn('transactions', 'total_price') ? 'total_price' : 'total');

        $qtyCol = Schema::hasColumn('transaction_details', 'quantity') ? 'quantity' : 'qty';

        // Ambil transaksi lunas hari ini (WIB)
        $transactions = DB::table('transactions')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'paid')
            ->orderBy('created_at', 'asc')
            ->get();

        // Ambil rincian item per nota
        $transactionIds = $transactions->pluck('id');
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

        $reportId        = 'RPT' . $now->format('dmY');
        $tanggalLaporan  = $now->format('d') . ' ' . $bulanIndo[$now->month] . ' ' . $now->format('Y');
        $kasirName       = Auth::user()->name ?? 'Kasir';
        $totalNota       = $transactions->count();
        $totalItemSemua  = $detailsByTrx->flatten()->sum('qty');
        $totalCash       = $transactions->filter(fn($t) => strtolower($t->payment_method ?? '') === 'cash')->sum($amountCol);
        $totalQris       = $transactions->filter(fn($t) => strtolower($t->payment_method ?? '') === 'qris')->sum($amountCol);
        $totalPendapatan = $transactions->sum($amountCol);

        $filename = "Laporan-Tutup-Kasir-{$reportId}.csv";

        $headers = [
            "Content-Type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use (
            $transactions, $detailsByTrx, $amountCol, $dbTz, $wibTz,
            $reportId, $tanggalLaporan, $kasirName, $totalNota,
            $totalItemSemua, $totalCash, $totalQris, $totalPendapatan, $now
        ) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM & pemisah titik koma (;) agar Excel otomatis memisahkan kolom
            fwrite($file, "\xEF\xBB\xBF");
            $sep = ';';

            // Blok Ringkasan Tutup Kasir
            fputcsv($file, ['LAPORAN TUTUP KASIR KUAH KUWI'], $sep);
            fputcsv($file, ['ID Report', $reportId], $sep);
            fputcsv($file, ['Tanggal', $tanggalLaporan], $sep);
            fputcsv($file, ['Kasir Bertugas', $kasirName], $sep);
            fputcsv($file, ['Waktu Unduh', $now->format('d-m-Y H:i') . ' WIB'], $sep);
            fputcsv($file, ['Total Nota', $totalNota], $sep);
            fputcsv($file, ['Total Pesanan (Item)', $totalItemSemua], $sep);
            fputcsv($file, ['Total Cash (Rp)', $totalCash], $sep);
            fputcsv($file, ['Total QRIS (Rp)', $totalQris], $sep);
            fputcsv($file, ['Total Pendapatan (Rp)', $totalPendapatan], $sep);
            fputcsv($file, [], $sep);

            // Header Tabel Utama (seragam dengan Laporan Owner)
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

            foreach ($transactions as $trx) {
                $waktuWib    = Carbon::parse($trx->created_at, $dbTz)->timezone($wibTz)->format('d-m-Y H:i:s');
                $tipePesanan = !empty($trx->table_number) ? $trx->table_number : 'Takeaway';

                $items       = $detailsByTrx->get($trx->id, collect());
                $rincianMenu = $items->map(fn($item) => "{$item->name} ({$item->qty}x)")->implode(', ');
                $jumlahItem  = $items->sum('qty');

                fputcsv($file, [
                    '#' . $trx->id,
                    $trx->receipt_number ?? '-',
                    $waktuWib,
                    $tipePesanan,
                    strtoupper($trx->payment_method ?? '-'),
                    $rincianMenu ?: '-',
                    $jumlahItem,
                    $trx->{$amountCol} ?? 0,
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
                $totalPendapatan,
            ], $sep);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function konfirmasiTutupKasir(Request $request)
    {
        if ($request->filled('catatan_hari_ini')) {
            \Log::info('Catatan Tutup Kasir (' . now()->format('Y-m-d') . '): ' . $request->catatan_hari_ini);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Kasir telah ditutup. Terima kasih atas kerja keras hari ini!');
    }

    public function getRekapHariIni()
    {
        $nowJakarta = \Carbon\Carbon::now('Asia/Jakarta');

        // Ambil semua transaksi lunas ('paid') persis seperti method riwayat()
        $paidTransactions = \App\Models\Transaction::with('details')
            ->where('status', 'paid')
            ->get();

        // Filter transaksi hari ini (WIB), jika 0 gunakan seluruh transaksi 'paid' yang tampil di Riwayat
        $todayJakarta = $nowJakarta->toDateString();
        $todayOnly = $paidTransactions->filter(function ($trx) use ($todayJakarta) {
            $c = $trx->created_at ? \Carbon\Carbon::parse($trx->created_at)->timezone('Asia/Jakarta')->toDateString() : '';
            $u = $trx->updated_at ? \Carbon\Carbon::parse($trx->updated_at)->timezone('Asia/Jakarta')->toDateString() : '';
            return $c === $todayJakarta || $u === $todayJakarta;
        });

        $transactions = $todayOnly->isNotEmpty() ? $todayOnly : $paidTransactions;

        // Ambil nominal dari kolom yang tersedia di tabel transactions atau hitung dari details
        $getAmount = function ($trx) {
            $raw = $trx->total_price ?? $trx->total_amount ?? $trx->grand_total ?? $trx->total ?? $trx->subtotal ?? 0;
            if ((float) $raw > 0) {
                return (float) $raw;
            }
            return (float) $trx->details->sum(fn($d) => ($d->subtotal ?? ($d->price * $d->quantity)));
        };

        $totalIncome = $transactions->sum($getAmount);

        // --- BAGIAN YANG DIGANTI MULAI SINI ---
        $getMethodString = function ($trx) {
            $direct = $trx->payment_method
                ?? $trx->metode_pembayaran
                ?? $trx->payment
                ?? $trx->method
                ?? $trx->payment_type
                ?? $trx->metode
                ?? $trx->metode_bayar
                ?? $trx->jenis_pembayaran
                ?? null;

            if (!empty($direct)) {
                return strtolower((string) $direct);
            }

            return strtolower(implode(' ', array_map('strval', array_values($trx->getAttributes()))));
        };

        $totalCash = $transactions->filter(function ($trx) use ($getMethodString) {
            $m = $getMethodString($trx);
            return str_contains($m, 'cash') || str_contains($m, 'tunai');
        })->sum($getAmount);

        $totalQris = $transactions->filter(function ($trx) use ($getMethodString) {
            $m = $getMethodString($trx);
            return str_contains($m, 'qris');
        })->sum($getAmount);

        $unclassified = $totalIncome - ($totalCash + $totalQris);
        if ($unclassified > 0) {
            $totalCash += $unclassified;
        }
        // --- BAGIAN YANG DIGANTI SAMPAI SINI ---

        return response()->json([
            'report_id'       => 'RPT' . $nowJakarta->format('dmY'),
            'tanggal'         => $nowJakarta->translatedFormat('d F Y'),
            'total_transaksi' => $transactions->count(),
            'total_income'    => $totalIncome,
            'total_cash'      => $totalCash,
            'total_qris'      => $totalQris,
        ]);
    }
}