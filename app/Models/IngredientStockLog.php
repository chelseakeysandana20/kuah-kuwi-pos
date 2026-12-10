<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IngredientStockLog extends Model
{
    protected $fillable = [
        'ingredient_id',
        'recorded_date',
        'qty_text',
        'status',
        'updated_by',
    ];

    protected $casts = [
        'recorded_date' => 'date',
    ];

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}