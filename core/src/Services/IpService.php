<?php

namespace SaiAshirwadInformatia\Core\Services;

use Illuminate\Support\Facades\Http;
use SaiAshirwadInformatia\Core\Models\IpAddress;

class IpService
{
    public static function resolve(): IpAddress|\App\Models\IpAddress
    {
        $ip = request()->ip();

        $ipAddressModelClass = config('core.models.ip_address');

        $ipaddress = $ipAddressModelClass::firstWhere('ip', $ip);
        if ($ipaddress) {
            return $ipaddress;
        }

        $data = Http::get('https://ipinfo.io/' . $ip . '?token=' . config('sai.ip_info_token'))
            ->json();

        $loc = explode(',', $data['loc'] ?? '');

        return $ipAddressModelClass::create([
            'ip' => $ip,
            'latitude' => $loc[0] ?? '',
            'longitude' => $loc[1] ?? '',
            'postal_code' => $data['postal'] ?? '',
            'city' => $data['city'] ?? '',
            'region' => $data['region'] ?? '',
            'country' => $data['country'] ?? '',
        ]);
    }
}
