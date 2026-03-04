<?php

namespace App\Models\Imigration;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Passport extends Model
{
    use HasFactory;

    protected $connection = 'paspor';
    protected $table = 'poolpaspor';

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

    public function scopeFindByName($query, $name)
    {
        $splp = DB::connection('paspor')->table('poolsplp')->select(
            'nama_di_paspor as name',
            'tempat_lahir as place_of_birth',
            'tanggal_lahir as date_of_birth',
            'status_sipil as civil_status',
            'jenis_kelamin as gender',
            'alamat as address',
            'jenis_identitas as identity_type',
            'nik as identity_no',
            'tgl_dikeluarkan_nik as identity_issued_date',
            'pekerjaan as occupation',
            'no_hp as phone_number',
            'no_paspor as passport_number',
            'no_paspor_lama as old_passport_number',
            'jenis_paspor as passport_type',
            'tanggal_diterbitkan_paspor as passport_date_of_issue',
            'tanggal_habis_berlaku_paspor as passport_date_of_expiry',
            'kantor_penerbit as passport_publishing_office',
        )->whereRaw('MATCH (`nama_di_paspor`) AGAINST (? IN NATURAL LANGUAGE MODE)', [ $this->fmt($name) ]);

        $query
            ->select(
                'nama_di_paspor as name',
                'tempat_lahir as place_of_birth',
                'tanggal_lahir as date_of_birth',
                'status_sipil as civil_status',
                'jenis_kelamin as gender',
                'alamat as address',
                'jenis_identitas as identity_type',
                'nik as identity_no',
                'tgl_dikeluarkan_nik as identity_issued_date',
                'pekerjaan as occupation',
                'no_hp as phone_number',
                'no_paspor as passport_number',
                'no_paspor_lama as old_passport_number',
                'jenis_paspor as passport_type',
                'tanggal_diterbitkan_paspor as passport_date_of_issue',
                'tanggal_habis_berlaku_paspor as passport_date_of_expiry',
                'kantor_penerbit as passport_publishing_office',
            )
            ->whereRaw('MATCH (`nama_di_paspor`) AGAINST (? IN NATURAL LANGUAGE MODE)', [ $this->fmt($name) ])
            ->union($splp);
    }

    public function scopeFindBy($query, $where)
    {
        $splp = DB::connection('paspor')->table('poolsplp')->select(
            'nama_di_paspor as name',
            'tempat_lahir as place_of_birth',
            'tanggal_lahir as date_of_birth',
            'status_sipil as civil_status',
            'jenis_kelamin as gender',
            'alamat as address',
            'jenis_identitas as identity_type',
            'nik as identity_no',
            'tgl_dikeluarkan_nik as identity_date_of_issue',
            'pekerjaan as occupation',
            'no_hp as phone_number',
            'no_paspor as passport_number',
            'no_paspor_lama as old_passport_number',
            'jenis_paspor as passport_type',
            'tanggal_diterbitkan_paspor as passport_date_of_issue',
            'tanggal_habis_berlaku_paspor as passport_date_of_expiry',
            'kantor_penerbit as passport_publishing_office',
        )->where($where);

        $query
            ->select(
                'nama_di_paspor as name',
                'tempat_lahir as place_of_birth',
                'tanggal_lahir as date_of_birth',
                'status_sipil as civil_status',
                'jenis_kelamin as gender',
                'alamat as address',
                'jenis_identitas as identity_type',
                'nik as identity_no',
                'tgl_dikeluarkan_nik as identity_date_of_issue',
                'pekerjaan as occupation',
                'no_hp as phone_number',
                'no_paspor as passport_number',
                'no_paspor_lama as old_passport_number',
                'jenis_paspor as passport_type',
                'tanggal_diterbitkan_paspor as passport_date_of_issue',
                'tanggal_habis_berlaku_paspor as passport_date_of_expiry',
                'kantor_penerbit as passport_publishing_office',
            )
            ->where($where)
            ->union($splp);
    }
}
