<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredient;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $allIngredients = Ingredient::orderBy('id', 'asc')->get();

        // Hitung 4 Kartu KPI dari seluruh data
        $totalJenis   = $allIngredients->count();
        $stokAman     = $allIngredients->filter(fn($i) => $i->status === 'aman')->count();
        $perluBelanja = $allIngredients->filter(fn($i) => $i->status === 'perlu_belanja')->count();
        $stokHabis    = $allIngredients->filter(fn($i) => $i->status === 'habis')->count();

        // Daftar kategori unik untuk dropdown filter
        $categories = $allIngredients->pluck('category')->unique()->values();

        // Terapkan filter pencarian, kategori, dan status
        $ingredients = $allIngredients;

        if ($request->filled('search')) {
            $keyword = strtolower($request->search);
            $ingredients = $ingredients->filter(function ($item) use ($keyword) {
                return str_contains(strtolower($item->name), $keyword) ||
                       str_contains(strtolower($item->sku ?? ''), $keyword);
            });
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $ingredients = $ingredients->where('category', $request->category);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $ingredients = $ingredients->filter(fn($item) => $item->status === $request->status);
        }

        return view('dapur.stok', compact(
            'ingredients',
            'totalJenis',
            'stokAman',
            'perluBelanja',
            'stokHabis',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'category'  => 'required|string|max:100',
            'stock'     => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit'      => 'required|string|max:50',
        ]);

        $nextId = (Ingredient::max('id') ?? 0) + 1;
        $sku = $request->sku ?: 'BHN-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        Ingredient::create([
            'sku'       => $sku,
            'name'      => $request->name,
            'category'  => $request->category,
            'stock'     => $request->stock,
            'min_stock' => $request->min_stock,
            'unit'      => $request->unit,
        ]);

        return redirect()->route('dapur.stok')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function updateStock(Request $request, $id)
    {
        $ingredient = Ingredient::findOrFail($id);

        if ($request->has('action')) {
            if ($request->action === 'increment') {
                $ingredient->increment('stock');
            } elseif ($request->action === 'decrement' && $ingredient->stock > 0) {
                $ingredient->decrement('stock');
            }
        } elseif ($request->filled('stock')) {
            $request->validate(['stock' => 'required|integer|min:0']);
            $ingredient->update(['stock' => $request->stock]);
        }

        return redirect()->route('dapur.stok')->with('success', 'Stok ' . $ingredient->name . ' berhasil diperbarui.');
    }

    public function export()
    {
        $wibTz = 'Asia/Jakarta';
        $now   = Carbon::now($wibTz);

        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $ingredients = Ingredient::orderBy('id', 'asc')->get();

        // Ringkasan status stok (selaras dengan 4 kartu KPI di halaman Dapur)
        $totalJenis   = $ingredients->count();
        $stokAman     = $ingredients->filter(fn($i) => $i->status === 'aman')->count();
        $perluBelanja = $ingredients->filter(fn($i) => $i->status === 'perlu_belanja')->count();
        $stokHabis    = $ingredients->filter(fn($i) => $i->status === 'habis')->count();

        $tanggalLaporan = $now->format('d') . ' ' . $bulanIndo[$now->month] . ' ' . $now->format('Y');
        $staffName      = Auth::user()->name ?? 'Staff Dapur';
        $filename       = 'laporan-stok-dapur-kuahkuwi-' . $now->format('Ymd') . '.csv';

        $headers = [
            "Content-Type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use (
            $ingredients, $tanggalLaporan, $staffName, $now,
            $totalJenis, $stokAman, $perluBelanja, $stokHabis
        ) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM & pemisah titik koma (;) agar Excel otomatis memisahkan kolom
            fwrite($file, "\xEF\xBB\xBF");
            $sep = ';';

            // Blok Ringkasan Laporan Stok Dapur
            fputcsv($file, ['LAPORAN STOK BAHAN DAPUR KUAH KUWI'], $sep);
            fputcsv($file, ['Tanggal Laporan', $tanggalLaporan], $sep);
            fputcsv($file, ['Staff Bertugas', $staffName], $sep);
            fputcsv($file, ['Waktu Unduh', $now->format('d-m-Y H:i') . ' WIB'], $sep);
            fputcsv($file, ['Total Jenis Bahan', $totalJenis], $sep);
            fputcsv($file, ['Stok Aman', $stokAman], $sep);
            fputcsv($file, ['Perlu Belanja', $perluBelanja], $sep);
            fputcsv($file, ['Stok Habis', $stokHabis], $sep);
            fputcsv($file, [], $sep);

            // Header Tabel Utama
            fputcsv($file, [
                'No',
                'SKU',
                'Nama Produk / Bahan',
                'Kategori',
                'Stok Saat Ini',
                'Batas Minimum',
                'Satuan',
                'Status',
            ], $sep);

            foreach ($ingredients as $index => $item) {
                $statusLabel = match ($item->status) {
                    'habis'         => 'Habis',
                    'perlu_belanja' => 'Perlu Belanja',
                    default         => 'Aman',
                };

                fputcsv($file, [
                    $index + 1,
                    $item->sku ?? '-',
                    $item->name,
                    $item->category,
                    $item->stock,
                    $item->min_stock ?? 0,
                    $item->unit,
                    $statusLabel,
                ], $sep);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function riwayat(Request $request)
    {
        $query = Transaction::with(['details.product'])
            ->whereIn('status', ['paid', 'completed'])
            ->orderBy('created_at', 'desc');

        // Filter pencarian nomor nota, meja/tipe, catatan, atau nama menu
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('receipt_number', 'like', "%{$keyword}%")
                  ->orWhere('table_number', 'like', "%{$keyword}%")
                  ->orWhere('note', 'like', "%{$keyword}%")
                  ->orWhereHas('details.product', function ($pq) use ($keyword) {
                      $pq->where('name', 'like', "%{$keyword}%");
                  });
            });
        }

        // Filter berdasarkan tanggal spesifik
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filter berdasarkan bulan (YYYY-MM)
        if ($request->filled('month')) {
            $parts = explode('-', $request->month);
            if (count($parts) === 2) {
                $query->whereYear('created_at', $parts[0])
                      ->whereMonth('created_at', $parts[1]);
            }
        }

        $riwayatDapur = $query->paginate(15)->withQueryString();

        // Ringkasan KPI hari ini untuk staff dapur
        $pesananHariIni = Transaction::whereIn('status', ['paid', 'completed'])
            ->whereDate('created_at', today())
            ->count();

        $totalPorsiHariIni = Transaction::whereIn('status', ['paid', 'completed'])
            ->whereDate('created_at', today())
            ->withSum('details', 'quantity')
            ->get()
            ->sum('details_sum_quantity');

        return view('dapur.riwayat', compact(
            'riwayatDapur',
            'pesananHariIni',
            'totalPorsiHariIni'
        ));
    }
}