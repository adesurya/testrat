<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Msisdn extends Model
{
    protected $connection = 'msisdn';
    protected $table = 'NO_TELP';
    protected $primaryKey = 'PENCARIAN';

    public $incrementing = false;
    public $timestamps = false;

    public function scopeFindBy($query, $where)
    {
        $query
            ->where($where)
            ->union(DB::table('NO_TELP2')->where($where))
        ;
    }
}
