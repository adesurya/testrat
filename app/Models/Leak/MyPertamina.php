<?php

namespace App\Models\Leak;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyPertamina extends Model
{
    use HasFactory;

    protected $connection = 'leak';
    protected $table = 'mypertamina_users';
    protected $primaryKey = 'ID';

    public $timestamps = false;
}
