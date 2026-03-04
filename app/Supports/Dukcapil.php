<?php

namespace App\Supports;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;

class Dukcapil
{
    private string $url = "https://117.54.12.171:1788/";
    //private string $url = "https://180.250.223.122:8181/";

    public function searchNik($nik): \Illuminate\Support\Collection
    {
        $response = Http::withoutVerifying()
            ->timeout(600)
            ->asform()
            ->withOptions([
                'proxy' => 'socks5h://warproxy:War_Proxy_2024@103.179.134.70:1080'
            ])
            ->withUserAgent("Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)")
            ->post($this->url, [
                'RievO8cflO1AzKM'   => '3GZMZLnQWEkfQQM',
                'kcPoOwojB3ewVGA'   => 'n',
                'edAhjrapt2DdawZ'   => $nik
            ]);

        return $response->collect();
    }

    public function searchKk($kk): \Illuminate\Support\Collection
    {
        $response = Http::withoutVerifying()
            ->timeout(600)
            ->asform()
            ->withOptions([
                'proxy' => 'socks5h://warproxy:War_Proxy_2024@103.179.134.70:1080'
            ])
            ->withUserAgent("Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)")
            ->post($this->url, [
                'RievO8cflO1AzKM'   => '3GZMZLnQWEkfQQM',
                'kcPoOwojB3ewVGA'   => 'k',
                'edAhjrapt2DdawZ'   => $kk
            ]);

        return $response->collect();
    }
}
