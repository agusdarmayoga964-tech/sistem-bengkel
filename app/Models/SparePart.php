<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'unit', 'purchase_price', 'selling_price', 'stock', 'min_stock', 'is_active'])]
class SparePart extends Model
{
    use HasFactory;
    protected function casts(): array
    {
        return[
            'purchase_price'    => 'decimal:2',
            'selling_price'     => 'decimal:2',
            'stock'             => 'integer',
            'min_stock'         => 'integer',
            'is_active'         => 'boolean',
        ];
    }

    public function workOrderItems(): HasMany
    {
        return $this->hasMany(WorkOrderItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
