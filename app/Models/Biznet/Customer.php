<?php

namespace App\Models\Biznet;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Support\Facades\DB;

class Customer extends Model
{
    protected $connection = 'biznet';
    protected $primaryKey = 'customer_id';

    private function fmt($term)
    {
        $term = str_replace(['-', '+', '<', '>', '@', '(', ')', '~'], '', $term);
        $words = explode(' ', $term);

        foreach ($words as $key => $word)
        {
            if (strlen($word) >= 3) {
                $words[$key] = '*' . $word . '*';
            }
        }

        return implode(' ', $words);
    }

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date'
        ];
    }

    public function scopeFindByName($query, $name)
    {
        $query->select(
            'bz_id as biznet_id',
            'customer_segment',
            'customer_category',
            DB::raw('DATE_FORMAT(date_of_birth, "%d-%m-%Y") as dob'),
            DB::raw('CONCAT_WS(" ", first_name, last_name) as name'),
            'identification_type',
            'identification_number',
            DB::raw('LOWER(email_id) as email'),
            DB::raw('REPLACE(mobile_number, "+", "") as msisdn'),
        )
            ->whereFullText(['first_name', 'last_name'], $name);
    }

    public function scopeFindBy($query, $where)
    {
        $query->select(
            'bz_id as biznet_id',
            'customer_segment',
            'customer_category',
            DB::raw('DATE_FORMAT(date_of_birth, "%d-%m-%Y") as dob'),
            DB::raw('CONCAT_WS(" ", first_name, last_name) as name'),
            'identification_type',
            'identification_number',
            DB::raw('LOWER(email_id) as email'),
            DB::raw('REPLACE(mobile_number, "+", "") as msisdn'),
        )->where($where);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class, 'customer_id');
    }

    public function contractAccounts(): hasMany
    {
        return $this->hasMany(ContractAccount::class, 'customer_id');
    }
}
