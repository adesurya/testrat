<?php

namespace App\Supports;
use \MaxMind\Db\Reader;

class GeoIp
{
    private string $ip_address;
    private $city;
    private $asn;

    public function __construct($ip_address)
    {
        $this->ip_address = $ip_address;

        try {
            $this->city = (new \MaxMind\Db\Reader(storage_path('geoip/GeoLite2-City.mmdb')))->get($ip_address);
            $this->asn = (new \MaxMind\Db\Reader(storage_path('geoip/GeoLite2-ASN.mmdb')))->get($ip_address);
        } catch (Reader\InvalidDatabaseException $e) {
            return null;
        }
    }

    /**
     * @return object
     */
    private function getCity()
    {
        return (object) $this->city;
    }

    /**
     * @return object
     */
    private function getAsn()
    {
        return (object) $this->asn;
    }

    public function get()
    {
        $city = $this->getCity();
        $asn = $this->getAsn();

        return (object) [
            'city' 					=> $city->city['names']['en'] ?? '-',
            'country_code'			=> $city->country['iso_code'] ?? 'unknown',
            'country_name'			=> $city->country['names']['en'] ?? 'unknown',
            'continent'				=> $city->continent['names']['en'] ?? '-',
            'timezone'				=> $city->location['time_zone'] ?? '-',
            'subdivisions'			=> $city->subdivisions[0]['names']['en'] ?? '-',
            'loc_accuracy_radius'	=> $city->location['accuracy_radius'] ?? '-',
            'loc_lat'				=> $city->location['latitude'] ?? '-',
            'loc_lng'				=> $city->location['longitude'] ?? '-',
            'asn'                   => $asn->autonomous_system_organization ?? '-'
        ];
    }
}
