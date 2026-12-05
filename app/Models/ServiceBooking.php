<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'customer_name', 'phone', 'plate_number', 'vehicle_brand', 'vehicle_model', 'complaint', 'status', 'notes'])]
class ServiceBooking extends Model
{
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'code';
    }
}
