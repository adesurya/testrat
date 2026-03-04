<?php

namespace App\Models\Biznet;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\hasMany;

class Contract extends Model
{
    protected $connection = 'biznet';
    protected $primaryKey = 'contract_id';

    protected $hidden = ['contract_id', 'contract_account_id', 'expiry_date', 'contract_status'];

    public function products(): hasMany
    {
        return $this->hasMany(Product::class, 'contract_id');
    }
}
