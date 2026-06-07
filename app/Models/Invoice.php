<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_invoice', 'user_id', 'client_data_id', 'cash_shift_id',
        'subtotal', 'discount', 'point_deduction', 'total',
        'point_earned', 'amount_received', 'change', 'payment_method', 'note',
        'transaction_date',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'point_deduction' => 'decimal:2',
        'point_earned' => 'integer',
        'total' => 'decimal:2',
        'amount_received' => 'decimal:2',
        'change' => 'decimal:2',
        'transaction_date' => 'datetime',
    ];

    // Relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function clientData()
    {
        return $this->belongsTo(ClientData::class);
    }

    public function cashShift()
    {
        return $this->belongsTo(CashShift::class);
    }

    public function sellings()
    {
        return $this->hasMany(Selling::class);
    }
}
