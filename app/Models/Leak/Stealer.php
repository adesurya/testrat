<?php

namespace App\Models\Leak;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stealer extends Model
{
    use HasFactory;

    protected $connection = 'leak';
    protected $table = 'Stealer32M';
    protected $primaryKey = 'ID';

    public $timestamps = false;
}
