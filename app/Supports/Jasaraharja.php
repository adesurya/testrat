<?php

namespace App\Supports;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Jasaraharja
{
    private string $url = 'http://extern.jasaraharja.co.id/nws/WS_JServices.ashx';

    public function searchVrn($vrn)
    {
        try {
            $client = new Client();

            preg_match('/([a-zA-Z]+)([0-9]+)([a-zA-Z]+)/im', $vrn, $nopol);

            $api = $client->post($this->url, [
                'headers' => [
                    'APIKey'        => '48k8JKT48',
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                    'User-Agent'    => 'Mozilla/5.0 (Linux; Android 7.1.1; CPH1717; Flow) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/347.0.0.268 Mobile Safari/537.36'
                ],
                'json' => [
                    'Cat' => 'NOPOL',
                    'Params' => [
                        'NOPOL' => $nopol[1] . '-' . $nopol[2] . '-' . $nopol[3]
                    ],
                ],
            ]);

            $result = json_decode($api->getBody()->getContents())->INFO_NOPOL;

            if (!empty($result))
            {
                $result = collect($result)
                    ->transform(function ($nopol) {
                    return [
                        'no_polisi'     => Str::replace('-', ' ', $nopol->NO_POLISI),
                        'nopol_lama'    => $nopol->NOPOL_LAMA ?? '-',
                        'nik'           => $nopol->NO_KTP ?? '-',
                        'pemilik'       => $nopol->PEMILIK,
                        'alamat'        => $nopol->ALAMAT,
                        'merk'          => Str::squish($nopol->MERK),
                        'jenis_kend'    => Str::squish($nopol->JENIS_KEND),
                        'gol_kend'      => $nopol->GOL_KEND,
                        'tipe'          => $nopol->TIPE ?? '-',
                        'model'         => $nopol->MODEL ?? '-',
                        'tahun'         => $nopol->RAKIT,
                        'silinder'      => $nopol->SILINDER ?? '-',
                        'warna'         => Str::squish($nopol->WARNA),
                        'no_rangka'     => $nopol->NO_RANGKA,
                        'no_mesin'      => $nopol->NO_MESIN,
                        'tnkb'          => $nopol->TNKB ?? '-',
                        'bbm'           => $nopol->BBM,
                        'tgl_stnk'      => $nopol->TGL_STNK,
                        'tgl_daftar'    => $nopol->TGL_DAFTAR,
                        'tgl_mati_yad'  => Carbon::parse($nopol->TGL_MATI_YAD)->format('d/m/Y'),
                    ];
                });
                return $result[0];
            }
        }
        catch (GuzzleException $exception) {
            logger($exception->getMessage());
        }

        return null;
    }
}
