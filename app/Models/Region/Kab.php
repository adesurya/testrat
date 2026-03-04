<?php

namespace App\Models\Region;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kab extends Model
{
    use HasFactory;

    protected $connection = 'oracle';

    public $incrementing = false;

    protected $table = 'SIAK_REFF.SETUP_KAB';
    protected $primaryKey = 'NO_KAB';
}
