<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinalProjectProduct extends Model
{
    protected $connection = 'final_project';

    protected $table = 'products';

    protected $fillable = [
        'name',
        'price',
        'stock_quantity',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
        ];
    }

    public function sales(): HasMany
    {
        return $this->hasMany(FinalProjectSale::class, 'product_id');
    }
}
