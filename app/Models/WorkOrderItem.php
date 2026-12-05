<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['work_order_id', 'type', 'service_id', 'spare_part_id', 'description', 'qty', 'unit_price', 'subtotal'])]
class WorkOrderItem extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return[
            'qty'           => 'integer',
            'unit_price'    => 'decimal:2',
            'subtotal'      => 'decimal:2',
        ];
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class);
    }
}
