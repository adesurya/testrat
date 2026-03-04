<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];
    public $incrementing = false;

    protected $casts = [
        'pengesahan'    => 'array',
        'pengurus'      => 'array',
        'kegiatan'      => 'array',
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];
}
