<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'current_qty',
        'status',
        'last_checked_at',
        'sort_order',
    ];

    protected $casts = [
        'last_checked_at' => 'date',
    ];

    public function logs(): HasMany
    {
        return $this->hasMany(IngredientStockLog::class);
    }

    public static function resolveStatusFromQty(?string $qty, string $fallback = 'aman'): string
    {
        $val = strtolower(trim((string) $qty));

        if ($val === '') {
            return $fallback;
        }

        if ($val === '0' || preg_match('/\b0\b/', $val) || str_contains($val, 'habis') || str_contains($val, 'gada')) {
            return 'habis';
        }

        if (in_array($val, ['1', '0.5', '1/2', 'sedikit', 'dikit'], true) || (is_numeric($val) && (float) $val > 0 && (float) $val <= 1)) {
            return 'perlu_belanja';
        }

        return 'aman';
    }
}