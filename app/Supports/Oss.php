<?php

namespace App\Supports;

use App\Models\Company;
use App\Models\Setting;
use GuzzleHttp\Client;
use Illuminate\Support\Str;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Pool;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;

class Oss
{
    private Client $client;

    private string $url     = 'https://api-prd.oss.go.id';

    public function __construct()
    {
        $this->client = new Client([
            'base_uri'  => $this->url,
            'timeout'   => 120,
            'verify'    => false,
            'proxy' => 'socks5h://warproxy:War_Proxy_2024@103.179.134.70:1080',
            'headers'   => [
                'Content-Type'  => 'applicationnn/json',
                'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:109.0) Gecko/20100101 Firefox/110.0',
                'User_key'      => config('oss.userKey'),
                'Authorization' => 'Bearer ' . Setting::get('oss_token')
            ]
        ]);
    }

    public function cekToken(): bool
    {
        try {
            $response = $this->client->post('/v1/sso/users/validate-token');

            $response = json_decode($response->getBody()->getContents());

            if ($response->status == 200)
            {
                return true;
            }
        }
        catch (\Exception $e) {
            return $this->login();
        }

        return false;
    }

    public function login(): bool
    {
        try {
            $response = $this->client->post('/v1/sso/new/users/login', [
                'headers'   => [
                    'Authorization' => 'Basic T1NTMDAwOlV4NEJYVkJXVzJWZmFGRXhVenRVWmxKakFHdFFPbEZx'
                ],
                'json'      => [
                    'username'  => config('oss.username'),
                    'password'  => config('oss.password')
                ]
            ]);

            $response = json_decode($response->getBody()->getContents());

            if ($response->status == 200)
            {
                Setting::set('oss_token', $response->data->access_token);
                return true;
            }
        }
        catch (\Exception $e) {
            logger($e->getMessage());
        }

        return false;
    }

    public function search(array $permohonan): ?\Illuminate\Support\Collection
    {
        try {
            $this->cekToken();

            $response = $this->client->post('/v1/tracking/tracking/dataTableTracking', [
                'json' => [
                    'permohonan'    => $permohonan,
                    'columns'       => [
                        [
                            'data'          => 'id_permohonan',
                            'searchable'    => false,
                            'sortable'      => false
                        ],
                        ['data' => 'id_permohonan'],
                        ['data' => 'id_akta'],
                        ['data' => 'id_profile'],
                        ['data' => 'nib'],
                        ['data' => 'status_nib'],
                        ['data' => 'tanggal_terbit_oss'],
                        ["data" => "nomor_identitas"],
                        ['data' => 'npwp_perusahaan'],
                        ['data' => 'nama_perusahaan'],
                        ['data' => 'skala_usaha'],
                        ['data' => 'jenis_perusahaan_uraian'],
                        ['data' => 'email_perusahaan'],
                        ['data' => 'nomor_telp_perusahaan'],
                        ['data' => 'daereah_perusahaan'],
                        ['data' => 'rt_rw_perusahaan'],
                        ['data' => 'kode_pos_perusahaan'],
                        ['data' => 'status_penanaman_modal'],
                        ['data' => 'total_modal_dasar'],
                        ['data' => 'total_modal_ditempatkan'],
                        ['data' => 'dalam_bentuk_uang'],
                        ['data' => 'dalam_bentuk_lain'],
                    ],
                    'order' => [
                        'column'    => 'id_permohonan',
                        'dir'       => 'asc'
                    ],
                    'page'      => 1,
                    'perPage'   => 999999999,
                    'limit'     => 999999999
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true)['items'];

            $result = collect($result)->transform(function($d) {
                // <-- Bypass
                //$permohonan = $this->detailPermohonan($d['id_profile']);
                $alamat = $this->convertAlamat($d['daereah_perusahaan'], $d['rt_rw_perusahaan'], $d['kode_pos_perusahaan']);
                return [
                    'id'                    => $this->md5ToUuid(md5($d['id_permohonan'] . $d['id_akta'] . $d['id_profile'])),
                    'id_akta'               => $d['id_akta'],
                    'id_profile'            => $d['id_profile'],
                    'nib'                   => $d['nib'],
                    'tanggal_terbit_oss'    => $d['tanggal_terbit_oss'],
                    'status_nib'            => $d['status_nib'],
                    'nik'                   => !empty($d['nomor_identitas']) ? ( !empty(trim($d['nomor_identitas'])) ? trim(Str::replace(['NAKTIF_', 'NOHAK_AKSES_'], '', $d['nomor_identitas'])) : null ) : null,
                    'npwp'                  => !empty($d['npwp_perusahaan']) ? ( !empty(trim($d['npwp_perusahaan'])) ? trim($d['npwp_perusahaan']) : null ) : null,
                    'nama'                  => $d['nama_perusahaan'],
                    'skala_usaha'           => $d['skala_usaha'],
                    'jenis_perusahaan'      => $d['jenis_perusahaan_uraian'],
                    'email'                 => $d['email_perusahaan'],
                    'nomor_telepon'         => $d['nomor_telp_perusahaan'],
                    'alamat'                => !empty($alamat) ? Str::squish($alamat) : null,
                    'status_penanaman_modal'=> $d['status_penanaman_modal'],
                    'modal_dasar'           => $d['total_modal_dasar'],
                    'modal_ditempatkan'     => $d['total_modal_ditempatkan'],
                    'modal_disetorkan'      => $d['dalam_bentuk_uang'],
                    'modal_disetorkan_lain' => $d['dalam_bentuk_lain'],
                ];
            })
                ->values()
                ->transform(
                    function($d) {
                        return collect($d)
                            ->merge($this->getData($d['id_akta']))
                            ->forget([
                                'id_permohonan',
                                'id_akta',
                                'id_profile',
                            ])
                            ->toArray();
                    }
                )->values();

            $this->saveToDb($result);

            return $result;
        }
        catch (\Exception $e) {}

        return null;
    }

    private function md5ToUuid($str)
    {
        return substr($str, 0, 8 ) .'-'.
            substr($str, 8, 4) .'-'.
            substr($str, 12, 4) .'-'.
            substr($str, 16, 4) .'-'.
            substr($str, 20);
    }

    private function saveToDb($data)
    {
        try {
            $res = $data->chunk(1000);
            if ($res->count())
            {
                foreach ($res->toArray() as $values)
                {
                    $result = [];
                    if (count($values))
                    {
                        foreach ($values as $value)
                        {
                            if (is_array($value['pengesahan']))
                            {
                                $value['pengesahan'] = json_encode($value['pengesahan']);
                            }

                            if (is_array($value['pengurus']))
                            {
                                $value['pengurus'] = json_encode($value['pengurus']);
                            }

                            if (is_array($value['kegiatan']))
                            {
                                $value['kegiatan'] = json_encode($value['kegiatan']);
                            }

                            $result[] = $value;
                        }

                        Company::upsert(
                            $result,
                            ['id']
                        );
                    }
                }
            }
        } catch (\Exception $e)
        {
            logger($e->getMessage());
        }
    }

    private function convertAlamat($daerah, $rtrw = null, $kode_pos = null): string
    {
        $expl = !empty($daerah) ? explode('<br>', $daerah) : null;

        $array = [
            'alamat'    => $expl[0] ?? null,
            'rt_rw'     => $rtrw ? 'RT/RW '. $rtrw : null,
            'kelurahan' => (isset($expl[1]) ? str_replace('Kelurahan : ', '', $expl[1]) : null) ?? null,
            'kesamatan' => (isset($expl[2]) ? str_replace('Kecamatan : ', '', $expl[2]) : null) ?? null,
            'kota'      => (isset($expl[3]) ? str_replace('Kab/Kota : ', '', $expl[3]) : null) ?? null,
            'provinsi'  => (isset($expl[4]) ? str_replace('Provinsi : ', '', $expl[4]) : null) ?? null,
            'kode_pos'  => $kode_pos
        ];

        return implode(', ', array_filter($array));
    }

    private function encode($payload): string
    {
        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256'
        ];

        $segments = [];

        $segments[] = $this->urlb64(json_encode($header));
        $segments[] = $this->urlb64(json_encode($payload));

        $signing_input = implode('.', $segments);

        $signature = hash_hmac('sha256', $signing_input, 'os5r6a!', true);

        $segments[] = $this->urlb64($signature);

        return implode('.', $segments);
    }

    private function urlb64($input): array|string
    {
        return str_replace('=', '', strtr(base64_encode($input), '+/', '-_'));
    }

    // bypassed
    public function detailPermohonan($id_profile)
    {
        $response = $this->client->post('/v1/izin/main/getDetailPermohonanV2', [
            'json'  => [
                'dataPermohonan' => [
                    'id_profile' => $this->encode($id_profile)
                ]
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true)['data']['dataNib'];
        return collect($result)->transform(function($d) {
            return [
                'rt_rw'                     => !empty($d['rt_rw_perusahaan']) ? $d['rt_rw_perusahaan'] : null,
                'kode_pos'                  => $d['kode_pos_perusahaan'],
                'email'                     => $d['email_perusahaan'],
                'nomor_telepon'             => $d['nomor_telp_perusahaan'],
                'modal_dasar'               => $d['total_modal_dasar'],
                'modal_ditempatkan'         => $d['total_modal_ditempatkan'],
                'modal_disetorkan'          => $d['dalam_bentuk_uang'],
                'modal_disetorkan_lain'     => $d['dalam_bentuk_lain'],
            ];
        })->first();
    }

    private function parsePengesahan($response): ?array
    {
        $result = collect($response)->transform(function ($d) {
            $aktaPengesahan = explode('<div>', $d['nomor_akta_pengesahan']);
            $notaris = explode('<div>', $d['notaris']);
            $nomorPengesahan = explode('<div>', $d['nomor_pengesahan']);

            $tanggalPengesahan = Str::of($nomorPengesahan[1])->stripTags()->replace('Tgl. Pengesahan : ', '')->value();
            $tanggalAktaPengesahan = Str::of($aktaPengesahan[1])->stripTags()->replace('Tanggal : ', '')->value();

            return [
                'nomor_pengesahan'      => !empty($nomorPengesahan[0]) ? $nomorPengesahan[0] : null,
                'tanggal_pengesahan'    => !empty($tanggalPengesahan) ?  $tanggalPengesahan : null,
                'nomor_akta_pengesahan' => !empty($aktaPengesahan[0]) ? $aktaPengesahan[0] : null,
                'tgl_akta_pengesahan'   => !empty($tanggalAktaPengesahan) ?  $tanggalAktaPengesahan : null,
                'notaris'               => !empty($notaris[0]) ? trim($notaris[0]) : null,
            ];
        })->toArray();

        return (count($result) >= 1) ? $result : null;
    }

    private function parsePengurus($response): ?array
    {
        $result = collect($response)->transform(function($d) {
            //$alamat = $this->convertAlamat($d['daerah']);
            return [
                'nomor_identitas'   => !empty($d['nomor_identitas']) ? $d['nomor_identitas'] : null,
                'npwp'              => !empty($d['npwp']) ? ( !empty(Str::squish($d['npwp'])) ? (Str::squish($d['npwp'])) : null ) : null,
                'nama'              => Str::upper($d['nama']),
                'tanggal_lahir'     => $d['tanggal_lahir'],
                'jabatan'           => !empty($d['jabatan']) ? $d['jabatan'] : null,
                'negara_asal'       => $d['negara_asal'],
                'tipe_jenis_modal'  => $d['tipe_jenis_modal'],
                'email'             => !empty($d['email']) ? $d['email'] : null,
                'nomor_telepon'     => !empty($d['nomor_handphone']) ? $d['nomor_handphone'] : null,
                'alamat'            => !empty($d['alamat']) ? Str::squish($d['alamat']) : null,
                'total_modal'       => ($d['total_modal'] == 'Rp 0') ? null : $d['total_modal'],
                'status'            => $d['status'],
            ];
        })->toArray();

        return (count($result) >= 1) ? $result : null;
    }

    private function parseKegiatan($response): ?array
    {
        $result = collect($response)->transform(fn($d) => [
            'kbli'      => $d['kbli'],
            'maksud'    => !empty($d['maksud_uraian']) ? $d['maksud_uraian'] : null,
            'tujuan'    => !empty($d['tujuan_uraian']) ? $d['tujuan_uraian'] : null,
        ])->reject(fn($d) => is_null($d['kbli']) && is_null($d['maksud']) && is_null($d['tujuan']))
            ->values()
            ->toArray();

        return (count($result) >= 1) ? $result : null;
    }

    // PARAREL REQS
    private function getData($id_akta): array
    {
        if (!$id_akta)
        {
            return [
                'pengesahan'  => null,
                'pengurus'    => null,
                'kegiatan'    => null,
            ];
        }

        $requests = function ($id_akta)
        {
            yield new Request(
                'POST',
                '/v1/izin/legalitas/dataTablePengesahan',
                [
                    'Content-Type'  => 'application/json'
                ],
                json_encode([
                    'legalitas' => [
                        'id_akta' => $id_akta
                    ],
                    'columns'   => [
                        ['data' => 'nomor_pengesahan'],
                        ['data' => 'nomor_akta_pengesahan'],
                        ['data' => 'notaris'],
                    ],
                    'order' => [
                        'column'    => 'id_legal_pengesahan',
                        'dir'       => 'asc'
                    ],
                    'page'      => 1,
                    'perPage'   => 999999999,
                ])
            );

            yield new Request(
                'POST',
                '/v1/izin/legalitas/dataTablePJPS',
                [
                    'Content-Type'  => 'application/json'
                ],
                json_encode([
                    'legalitas' => [
                        'id_akta' => $id_akta
                    ],
                    'columns'   => [
                        ['data' => 'nomor_identitas'],
                        ['data' => 'npwp'],
                        ['data' => 'nama'],
                        ['data' => 'tanggal_lahir'],
                        ['data' => 'jabatan'],
                        ['data' => 'negara_asal'],
                        ['data' => 'tipe_jenis_modal'],
                        ['data' => 'status'],
                        ['data' => 'email'],
                        ['data' => 'nomor_handphone'],
                        ['data' => 'alamat'],
                        ['data' => 'daerah'],
                        ['data' => 'rt_rw'],
                        ['data' => 'total_modal'],
                    ],
                    'order' => [
                        'column'    => 'id_pj',
                        'dir'       => 'asc'
                    ],
                    'page'      => 1,
                    'perPage'   => 999999999,
                ])
            );

            yield new Request(
                'POST',
                '/v1/izin/legalitas/dataTableMakudTujuan',
                [
                    'Content-Type'  => 'application/json'
                ],
                json_encode([
                    'legalitas' => [
                        'id_akta' => $id_akta
                    ],
                    'columns'   => [
                        ['data' => 'kbli'],
                        ['data' => 'maksud_uraian'],
                        ['data' => 'tujuan_uraian']
                    ],
                    'order' => [
                        'column'    => 'id_maksud_tujuan',
                        'dir'       => 'asc'
                    ],
                    'page'      => 1,
                    'perPage'   => 999999999,
                    'limit'     => 999999999
                ])
            );
        };

        $result = [];

        $pool = new Pool($this->client, $requests($id_akta), [
            'concurrency' => 10,
            'fulfilled' => function (Response $response, $index) use (&$result) {
                $result[$index] = json_decode($response->getBody()->getContents(), true)['items'];
            },
            'rejected' => function (RequestException $reason, $index) use (&$result) {
                $result[$index] = null;
            },
        ]);

        $promise = $pool->promise();
        $promise->wait();

        return [
            'pengesahan'  => !is_null($result[0]) ? $this->parsePengesahan($result[0]) : null,
            'pengurus'    => !is_null($result[1]) ? $this->parsePengurus($result[1]) : null,
            'kegiatan'    => !is_null($result[2]) ? $this->parseKegiatan($result[2]) : null,
        ];
    }
}
