<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\IngredientStockLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->input('date', now()->toDateString());
        $date = $selectedDate;

        $ingredients = Ingredient::orderBy('name')->get();
        $logs = IngredientStockLog::where('recorded_date', $selectedDate)
            ->get()
            ->keyBy('ingredient_id');

        $amanCount = 0;
        $belanjaCount = 0;
        $habisCount = 0;

        foreach ($ingredients as $ingredient) {
            $log = $logs->get($ingredient->id);
            $qtyText = $log ? $log->qty_text : ($ingredient->current_qty ?? '0');

            $resolvedStatus = $this->resolveStatus($qtyText);

            if ($log) {
                $log->status = $resolvedStatus;
            }
            $ingredient->status = $resolvedStatus;

            if ($resolvedStatus === 'aman') {
                $amanCount++;
            } elseif ($resolvedStatus === 'perlu_belanja') {
                $belanjaCount++;
            } else {
                $habisCount++;
            }
        }

        $totalCount = $ingredients->count();

        return view('dapur.stok', compact(
            'selectedDate',
            'date',
            'ingredients',
            'logs',
            'totalCount',
            'amanCount',
            'belanjaCount',
            'habisCount'
        ));
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'recorded_date'    => 'required|date',
            'items'            => 'required|array',
            'items.*.qty_text' => 'nullable|string|max:50',
            'items.*.status'   => 'nullable|in:aman,perlu_belanja,habis',
        ]);

        $recordedDate = $validated['recorded_date'];

        foreach ($validated['items'] as $ingredientId => $row) {
            $ingredient = Ingredient::find($ingredientId);
            if (!$ingredient) {
                continue;
            }

            $qtyText = trim((string) ($row['qty_text'] ?? ''));
            if ($qtyText === '') {
                $qtyText = $ingredient->current_qty ?? '0';
            }

            // Status otomatis mengikuti isi $qtyText (menggantikan $status = $row['status'])
            $status = $this->resolveStatus($qtyText);

            IngredientStockLog::updateOrCreate(
                [
                    'ingredient_id' => $ingredient->id,
                    'recorded_date' => $recordedDate,
                ],
                [
                    'qty_text'   => $qtyText,
                    'status'     => $status,
                    'updated_by' => auth()->id(),
                ]
            );

            $latestDate = $ingredient->last_checked_at?->toDateString();
            if (!$latestDate || $recordedDate >= $latestDate) {
                $ingredient->update([
                    'current_qty'     => $qtyText,
                    'status'          => $status,
                    'last_checked_at' => $recordedDate,
                ]);
            }
        }

        return redirect()
            ->route('dapur.stok', ['date' => $recordedDate])
            ->with('success', 'Stock opname tanggal ' . Carbon::parse($recordedDate)->format('d/m/Y') . ' berhasil disimpan.');
    }

    public function report(Request $request)
    {
        $monthInput  = $request->input('month', now()->format('Y-m'));
        $startOfMonth = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $ingredients = Ingredient::orderBy('sort_order')->orderBy('id')->get();

        $logs = IngredientStockLog::whereBetween('recorded_date', [
                $startOfMonth->toDateString(),
                $endOfMonth->toDateString(),
            ])
            ->orderBy('recorded_date')
            ->get();

        $dates = $logs->pluck('recorded_date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->unique()
            ->values();

        $matrix = [];
        foreach ($logs as $log) {
            $dateKey = Carbon::parse($log->recorded_date)->toDateString();
            $matrix[$log->ingredient_id][$dateKey] = $log;
        }

        if ($request->input('export') === 'excel') {
            $filename = 'STOCK_OPNAME_DAPUR_' . $startOfMonth->format('Y_m') . '.xls';
            return response()->streamDownload(function () use ($ingredients, $dates, $matrix, $startOfMonth) {
                echo view('stok.report-excel', compact('ingredients', 'dates', 'matrix', 'startOfMonth'))->render();
            }, $filename, [
                'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            ]);
        }

        return view('stok.report', [
            'ingredients' => $ingredients,
            'dates'       => $dates,
            'matrix'      => $matrix,
            'monthInput'  => $monthInput,
            'monthLabel'  => $startOfMonth->translatedFormat('F Y'),
        ]);
    }

    public function storeIngredient(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:ingredients,name',
            'current_qty' => 'required|string|max:50',
        ]);

        $status    = Ingredient::resolveStatusFromQty($validated['current_qty']);
        $nextOrder = (int) Ingredient::max('sort_order') + 1;
        $today     = now()->toDateString();

        $ingredient = Ingredient::create([
            'name'            => strtolower(trim($validated['name'])),
            'current_qty'     => trim($validated['current_qty']),
            'status'          => $status,
            'last_checked_at' => $today,
            'sort_order'      => $nextOrder,
        ]);

        IngredientStockLog::create([
            'ingredient_id' => $ingredient->id,
            'recorded_date' => $today,
            'qty_text'      => $ingredient->current_qty,
            'status'        => $status,
            'updated_by'    => auth()->id(),
        ]);

        return back()->with('success', 'Bahan baru untuk perubahan menu berhasil ditambahkan.');
    }

    public function updateIngredient(Request $request, $id)
    {
        $ingredient = Ingredient::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:ingredients,name,' . $ingredient->id,
        ]);

        $ingredient->update([
            'name' => trim($validated['name']),
        ]);

        return back()->with('success', 'Nama bahan berhasil diperbarui menjadi "' . $ingredient->name . '".');
    }

    public function destroyIngredient($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        $name = $ingredient->name;
        $ingredient->delete();

        return back()->with('success', 'Bahan "' . $name . '" berhasil dihapus dari daftar.');
    }

    public function riwayat(Request $request)
    {
        $selectedDate = $request->input('date', now('Asia/Jakarta')->toDateString());

        $logs = IngredientStockLog::with('ingredient')
            ->whereDate('log_date', $selectedDate)
            ->latest()
            ->get();

        return view('stok.riwayat', compact('logs', 'selectedDate'));
    }

    private function resolveStatus(?string $qtyText): string
    {
        $val = strtolower(trim((string) $qtyText));

        if ($val === '' || $val === '-' || $val === '0' || $val === 'habis' || $val === 'kosong') {
            return 'habis';
        }

        $normalized = str_replace(',', '.', $val);
        if (preg_match('/^-?\d+(\.\d+)?/', $normalized, $matches)) {
            $num = (float) $matches[0];
            if ($num <= 0) {
                return 'habis';
            }
            if ($num <= 1) {
                return 'perlu_belanja';
            }
            return 'aman';
        }

        if (
            str_contains($val, 'belanja') ||
            str_contains($val, 'tipis') ||
            str_contains($val, 'sedikit') ||
            str_contains($val, 'kurang')
        ) {
            return 'perlu_belanja';
        }

        return 'aman';
    }
}