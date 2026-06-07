<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'code', 'is_cash', 'is_active', 'sequence'])]
class PaymentMethod extends Model
{
    protected $casts = [
        'is_cash' => 'boolean',
        'is_active' => 'boolean',
        'sequence' => 'integer',
    ];
}
