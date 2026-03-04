<?php

namespace App\Models\Biznet;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\hasMany;

class ContractAccount extends Model
{
    protected $connection = 'biznet';
    protected $primaryKey = 'contract_account_id';

    protected $hidden = ['customer_id', 'contract_account_id', 'profit_center', 'currency', 'created_time', 'credit_limit', 'max_stb_allowed'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function contract(): hasMany
    {
        return $this->hasMany(Contract::class, 'contract_account_id');
    }
}
