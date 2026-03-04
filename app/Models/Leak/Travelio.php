<?php

namespace App\Models\Leak;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Travelio extends Model
{
    use HasFactory;

    protected $connection = 'leak';
    protected $table = 'TRAVELIO';
    protected $primaryKey = 'email';

    public $incrementing = false;
    public $timestamps = false;
}
