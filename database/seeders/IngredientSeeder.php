<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\IngredientStockLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['kulit gyoza', '3'],
            ['kulit pangsit', '0'],
            ['cabe keriting', '2'],
            ['bawang merah', 'ada'],
            ['bawang putih', 'ada'],
            ['bawang bombay', '0'],
            ['bawang pre', '0'],
            ['tepung sagu', '0'],
            ['tepung tapioka', '0'],
            ['garam', '1'],
            ['lada', '2'],
            ['saus tiram', '0'],
            ['minyak wijen', '2'],
            ['minyak goreng', '1'],
            ['minyak sunco/tropical', '1'],
            ['saus raja rasa', '0'],
            ['royco ayam', 'sapi 0 ayam 0'],
            ['totole', '0'],
            ['cabe kering', '0'],
            ['kayu manis', '1'],
            ['bunga lawang', '0'],
            ['sabun cuci piring', '2'],
            ['sabun tangan', '2'],
            ['macaroni mentah', '0'],
            ['spaghetti mentah', '0'],
            ['kardus kecil', '0'],
            ['kardus mie', '0'],
            ['baterai AA', '3'],
            ['baterai AAA', '4'],
            ['sarung tangan', '1'],
            ['margarin', '4'],
            ['saus mc lewis', '24'],
            ['saus inggris', '0'],
            ['saus teriyaki', '0'],
            ['saus lada hitam', '0'],
            ['mamayo', '1'],
            ['del monte pedas', '2'],
            ['del monte tomat', '1'],
            ['kewpie mentai', '0'],
            ['teh celup', '3'],
            ['cairan cling', '0'],
            ['wipol', '2'],
            ['busa', '2'],
            ['kapulaga', '1'],
            ['terasi', 'ada'],
            ['rawit', '0'],
            ['vixal', '1'],
        ];

        Schema::disableForeignKeyConstraints();
        IngredientStockLog::truncate();
        Ingredient::truncate();
        Schema::enableForeignKeyConstraints();

        $today = now()->toDateString();

        foreach ($items as $index => [$name, $qty]) {
            $status = Ingredient::resolveStatusFromQty($qty);

            $ingredient = Ingredient::create([
                'name'            => $name,
                'current_qty'     => $qty,
                'status'          => $status,
                'last_checked_at' => $today,
                'sort_order'      => $index + 1,
            ]);

            IngredientStockLog::create([
                'ingredient_id' => $ingredient->id,
                'recorded_date' => $today,
                'qty_text'      => $qty,
                'status'        => $status,
            ]);
        }
    }
}