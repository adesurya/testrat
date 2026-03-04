<?php

namespace App\Models\Leak;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bsi extends Model
{
    use HasFactory;

    protected $connection = 'leak';
    protected $table = 'BSI Data';
    protected $primaryKey = 'ID';

    public $timestamps = false;
}
