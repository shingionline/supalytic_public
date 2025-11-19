<?php

namespace App\Console\Commands;

use App\Helpers\Helpers;
use App\Jobs\VisitorJob;
use App\Models\SiteVisitor;
use Illuminate\Console\Command;

class FixCountry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'country';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix unknown countries';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $visitors = SiteVisitor::where('country', 'Unknown')
                               ->orWhere('city', 'Unknown')
                               ->get();

        foreach ($visitors as $visitor) {

            $ip = $visitor->ip;
            $site_id = $visitor->site_id;
            $ipinfo  = Helpers::getIpInfo($ip);
            // $this->info("IP Info: " . json_encode($ipinfo));
            $code    = $ipinfo->code ?? null;
            $country = Helpers::getCountryByCode($code);
            $city    = (isset($ipinfo->city)) ? $ipinfo->city : 'Unknown';

            $visitor->country = $country;
            $visitor->city = $city;
            $visitor->country_code = strtolower($code);
            $visitor->save();

            $broadcasts = [
                ['channel' => 'site_' . $site_id, 'data' => $visitor, 'event' => 'SiteVisitor'],
            ];

            VisitorJob::dispatch($broadcasts);
            
            $this->info("Visitor ID: {$visitor->id}, IP: {$ip}, Country: {$country}, City: {$city}");
        }
    }
}
