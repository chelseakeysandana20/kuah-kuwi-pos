<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Ingredient;
use App\Models\IngredientStockLog;
use App\Models\User;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function dashboard(Request $request)
    {
        $period = $request->get('period', 'hari_ini');
        $now = Carbon::now('Asia/Jakarta');

        if ($period === 'minggu_ini') {
            $startDate = $now->copy()->startOfWeek();
            $endDate   = $now->copy()->endOfWeek();
            $prevStart = $now->copy()->subWeek()->startOfWeek();
            $prevEnd   = $now->copy()->subWeek()->endOfWeek();
        } elseif ($period === 'bulan_ini') {
            $startDate = $now->copy()->startOfMonth();
            $endDate   = $now->copy()->endOfMonth();
            $prevStart = $now->copy()->subMonth()->startOfMonth();
            $prevEnd   = $now->copy()->subMonth()->endOfMonth();
        } else {
            $startDate = $now->copy()->startOfDay();
            $endDate   = $now->copy()->endOfDay();
            $prevStart = $now->copy()->subDay()->startOfDay();
            $prevEnd   = $now->copy()->subDay()->endOfDay();
        }

        $amountCol = Schema::hasColumn('transactions', 'total_amount') ? 'total_amount'
                   : (Schema::hasColumn('transactions', 'total_price') ? 'total_price' : 'total');

        $qtyCol = Schema::hasColumn('transaction_details', 'quantity') ? 'quantity' : 'qty';

        // Transaksi lunas (abaikan 'open' / 'saved' yang belum dibayar)
        $ordersQuery = DB::table('transactions')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotIn('status', ['open', 'saved']);

        $prevOrdersQuery = DB::table('transactions')
            ->whereBetween('created_at', [$prevStart, $prevEnd])
            ->whereNotIn('status', ['open', 'saved']);

        // 1. Total Nota
        $totalNota     = (clone $ordersQuery)->count();
        $prevTotalNota = (clone $prevOrdersQuery)->count();
        $notaGrowth    = $this->calculateGrowth($totalNota, $prevTotalNota);

        // 2. Pendapatan Kotor
        $pendapatanKotor     = (clone $ordersQuery)->sum($amountCol);
        $prevPendapatanKotor = (clone $prevOrdersQuery)->sum($amountCol);
        $pendapatanGrowth    = $this->calculateGrowth($pendapatanKotor, $prevPendapatanKotor);

        // TAMBAHKAN INI: Rincian Pendapatan Cash vs QRIS
        $totalCash = (clone $ordersQuery)->whereRaw('LOWER(payment_method) = ?', ['cash'])->sum($amountCol);
        $countCash = (clone $ordersQuery)->whereRaw('LOWER(payment_method) = ?', ['cash'])->count();
        $totalQris = (clone $ordersQuery)->whereRaw('LOWER(payment_method) = ?', ['qris'])->sum($amountCol);
        $countQris = (clone $ordersQuery)->whereRaw('LOWER(payment_method) = ?', ['qris'])->count();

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

        // 5. Grafik Arus Penjualan & Pendapatan Per Jam (11.00 - 23.00)
        $hours = range(11, 23);
        $hourLabels = [];
        $dineInData = [];
        $takeAwayData = [];

        $ordersForChart = (clone $ordersQuery)->get();

        foreach ($hours as $h) {
            $hourLabels[] = $h === 12 ? '12.00 (Siang)' : sprintf('%02d.00', $h);

            $hourlyOrders = $ordersForChart->filter(function ($order) use ($h) {
                return Carbon::parse($order->created_at)->timezone('Asia/Jakarta')->hour === $h;
            });

            $dineInSum   = $hourlyOrders->filter(fn($o) => !empty($o->table_number) && strtolower($o->table_number) !== 'take away')->sum($amountCol);
            $takeAwaySum = $hourlyOrders->filter(fn($o) => empty($o->table_number) || strtolower($o->table_number) === 'take away')->sum($amountCol);

            $dineInData[]   = (int) $dineInSum;
            $takeAwayData[] = (int) $takeAwaySum;
        }

        $totalDineIn   = array_sum($dineInData);
        $totalTakeAway = array_sum($takeAwayData);

        // 6. Indikator Lintas Divisi untuk Owner
        $allIngredients   = Ingredient::all();
        $stokHabisCount   = $allIngredients->filter(fn($i) => $i->status === 'habis')->count();
        $stokKritisCount  = $allIngredients->filter(fn($i) => $i->status === 'perlu_belanja')->count();
        $openTicketCount  = Transaction::whereIn('status', ['open', 'saved'])->count();
        $menuNonaktifCount = Product::where('is_available', false)->count();

        return view('owner.dashboard', compact(
            'period',
            'totalPesanan',
            'pesananGrowth',
            'totalNota',
            'notaGrowth',
            'pendapatanKotor',
            'pendapatanGrowth',
            'totalCash',
            'countCash',
            'totalQris',
            'countQris',
            'bestSeller',
            'topItems',
            'hourLabels',
            'dineInData',
            'takeAwayData',
            'totalDineIn',
            'totalTakeAway',
            'stokHabisCount',
            'stokKritisCount',
            'openTicketCount',
            'menuNonaktifCount'
        ));
    }

    public function exportLaporan(Request $request)
    {
        $period = $request->get('period', 'hari_ini');
        $now = Carbon::now('Asia/Jakarta');

        if ($period === 'minggu_ini') {
            $startDate = $now->copy()->startOfWeek();
            $endDate   = $now->copy()->endOfWeek();
        } elseif ($period === 'bulan_ini') {
            $startDate = $now->copy()->startOfMonth();
            $endDate   = $now->copy()->endOfMonth();
        } else {
            $startDate = $now->copy()->startOfDay();
            $endDate   = $now->copy()->endOfDay();
        }

        $amountCol = Schema::hasColumn('transactions', 'total_amount') ? 'total_amount'
                   : (Schema::hasColumn('transactions', 'total_price') ? 'total_price' : 'total');

        $orders = DB::table('transactions')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotIn('status', ['open', 'saved'])
            ->orderByDesc('created_at')
            ->get();

        $filename = "laporan-kuahkuwi-{$period}-" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($orders, $amountCol) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No Nota', 'Waktu Transaksi', 'Meja / Tipe', 'Status', 'Total (Rp)']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->receipt_number ?? ('#' . $order->id),
                    $order->created_at,
                    !empty($order->table_number) ? $order->table_number : 'Bawa Pulang',
                    strtoupper($order->status ?? 'PAID'),
                    $order->{$amountCol} ?? 0,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // =========================================================
    // MODUL 2: KELOLA MENU & HARGA (MASTER PRODUK)
    // =========================================================

    public function menu()
    {
        $products   = Product::with('category')->orderBy('category_id')->orderBy('name')->get();
        $categories = Category::withCount('products')->orderBy('id')->get();

        $totalMenu     = $products->count();
        $menuAktif     = $products->where('is_available', true)->count();
        $menuNonaktif  = $products->where('is_available', false)->count();
        $totalKategori = $categories->count();

        return view('owner.menu', compact(
            'products',
            'categories',
            'totalMenu',
            'menuAktif',
            'menuNonaktif',
            'totalKategori'
        ));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|integer|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        Product::create([
            'category_id'  => $request->category_id,
            'name'         => $request->name,
            'price'        => $request->price,
            'description'  => $request->description ?: 'Menu Kuah Kuwi',
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('owner.menu')->with('success', 'Menu "' . $request->name . '" berhasil ditambahkan.');
    }

    public function updateMenu(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|integer|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        $product->update([
            'category_id'  => $request->category_id,
            'name'         => $request->name,
            'price'        => $request->price,
            'description'  => $request->description ?: 'Menu Kuah Kuwi',
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('owner.menu')->with('success', 'Menu "' . $product->name . '" berhasil diperbarui.');
    }

    public function toggleMenuAvailability(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->is_available = !$product->is_available;
        $product->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success'      => true,
                'is_available' => (bool) $product->is_available,
                'aktifCount'   => Product::where('is_available', true)->count(),
                'nonaktifCount'=> Product::where('is_available', false)->count(),
            ]);
        }

        return redirect()->route('owner.menu')->with('success', 'Status ketersediaan "' . $product->name . '" diubah.');
    }

    public function destroyMenu($id)
    {
        $product = Product::findOrFail($id);

        if (TransactionDetail::where('product_id', $product->id)->exists()) {
            return redirect()->route('owner.menu')->with('error', 'Menu "' . $product->name . '" sudah tercatat di riwayat transaksi. Nonaktifkan saja statusnya agar data nota tetap aman.');
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('owner.menu')->with('success', 'Menu "' . $name . '" berhasil dihapus.');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:255',
        ]);

        Category::create([
            'name'        => $request->name,
            'description' => $request->description ?: 'Kategori menu Kuah Kuwi',
        ]);

        return redirect()->route('owner.menu')->with('success', 'Kategori "' . $request->name . '" berhasil ditambahkan.');
    }

    // =========================================================
    // MODUL 3: AUDIT RIWAYAT TRANSAKSI & PANTAUAN STOK DAPUR
    // =========================================================

    public function riwayat(Request $request)
    {
        $selectedDate = $request->input('date', Carbon::today()->toDateString());
        $paymentFilter = $request->input('payment', 'all');
        $statusFilter = $request->input('status', 'all');

        $query = Transaction::with('details.product')
            ->whereDate('created_at', $selectedDate)
            ->latest();

        if ($statusFilter === 'open') {
            $query->where('status', '!=', 'paid');
        } elseif ($statusFilter === 'paid') {
            $query->where('status', 'paid');
        }

        if ($paymentFilter !== 'all') {
            $query->whereRaw('LOWER(payment_method) = ?', [strtolower(trim($paymentFilter))]);
        }

        $transactions = $query->get();

        $allPaidToday = Transaction::whereDate('created_at', $selectedDate)
            ->where('status', 'paid')
            ->get();

        $totalOmzet = $allPaidToday->sum(fn ($t) => $t->total_amount ?? $t->total ?? 0);

        $totalCash = $allPaidToday
            ->filter(fn ($t) => in_array(strtolower(trim((string) ($t->payment_method ?? ''))), ['cash', 'tunai'], true))
            ->sum(fn ($t) => $t->total_amount ?? $t->total ?? 0);

        $totalQris = $allPaidToday
            ->filter(fn ($t) => strtolower(trim((string) ($t->payment_method ?? ''))) === 'qris')
            ->sum(fn ($t) => $t->total_amount ?? $t->total ?? 0);

        return view('owner.riwayat', compact(
            'transactions',
            'selectedDate',
            'paymentFilter',
            'statusFilter',
            'totalOmzet',
            'totalCash',
            'totalQris'
        ));
    }

    public function stok(Request $request)
    {
        $selectedDate = $request->input('date', Carbon::today()->toDateString());

        $ingredients = Ingredient::orderBy('name')->get();
        $logsByDate = IngredientStockLog::whereDate('recorded_date', $selectedDate)
            ->get()
            ->keyBy('ingredient_id');

        $amanCount = 0;
        $perluBelanjaCount = 0;
        $habisCount = 0;

        foreach ($ingredients as $item) {
            $log = $logsByDate->get($item->id);
            $status = $log ? $log->status : ($item->status ?? 'aman');

            if ($status === 'habis') {
                $habisCount++;
            } elseif ($status === 'perlu_belanja') {
                $perluBelanjaCount++;
            } else {
                $amanCount++;
            }
        }

        return view('owner.stok', compact(
            'ingredients',
            'logsByDate',
            'selectedDate',
            'amanCount',
            'perluBelanjaCount',
            'habisCount'
        ));
    }

    public function exportStok()
    {
        $ingredients = Ingredient::orderBy('id', 'asc')->get();
        $filename = 'audit-stok-kuahkuwi-' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($ingredients) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'SKU', 'Nama Bahan', 'Kategori', 'Stok Saat Ini', 'Batas Min', 'Satuan', 'Status']);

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
                    $item->min_stock,
                    $item->unit,
                    $statusLabel,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // =========================================================
    // MODUL 4: MANAJEMEN AKUN STAFF (USERS)
    // =========================================================

    public function staff()
    {
        $users = User::withCount('transactions')
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('owner.staff', compact('users'));
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:100|alpha_dash|unique:users,username',
            'role'     => ['required', Rule::in(['owner', 'kasir', 'staff_dapur'])],
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'username' => strtolower($request->username),
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('owner.staff')->with('success', 'Akun "' . $request->name . '" berhasil dibuat.');
    }

    public function updateStaff(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'role'     => ['required', Rule::in(['owner', 'kasir', 'staff_dapur'])],
            'password' => 'nullable|string|min:6',
        ]);

        if ($user->id === Auth::id() && $request->role !== 'owner') {
            return redirect()->route('owner.staff')->with('error', 'Anda tidak dapat mengubah role akun Owner yang sedang digunakan.');
        }

        $data = [
            'name'     => $request->name,
            'username' => strtolower($request->username),
            'role'     => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('owner.staff')->with('success', 'Data akun "' . $user->name . '" berhasil diperbarui.');
    }

    public function destroyStaff($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->route('owner.staff')->with('error', 'Akun yang sedang aktif login tidak dapat dihapus.');
        }

        if ($user->transactions()->exists()) {
            return redirect()->route('owner.staff')->with('error', 'Akun "' . $user->name . '" memiliki riwayat transaksi sehingga tidak dapat dihapus.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('owner.staff')->with('success', 'Akun "' . $name . '" berhasil dihapus.');
    }

    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}