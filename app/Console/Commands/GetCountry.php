<?php

namespace App\Console\Commands;

use App\Helpers\Helpers;
use Illuminate\Console\Command;

class GetCountry extends Command
{
    protected $signature = 'get:country';
    protected $description = 'Get country from IP address';

    public function handle()
    {
        $ip_addresses = [
            '2001:44c8:44dc:22b8:b127:4e24:c147:6556', // thailand
            '102.248.10.76', // south africa
            '197.221.254.101', // zimbabwe
            '196.2.67.50', // zimbabwe
            '95.216.199.177', // finland
            '41.170.52.26', // mauritius
            '105.174.37.110', //angola
            '197.218.69.9', //mozambique
            '185.192.174.181', // germany
            '2001:4860:7:62c::ff', // south africa
            '41.4.24.177', // south africa
            '192.143.28.187', // south africa
            '105.224.243.176', // south africa
            '102.212.99.184', // south africa
            '41.193.34.64', // south africa
            '2001:4860:7:62c::fd', // south africa
            '2001:4860:7:22c::fa', // south africa
            '2001:4860:7:22c::fe', // south africa
            '102.219.50.5', // south africa
        ];

        foreach($ip_addresses as $ip) {
            $ipinfo  = Helpers::getIpInfo($ip);
            $code    = $ipinfo->code ?? null;
            $country = Helpers::getCountryByCode($code);
            $city    = (isset($ipinfo->city)) ? $ipinfo->city : 'Unknown';

            $this->info('IP: ' . $ip . ' - Country: ' . $country . ' - City: ' . $city);
        }
    }
}
