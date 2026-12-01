<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinalProjectCustomer extends Model
{
    protected $connection = 'final_project';

    protected $table = 'customers';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
    ];

    public function sales(): HasMany
    {
        return $this->hasMany(FinalProjectSale::class, 'customer_id');
    }
}
