<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Citizen extends Model
{
    use HasFactory;

    protected $connection = 'oracle';
    protected $table = 'BIODATA_WNI';

    public $incrementing = 'false';
    public $timestamps = 'false';

    protected $primaryKey = 'NIK';

    protected $casts = [
        'TGL_LHR'   => 'date:d-m-Y'
    ];

    protected $hidden = [
        'rn'
    ];

    public function scopeFindNik($query, $nik)
    {
        $query
            ->select([
                'BIODATA_WNI.NIK',
                'BIODATA_WNI.NAMA_LGKP as NAMA',
                DB::raw('(BIODATA_WNI.TMPT_LHR || \', \' || BIODATA_WNI.TGL_LHR) as LAHIR'),
                'ref.DESCRIP as JENIS_KLMIN',
                DB::raw('(dakel.ALAMAT || \', \' || kec.nama_kec || \', \' || kel.nama_kel || \', \' || kab.nama_kab || \', \' || prop.nama_prop) as ALAMAT'),
            ])
            ->where('BIODATA_WNI.NIK', $nik)
            ->join('data_keluarga as dakel', 'BIODATA_WNI.no_kk', '=', 'dakel.no_kk')
            ->join('SIAK_REFF.SETUP_PROP as prop', 'BIODATA_WNI.no_prop', '=', 'prop.no_prop')
            ->join('SIAK_REFF.SETUP_KAB as kab', function($join) {
                $join->on('BIODATA_WNI.no_kab', '=', 'kab.no_kab');
                $join->on('BIODATA_WNI.no_prop', '=', 'kab.no_prop');
            })
            ->join('SIAK_REFF.SETUP_KEC as kec', function($join) {
                $join->on('BIODATA_WNI.no_prop', '=', 'kec.no_prop');
                $join->on('BIODATA_WNI.no_kab', '=', 'kec.no_kab');
                $join->on('BIODATA_WNI.no_kec', '=', 'kec.no_kec');
            })
            ->join('SIAK_REFF.SETUP_KEL as kel', function($join) {
                $join->on('BIODATA_WNI.no_prop', '=', 'kel.no_prop');
                $join->on('BIODATA_WNI.no_kab', '=', 'kel.no_kab');
                $join->on('BIODATA_WNI.no_kec', '=', 'kel.no_kec');
                $join->on('BIODATA_WNI.no_kel', '=', 'kel.no_kel');
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref', function($join) {
                $join->on('BIODATA_WNI.jenis_klmin', '=', 'ref.no');
                $join->on('ref.sect', '=', 801);
            })
        ;
    }

    public function scopeSearchName($query, $name)
    {
        $query
            ->select([
                'BIODATA_WNI.NIK',
                'BIODATA_WNI.NAMA_LGKP as NAMA',
                DB::raw('(BIODATA_WNI.TMPT_LHR || \', \' || BIODATA_WNI.TGL_LHR) as LAHIR'),
                'ref.DESCRIP as JENIS_KLMIN',
                DB::raw('(dakel.ALAMAT || \', \' || kec.nama_kec || \', \' || kel.nama_kel || \', \' || kab.nama_kab || \', \' || prop.nama_prop) as ALAMAT'),
            ])
            ->whereRaw("CONTAINS(BIODATA_WNI.NAMA_LGKP, ?, 1) > 0", [$name])
            ->join('data_keluarga as dakel', 'BIODATA_WNI.no_kk', '=', 'dakel.no_kk')
            ->join('SIAK_REFF.SETUP_PROP as prop', 'BIODATA_WNI.no_prop', '=', 'prop.no_prop')
            ->join('SIAK_REFF.SETUP_KAB as kab', function($join) {
                $join->on('BIODATA_WNI.no_kab', '=', 'kab.no_kab');
                $join->on('BIODATA_WNI.no_prop', '=', 'kab.no_prop');
            })
            ->join('SIAK_REFF.SETUP_KEC as kec', function($join) {
                $join->on('BIODATA_WNI.no_prop', '=', 'kec.no_prop');
                $join->on('BIODATA_WNI.no_kab', '=', 'kec.no_kab');
                $join->on('BIODATA_WNI.no_kec', '=', 'kec.no_kec');
            })
            ->join('SIAK_REFF.SETUP_KEL as kel', function($join) {
                $join->on('BIODATA_WNI.no_prop', '=', 'kel.no_prop');
                $join->on('BIODATA_WNI.no_kab', '=', 'kel.no_kab');
                $join->on('BIODATA_WNI.no_kec', '=', 'kel.no_kec');
                $join->on('BIODATA_WNI.no_kel', '=', 'kel.no_kel');
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref', function($join) {
                $join->on('BIODATA_WNI.jenis_klmin', '=', 'ref.no');
                $join->on('ref.sect', '=', 801);
            })
        ;
    }

    public function scopeGetNik($query, $nik)
    {
        $query
            ->select([
                'BIODATA_WNI.NO_KK',
                'BIODATA_WNI.NIK',
                'BIODATA_WNI.NAMA_LGKP',
                'BIODATA_WNI.TMPT_LHR',
                'BIODATA_WNI.TGL_LHR',
                'prop.nama_prop as PROP_NAME',
                'kab.nama_kab as KAB_NAME',
                'kec.nama_kec as KEC_NAME',
                'kel.nama_kel as KEL_NAME',
                'dakel.no_rt as NO_RT',
                'dakel.no_rw as NO_RW',
                'dakel.ALAMAT as ALAMAT',
                'BIODATA_WNI.NO_AKTA_LHR',
                'BIODATA_WNI.TGL_KWN',
                'BIODATA_WNI.NO_AKTA_KWN',
                'BIODATA_WNI.NO_AKTA_CRAI as NO_AKTA_CERAI',
                'BIODATA_WNI.TGL_CRAI',
                'BIODATA_WNI.NIK_IBU',
                'BIODATA_WNI.NAMA_LGKP_IBU',
                'BIODATA_WNI.NIK_AYAH',
                'BIODATA_WNI.NAMA_LGKP_AYAH',
                'BIODATA_WNI.FLAG_STATUS',
                'ref_JENIS_PKRJN.DESCRIP as JENIS_PKRJN',
                'ref_GOL_DARAH.DESCRIP as GOL_DARAH',
                'ref_AGAMA.DESCRIP as AGAMA',
                'ref_STAT_KWN.DESCRIP as STATUS_KAWIN',
                'ref_STAT_HBKEL.DESCRIP as STAT_HBKEL',
                'ref_klmn.DESCRIP as JENIS_KLMIN',
                'ref_PDDK_AKH.DESCRIP as PDDK_AKH',
                'dakel.DUSUN',
                'dakel.KODE_POS'
            ])
            ->where('BIODATA_WNI.NIK', $nik)
            ->join('data_keluarga as dakel', 'BIODATA_WNI.no_kk', '=', 'dakel.no_kk')
            ->join('SIAK_REFF.SETUP_PROP as prop', 'BIODATA_WNI.no_prop', '=', 'prop.no_prop')
            ->join('SIAK_REFF.SETUP_KAB as kab', function($join) {
                $join->on('BIODATA_WNI.no_kab', '=', 'kab.no_kab');
                $join->on('BIODATA_WNI.no_prop', '=', 'kab.no_prop');
            })
            ->join('SIAK_REFF.SETUP_KEC as kec', function($join) {
                $join->on('BIODATA_WNI.no_prop', '=', 'kec.no_prop');
                $join->on('BIODATA_WNI.no_kab', '=', 'kec.no_kab');
                $join->on('BIODATA_WNI.no_kec', '=', 'kec.no_kec');
            })
            ->join('SIAK_REFF.SETUP_KEL as kel', function($join) {
                $join->on('BIODATA_WNI.no_prop', '=', 'kel.no_prop');
                $join->on('BIODATA_WNI.no_kab', '=', 'kel.no_kab');
                $join->on('BIODATA_WNI.no_kec', '=', 'kel.no_kec');
                $join->on('BIODATA_WNI.no_kel', '=', 'kel.no_kel');
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref_klmn', function($join) {
                $join->on('BIODATA_WNI.jenis_klmin', '=', 'ref_klmn.no');
                $join->on('ref_klmn.sect', '=', 801);
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref_JENIS_PKRJN', function($join) {
                $join->on('BIODATA_WNI.JENIS_PKRJN', '=', 'ref_JENIS_PKRJN.no');
                $join->on('ref_JENIS_PKRJN.sect', '=', 201);
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref_GOL_DARAH', function($join) {
                $join->on('BIODATA_WNI.GOL_DRH', '=', 'ref_GOL_DARAH.no');
                $join->on('ref_GOL_DARAH.sect', '=', 401);
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref_AGAMA', function($join) {
                $join->on('BIODATA_WNI.AGAMA', '=', 'ref_AGAMA.no');
                $join->on('ref_AGAMA.sect', '=', 501);
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref_STAT_KWN', function($join) {
                $join->on('BIODATA_WNI.STAT_KWN', '=', 'ref_STAT_KWN.no');
                $join->on('ref_STAT_KWN.sect', '=', 601);
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref_STAT_HBKEL', function($join) {
                $join->on('BIODATA_WNI.STAT_HBKEL', '=', 'ref_STAT_HBKEL.no');
                $join->on('ref_STAT_HBKEL.sect', '=', 301);
            })
            ->leftJoin('SIAK_REFF.REF_SIAK_WNI as ref_PDDK_AKH', function($join) {
                $join->on('BIODATA_WNI.PDDK_AKH', '=', 'ref_PDDK_AKH.no');
                $join->on('ref_PDDK_AKH.sect', '=', 101);
            })
        ;
    }

    public function scopeGetKk($query, $kk)
    {
        $query
            ->select([
                'BIODATA_WNI.NIK',
                'BIODATA_WNI.NAMA_LGKP',
                'BIODATA_WNI.TMPT_LHR',
                'BIODATA_WNI.TGL_LHR',
                'BIODATA_WNI.JENIS_KLMIN',
                DB::raw('(SELECT DESCRIP FROM SIAK_REFF.REF_SIAK_WNI WHERE "NO" = BIODATA_WNI.JENIS_KLMIN AND "SECT" = 801 ) as JENIS_KLMIN'),
                DB::raw('(SELECT DESCRIP FROM SIAK_REFF.REF_SIAK_WNI WHERE "NO" = BIODATA_WNI.STAT_HBKEL AND "SECT" = 301 ) as STAT_HBKEL'),
                DB::raw('(SELECT DESCRIP FROM SIAK_REFF.REF_SIAK_WNI WHERE "NO" = BIODATA_WNI.STAT_KWN AND "SECT" = 601 ) as STATUS_KAWIN'),
                'BIODATA_WNI.NAMA_LGKP_IBU',
                'BIODATA_WNI.NAMA_LGKP_AYAH'
            ])
            ->where('BIODATA_WNI.NO_KK', $kk)
        ;
    }
}
