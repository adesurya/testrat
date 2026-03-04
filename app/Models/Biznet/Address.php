<?php

namespace App\Models\Biznet;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $connection = 'biznet';
    protected $primaryKey = 'address_id';
}
