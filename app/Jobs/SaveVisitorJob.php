<?php

namespace App\Jobs;

use Exception;
use App\Models\Site;
use App\Helpers\Helpers;
use App\Jobs\VisitorJob;
use App\Models\SiteVisitor;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SaveVisitorJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function handle()
    {
        try {

            $site_id  = $this->request['site_id'] ?? null;
            $title    = $this->request['title'] ?? null;
            $url      = $this->request['url'] ?? null;
            $url      = strtolower($url);
            $agent    = $this->request['agent'] ?? null;
            $ip       = $this->request['ip'] ?? null;
            $referrer = $this->request['referrer'] ?? null;
            $isBot    = Helpers::isBot($agent);

            if (empty($site_id)) {
                return $this->showError('Site ID is required');
            }

            if (empty($url)) {
                return $this->showError('URL is required');
            }

            if (empty($agent)) {
                return $this->showError('Browser agent is required');
            }

            if (empty($ip)) {
                return $this->showError('IP address is required');
            }

            if (empty($title)) {
                return $this->showError('Page title is required');
            }

            $site = Site::find($site_id);

            // check if site exists
            if (!$site) {
                return $this->showError('Site not found');
            }

            // get user ID and site domain
            $user_id = $site->user_id;
            $domain = $site->name;

            // check if url contains site domain
            if (strpos($url, $domain) === false) {
                return $this->showError('URL does not match site domain');
            }

            // get country and city
            if ($isBot) {
                $code    = null;
                $country = 'Bot';
                $city    = 'Bot';
            } else {
                $ipinfo  = Helpers::getIpInfo($ip);
                $code    = $ipinfo->code ?? null;
                $country = Helpers::getCountryByCode($code);
                $city    = $ipinfo->city ?? 'Unknown';
            }

            // skip country
            if ($site_id == 1 && $country == 'Zimbabwe') {
                return $this->showError('Visitor from '.$country.' skipped');
            }

            $data = [
                'site_id' => $site_id,
                'ip' => $ip,
                'url' => $url,
                'agent' => $agent,
                'title' => $title,
                'country' => $country,
                'country_code' => strtolower($code),
                'city' => $city,
                'isbot' => $isBot,
                'referrer' => $referrer,
            ];

            // set tracking code to installed if this is the first visitor
            $check = SiteVisitor::where('site_id', $site_id)->count();
            if ($check === 0) {
                Site::where('id', $site_id)->update(['code' => 'Installed']);
            }

            // save visitor
            SiteVisitor::firstOrCreate($data);

            $broadcasts = [
                ['channel' => 'site_' . $site_id, 'data' => $data, 'event' => 'SiteVisitor'],
                ['channel' => 'user_' . $user_id, 'data' => $data, 'event' => 'SiteVisitor'],
            ];

            VisitorJob::dispatch($broadcasts);
            
        } catch (Exception $e) {
            return $this->showError($e->getMessage());
        }
    }

    protected function showError($message)
    {
        echo $message . PHP_EOL;
    }
}
