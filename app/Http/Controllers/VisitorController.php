<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Visitor;
use App\Helpers\Helpers;
use Illuminate\Http\Request;
use App\Models\LandingPageVisitor;
use Illuminate\Support\Facades\Auth;

class VisitorController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return ($user->account != 'Admin') ? view('pages.not-authorised') : view('pages.admin-visitors');

    }

    public function get(Request $request)
    {
        $data = $request->all();

        $type = $data['status'];

        $visitorsFormated = [];

        $humans = Visitor::where('human','1');

        $bots = Visitor::where('agent', 'like', '%google%')
                        ->orWhere('agent', 'like', '%bing%')
                        ->orWhere('agent', 'like', '%facebook%')
                        ->orWhere('agent', 'like', '%yahoo%')
                        ->orWhere('agent', 'like', '%panscient%')
                        ->orWhere('agent', 'like', '%crawl%')
                        ->orWhere('agent', 'like', '%slurp%')
                        ->orWhere('agent', 'like', '%yandex%')
                        ->orWhere('agent', 'like', '%dataminr%')
                        ->orWhere('agent', 'like', '%curl%')
                        ->orWhere('agent', 'like', '%headless%')
                        ->orWhere('agent', 'like', '%petalsearch%')
                        ->orWhere('agent', 'like', '%semrush%')
                        ->orWhere('agent', 'like', '%ahrefs%')
                        ->orWhere('agent', 'like', '%bot%');

        $other = Visitor::where('agent', 'not like', '%google%')
                        ->where('agent', 'not like', '%bing%')
                        ->where('agent', 'not like', '%facebook%')
                        ->where('agent', 'not like', '%yahoo%')
                        ->where('agent', 'not like', '%panscient%')
                        ->where('agent', 'not like', '%crawl%')
                        ->where('agent', 'not like', '%slurp%')
                        ->where('agent', 'not like', '%yandex%')
                        ->where('agent', 'not like', '%dataminr%')
                        ->where('agent', 'not like', '%curl%')
                        ->where('agent', 'not like', '%headless%')
                        ->where('agent', 'not like', '%petalsearch%')
                        ->where('agent', 'not like', '%semrush%')
                        ->where('agent', 'not like', '%ahrefs%')
                        ->where('agent', 'not like', '%bot%')
                        ->where('country','!=','South Africa')
                        ->where('country','!=','Zimbabwe');

        $ZA = Visitor::where('agent', 'not like', '%google%')
                     ->where('agent', 'not like', '%bing%')
                     ->where('agent', 'not like', '%facebook%')
                     ->where('agent', 'not like', '%yahoo%')
                     ->where('agent', 'not like', '%panscient%')
                     ->where('agent', 'not like', '%crawl%')
                     ->where('agent', 'not like', '%slurp%')
                     ->where('agent', 'not like', '%yandex%')
                     ->where('agent', 'not like', '%dataminr%')
                     ->where('agent', 'not like', '%curl%')
                     ->where('agent', 'not like', '%headless%')
                     ->where('agent', 'not like', '%petalsearch%')
                     ->where('agent', 'not like', '%semrush%')
                     ->where('agent', 'not like', '%ahrefs%')
                     ->where('agent', 'not like', '%bot%')
                     ->where('country', 'South Africa');

        $ZW = Visitor::where('agent', 'not like', '%google%')
                     ->where('agent', 'not like', '%bing%')
                     ->where('agent', 'not like', '%facebook%')
                     ->where('agent', 'not like', '%yahoo%')
                     ->where('agent', 'not like', '%panscient%')
                     ->where('agent', 'not like', '%crawl%')
                     ->where('agent', 'not like', '%slurp%')
                     ->where('agent', 'not like', '%yandex%')
                     ->where('agent', 'not like', '%dataminr%')
                     ->where('agent', 'not like', '%curl%')
                     ->where('agent', 'not like', '%headless%')
                     ->where('agent', 'not like', '%petalsearch%')
                     ->where('agent', 'not like', '%semrush%')
                     ->where('agent', 'not like', '%ahrefs%')
                     ->where('agent', 'not like', '%bot%')
                     ->where('country','=','Zimbabwe');

        /*
        1 - Human
        2 - Bot
        3 - US
        4 - UK
        5 - CA
        6 - ZA
        7 - KE
        8 - ZW
        9 - Other
        */

        switch($type) {
            case 1: $visitors = $humans; break;
            case 2: $visitors = $ZA; break;
            case 3: $visitors = $ZW; break;
            case 4: $visitors = $bots; break;
            case 5: $visitors = $other; break;
        }

        $visitors = $visitors->orderBy('id', 'desc')->take(100);
        
        $visitors = $visitors->get();

        foreach ($visitors as $visitor) {

            $visitor->agent_logo = Helpers::getAgentLogo($visitor->agent);
            $visitor->source_logo = Helpers::getSourceLogo($visitor->source);

            // set page
            $page = str_replace('https://', '', $visitor->url);
            $page = str_replace('supalytic.com', ' ', $page);
            $page = str_replace('%20', ' ', $page);
            $page = str_replace('-', ' ', $page);

            // if page contains & explode by & and get first part
            if (strpos($page, '&') !== false) {
                $page = explode('&', $page);
                $page = $page[0]; 
            }

            if (strpos($page, '/') !== false) {
                            $page = explode('/', $page);
                            $page = end($page); }

            $page = ucwords(trim($page));

            if ($page == '') $page = 'Home';
            
            // set country flag
            $country_flag = strtolower(str_replace(' ', '-', $visitor->country)) . '.svg';

            $row = [
                'id' => $visitor->id,
                'ip' => $visitor->ip,
                'source' => $visitor->source,
                'email' => $visitor->email,
                'page' => $page,
                'url' => $visitor->url,
                'country' => $visitor->country,
                'city' => $visitor->city,
                'country_flag' => $country_flag,
                'agent' => $visitor->agent,
                'agent_logo' => $visitor->agent_logo,
                'source_logo' => $visitor->source_logo,
                'created_at' => $visitor->created_at,
            ];

            array_push($visitorsFormated, $row);

            }

        return $visitorsFormated;
    }

    public function save(Request $request)
    {
        $data = $request->all();

        $agent   = $data['agent'];
        $ip      = $data['ip'];
        $human   = $data['human'];
        $url     = $data['url'];
        $isBot   = Helpers::isBot($agent);

        if ($isBot) {
            $country = 'Bot';
            $city    = 'Bot';
        } else {
            $ipinfo  = Helpers::getIpInfo($ip);
            $code    = $ipinfo->code ?? null;
            $country = Helpers::getCountryByCode($code);
            $city    = (isset($ipinfo->city)) ? $ipinfo->city : 'Unknown';
        }

        // get last visitor with this agent, ip, url, country and city
        $previous = Visitor::where('agent', $agent)
            ->where('ip', $ip)
            ->where('url', $url)
            ->where('country', $country)
            ->where('city', $city)
            ->orderBy('id', 'desc')
            ->first();

        // don't save if country is unknown
        if ($country !='Unknown' && $ip != '127.0.0.1') {

            // block if last visit for this user is less than 2 seconds ago
            if ($previous) {

                $last_insert = $previous->created_at;
                $now = Carbon::now();
                $diff_in_seconds = $last_insert->diffInSeconds($now);

                if ($diff_in_seconds < 3) {

                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Too many requests',
                        'seconds' => $diff_in_seconds
                    ]);

                } else return $this->saveVisitor($agent, $ip, $url, $country, $city, $human);

            } else return $this->saveVisitor($agent, $ip, $url, $country, $city, $human);

        } else return response()->json([
            'status'  => 'blocked',
            'country' => $country,
            'agent'   => $agent,
            'ip'      => $ip,
            'url'     => $url,
        ]);

    }

    protected function saveVisitor($agent, $ip, $url, $country, $city, $human)
    {
        // get params from url
        $queryString = parse_url($url, PHP_URL_QUERY);
        parse_str($queryString, $params);
        $source = isset($params['source']) ? $params['source'] : '';
        $email  = isset($params['email']) ? $params['email'] : '';

        // Parse the URL to get the scheme, host, and path
        $parsedUrl = parse_url($url);
        $scheme = (isset($parsedUrl['scheme'])) ? $parsedUrl['scheme'] : 'http';
        $host   = (isset($parsedUrl['host'])) ? $parsedUrl['host'] : '';
        $path   = (isset($parsedUrl['path'])) ? $parsedUrl['path'] : '';

        // Construct the URL without the query parameters
        $newUrl = $scheme . '://' . $host . $path;

        // $blocked_cities = ['Germiston','Johannesburg'];

        // if (in_array($city, $blocked_cities)) {
        //     return response()->json([
        //     'status'  => 'error',
        //     'ip'      => $ip,
        //     'source'  => $source,
        //     'email'   => $email,
        //     'url'     => $newUrl,
        //     'city'    => 'Germiston',
        //     'country' => 'South Africa',
        //     'message' => 'Excluded from tracking'
        //     ]);
        // }

        $visitor = new Visitor;
        $visitor->agent = $agent;
        $visitor->ip = $ip;
        $visitor->human = $human;
        $visitor->source = $source;
        $visitor->email = $email;
        $visitor->url = $newUrl;
        $visitor->country = $country;
        $visitor->city = $city;
        $visitor->save();

        $isBot = Helpers::isBot($agent);

        $channel = 'visitors';

        $broadcasts = [
            ['channel' => $channel, 'data' => $visitor, 'event' => 'NewVisitor']
        ];

        // VisitorJob::dispatch($broadcasts);

        return response()->json([
            'status'  => 'success',
            'channel' => $channel,
            'data'    => $visitor
        ]);

    }

    public function newLandingPageVisitor($agent, $ip, $source, $url, $country, $city, $lp_id)
    {
        $lpVisitor = new LandingPageVisitor;
        $lpVisitor->landing_page_id = $lp_id;
        $lpVisitor->agent = $agent;
        $lpVisitor->ip = $ip;
        $lpVisitor->source = $source;
        $lpVisitor->url = $url;
        $lpVisitor->country = $country;
        $lpVisitor->city = $city;
        $lpVisitor->save();
    
        $broadcasts = [
            ['channel' => 'lp_visitors_'.$lp_id, 'data' => $lpVisitor, 'event' => 'NewLandingPageVisitor']
        ];
    
        // BroadcastJob::dispatch($broadcasts);
    }
}
