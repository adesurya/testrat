<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CaseManagement extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'cases';

    protected $fillable = [
        'title',
        'description',
        'closed_at'
    ];

    protected $casts = [
        'created_at' => 'date:d/m/Y H:i:s',
        'updated_at' => 'date:d/m/Y H:i:s'
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isOpen()
    {
        return is_null($this->closed_at) ? 'open' : 'closed';
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->whereFullText('title', $search);
            });
        })->when($filters['status'] ?? null, function ($query, $status) {
            if ($status === 'open') {
                $query->whereNull('closed_at');
            }
            elseif ($status === 'closed') {
                $query->whereNotNull('closed_at');
            }
        });
    }
}
