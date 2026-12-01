<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinalProjectSale extends Model
{
    protected $connection = 'final_project';

    protected $table = 'sales';

    protected $fillable = [
        'product_id',
        'customer_id',
        'sold_by',
        'quantity',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'total_price' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(FinalProjectProduct::class, 'product_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(FinalProjectCustomer::class, 'customer_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(FinalProjectUser::class, 'sold_by');
    }
}
