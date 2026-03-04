<?php

namespace App\Supports;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BankAccount
{
    private string $url = 'https://api-rekening.lfourr.com/';

    public function ewallet($account)
    {
        $responses = Http::withoutVerifying()
            ->withOptions([
                'proxy' => 'socks5h://warproxy:War_Proxy_2024@103.179.134.70:1080'
            ])
            ->withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:105.0) Gecko/20100101 Firefox/105.0')
            ->timeout(600)
            ->retry(3, 100)
            ->pool(fn (Pool $pool) => [
                $pool->as('DANA')->get($this->url . '/getEwalletAccount?bankCode=DANA&accountNumber='.$account),
                $pool->as('GOPAY')->get($this->url . '/getEwalletAccount?bankCode=GOPAY&accountNumber='.$account),
                $pool->as('GOPAYDRIVER')->get($this->url . '/getEwalletAccount?bankCode=GOPAYDRIVER&accountNumber='.$account),
                $pool->as('LINKAJA')->get($this->url . '/getEwalletAccount?bankCode=LINKAJA&accountNumber='.$account),
                $pool->as('OVO')->get($this->url . '/getEwalletAccount?bankCode=OVO&accountNumber='.$account),
                $pool->as('SHOPEEPAY')->get($this->url . '/getEwalletAccount?bankCode=SHOPEEPAY&accountNumber='.$account)
            ]);

        if (
            $responses['DANA']->ok() &&
            $responses['GOPAY']->ok() &&
            $responses['GOPAYDRIVER']->ok() &&
            $responses['LINKAJA']->ok() &&
            $responses['OVO']->ok() &&
            $responses['SHOPEEPAY']->ok()
        )
        {
            return collect([
                [
                    'bank_name'         => 'DANA',
                    'account_number'    => $responses['DANA']->collect()['data']['accountnumber']?? null,
                    'account_name'      => $responses['DANA']->collect()['data']['accountname'] == $account ? null : Str::replace("DANA Top Up ", "", $responses['DANA']->collect()['data']['accountname'])
                ],
                [
                    'bank_name'         => 'GOPAY',
                    'account_number'    => $responses['GOPAY']->collect()['data']['accountnumber']?? null,
                    'account_name'      => isset($responses['GOPAY']->collect()['data']) ? Str::upper($responses['GOPAY']->collect()['data']['accountname']) : null
                ],
                [
                    'bank_name'         => 'GOPAYDRIVER',
                    'account_number'    => $responses['GOPAYDRIVER']->collect()['data']['accountnumber']?? null,
                    'account_name'      => isset($responses['GOPAYDRIVER']->collect()['data']) ? Str::upper($responses['GOPAYDRIVER']->collect()['data']['accountname']) : null,
                ],
                [
                    'bank_name'         => 'LINKAJA',
                    'account_number'    => $responses['LINKAJA']->collect()['data']['accountnumber']?? null,
                    'account_name'      => Str::upper($responses['LINKAJA']->collect()['data']['accountname']) ?? null,
                ],
                [
                    'bank_name'         => 'OVO',
                    'account_number'    => $responses['OVO']->collect()['data']['accountnumber']?? null,
                    'account_name'      => isset($responses['OVO']->collect()['data']) ? Str::upper($responses['OVO']->collect()['data']['accountname']) : null,
                ],
                [
                    'bank_name'         => 'SHOPEEPAY',
                    'account_number'    => $responses['SHOPEEPAY']->collect()['data']['accountnumber']?? null,
                    'account_name'      => isset($responses['SHOPEEPAY']->collect()['data']) ? Str::replace('SHOPEEPAY/', '', $responses['SHOPEEPAY']->collect()['data']['accountname']) : null,
                ],
            ])->reject(function ($value, $key) {
                return $value['account_name'] == null;
            })->values();
        }

        return [];
    }

    public function bank($code, $account)
    {
        $response = Http::withoutVerifying()
            ->withOptions([
                'proxy' => 'socks5h://warproxy:War_Proxy_2024@103.179.134.70:1080'
            ])
            ->withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:105.0) Gecko/20100101 Firefox/105.0')
            ->timeout(600)
            ->get($this->url . 'getBankAccount?bankCode='.$code.'&accountNumber='.$account);

        $result = $response->collect();

        if ($result['status'] == false)
            return [];

        return [[
            'bank_name'       => $result['data']['bankname'],
            'account_number'  => $result['data']['accountnumber'],
            'account_name'    => $result['data']['accountname'],
        ]];
    }
}
