<?php

namespace App\Models\Leak;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TriCust extends Model
{
    use HasFactory;

    protected $connection = 'leak';
    protected $table = 'TRI Cust';
    protected $primaryKey = 'ID';

    public $timestamps = false;
}
