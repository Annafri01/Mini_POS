<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('client_datas')]
#[Fillable(['name', 'phone', 'address', 'point', 'birthday_date', 'is_active'])]
class ClientData extends Model
{
    use HasFactory;

    protected $casts = [
        'point' => 'integer',
        'birthday_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
