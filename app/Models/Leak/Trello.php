<?php

namespace App\Models\Leak;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trello extends Model
{
    use HasFactory;

    protected $connection = 'leak';
    protected $table = 'TrelloLeak';
    protected $primaryKey = 'email';
}
