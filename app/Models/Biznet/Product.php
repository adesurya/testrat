<?php

namespace App\Models\Biznet;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $connection = 'biznet';
    protected $primaryKey = 'product_id';

    protected $hidden = [
        'product_id',
        'contract_id',
    ];
}
