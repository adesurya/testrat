<?php

namespace App\Models\Region;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kel extends Model
{
    use HasFactory;

    protected $connection = 'oracle';

    public $incrementing = false;

    protected $table = 'SIAK_REFF.SETUP_KEL';
    protected $primaryKey = 'NO_KEL';
}
