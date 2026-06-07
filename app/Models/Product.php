<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'code', 'description', 'buy_price', 'sell_price', 'stock', 'pending_stock_deduction', 'minimum_stock', 'is_management', 'unit', 'image', 'is_active'])]
class Product extends Model
{
    use HasFactory;

    protected $casts = [
        'buy_price' => 'decimal:2',
        'sell_price' => 'decimal:2',
        'pending_stock_deduction' => 'integer',
        'is_management' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_category');
    }

    public function sellings()
    {
        return $this->hasMany(Selling::class);
    }
}
