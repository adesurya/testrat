<?php

namespace App\Models\Region;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pov extends Model
{
    use HasFactory;

    protected $connection = 'oracle';

    public $incrementing = false;

    protected $table = 'SIAK_REFF.SETUP_PROP';
    protected $primaryKey = 'NO_PROP';

    protected $casts = [
        'NO_PROP'   => 'integer'
    ];
}
