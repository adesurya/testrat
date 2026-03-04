<?php

namespace App\Supports;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use \Illuminate\Support\Collection;

class Gojek
{
    private string $url = 'https://jarvis-backend.golabs.io/api/';

    public function search(array $query): ?Collection
    {
        $url = $this->url . '/users?page='. ($query['page'] ?? '1') . '&per_page='.($query['perPage'] ?? '25').'&query=' . urlencode($query['query']);

        return $this ->request($url);
    }

    public function customer(int $customer_id): ?Collection
    {
        return $this->request($this->url . 'customers/' . $customer_id);
    }

    public function deviceIdentifier(array $query): ?Collection
    {
        return $this->request($this->url . 'device_identifiers/fetch?page='. ($query['page'] ?? '1') . '&per_page='.($query['perPage'] ?? '25') . '&user_id=' . $query['user_id'] . '&user_type=' . ($query['type'] ?? 'customer'));
    }

    public function bookings(array $query): ?Collection
    {
        $url = $this->url . 'customers/'.$query['customer_id'].'/bookings?page='. ($query['page'] ?? '1') . '&per_page='.($query['perPage'] ?? '25');

        return $this->request($url);
    }

    private function request($url): ?Collection
    {
        try {
            $response = Http::timeout(1000)
                ->connectTimeout(1000)
                ->withoutVerifying()
                ->withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:126.0) Gecko/20100101 Firefox/126.0')
                ->withOptions([
                    'proxy' => 'socks5h://gjk:GJK2024@0.tcp.ap.ngrok.io:19357'
                ])
                ->withHeader('Authorization', 'Bearer ' . Setting::get('gojek_token'))
                ->withHeader('Accept', 'application/json')
                ->get($url);

            return $response->collect();
        }
        catch (\Exception $e) {
            logger($e->getMessage());
        }

        return null;
    }
}
