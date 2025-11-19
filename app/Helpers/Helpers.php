<?php

namespace App\Helpers;

use stdClass;
use Exception;
use GuzzleHttp\Client;
use Westsworld\TimeAgo;
use Nette\Utils\DateTime;
use App\Jobs\BroadcastJob;
use App\Models\EmailClick;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Helpers
{
    const mobile = 'fa-solid fa-mobile';
    const desktop = 'fa-solid fa-desktop';
    const email = 'fa-solid fa-envelope';
    const bot = 'fa-solid fa-robot';
    const firefox = 'fa-brands fa-firefox';
    const chrome = 'fa-brands fa-chrome';
    const safari = 'fa-brands fa-safari';
    const opera = 'fa-brands fa-opera';
    const edge = 'fa-brands fa-edge';
    const facebook = 'fa-brands fa-facebook';
    const google = 'fa-brands fa-google';
    const youtube = 'fa-brands fa-youtube';
    const twitter = 'fa-brands fa-twitter';
    const instagram = 'fa-brands fa-instagram';
    const linkedin = 'fa-brands fa-linkedin';
    const pinterest = 'fa-brands fa-pinterest';
    const tiktok = 'fa-brands fa-tiktok';
    const microsoft = 'fa-brands fa-microsoft';
    const apple = 'fa-brands fa-apple';
    const advert = 'fa-sharp fa-solid fa-rectangle-ad';
    const petalsearch = 'fa-sharp fa-solid fa-leaf';
    const semrush = 'fa-solid fa-plane';
    const ahrefs = 'fa-sharp fa-solid fa-ethernet';

    public static function endsWith($haystack, $needle)
    {
        $length = strlen($needle);
        if ($length === 0) {
            return false;
        }
        return substr($haystack, -$length) === $needle;
    }

    public static function getBenefits()
    {
        $benefits = [
            ['icon' => 'fas fa-bolt', 'name' => 'Easy Installation', 'description' => 'Get up and running in minutes with a simple script tag — no complex setup required.'],
            ['icon' => 'fas fa-search', 'name' => 'Real-Time Visibility', 'description' => 'See the page visited, IP address, browser, country, and city of every visitor in real-time.'],
            ['icon' => 'fas fa-robot', 'name' => 'Bot Detection', 'description' => 'Instantly detect and filter out bots, scrapers, and web crawlers from your analytics.'],
            ['icon' => 'fas fa-chart-line', 'name' => 'Reliable Data', 'description' => 'Make better decisions based on clean and accurate visitor information.'],
        ];

        return collect($benefits)->map(fn($item) => (object) $item);
    }

    public static function getQuestions()
    {
        $questions = [
            ['id' => 1, 'question' => 'What is Supalytic?', 'answer' => 'Supalytic is a real-time web analytics platform. It separates humans from bots and shows each visitor\'s IP address, traffic source, device, country, city, and pages visited in a clean, simple dashboard.'],
            ['id' => 2, 'question' => 'How is Supalytic different from Google Analytics?', 'answer' => 'Google Analytics shows overall visitor numbers. It doesn\'t show you the IP address and browser of each visitor so you can\'t tell if visitors are human or bots.'],
            ['id' => 3, 'question' => 'How do I install Supalytic?', 'answer' => 'You can either use the WordPress plugin or paste a small script in your website footer.'],
            ['id' => 4, 'question' => 'Will this slow down my site?', 'answer' => 'No. The tracking code is less than 2kb and loads asynchronously so won\'t affect your site speed.'],
            ['id' => 5, 'question' => 'Do I have to remove Google Analytics?', 'answer' => 'No, you can run both tools side by side to get as much information as possible about your website visitors.'],
            ['id' => 6, 'question' => 'Can I try Supalytic before paying?', 'answer' => 'Yes, we offer a 30 day free trial with no credit card required.'],
            ['id' => 7, 'question' => 'I have another question, how do I get in touch?', 'answer' => 'Please send an email to <b>email@example.com</b> and we\'ll be happy to help.'],
        ];
        return collect($questions)->map(fn($item) => (object) $item);
    }

    public static function allowedCountries()
    {
        return [
            "Algeria",
            "Angola",
            "Benin",
            "Botswana",
            "Burkina Faso",
            "Burundi",
            "Cabo Verde",
            "Cameroon",
            "Central African Republic",
            "Chad",
            "Comoros",
            "Congo",
            "Democratic Republic of the Congo",
            "Democratic Republic of Congo",
            "Djibouti",
            "Egypt",
            "Equatorial Guinea",
            "Eritrea",
            "Eswatini",
            "Ethiopia",
            "Gabon",
            "Gambia",
            "Ghana",
            "Guinea",
            "Guinea-Bissau",
            "Ivory Coast",
            "Kenya",
            "Lesotho",
            "Liberia",
            "Libya",
            "Madagascar",
            "Malawi",
            "Mali",
            "Mauritania",
            "Mauritius",
            "Morocco",
            "Mozambique",
            "Namibia",
            "Niger",
            "Nigeria",
            "Rwanda",
            "Sao Tome and Principe",
            "Senegal",
            "Seychelles",
            "Sierra Leone",
            "Somalia",
            "South Africa",
            "South Sudan",
            "Sudan",
            "Swaziland",
            "Tanzania",
            "Togo",
            "Tunisia",
            "Uganda",
            "Zambia",
            "Zimbabwe"
        ];
    }

    public static function isApp()
    {
        $agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        return (strpos($agent, 'Supalytic App') !== false) ? true : false;
    }

    public static function checkImageExists($url)
    {
        $client = new Client();

        try {
            $response = $client->head($url);

            return ($response->getStatusCode() === 200) ? true : false;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function getCountryByCode($code)
    {

        $file_path = 'files/countries.json';

        $file = Storage::get($file_path);

        $countries = json_decode($file, true);

        foreach ($countries as $country) {
            if ($country['code'] === strtoupper($code)) {
                return $country['country'];
            }
        }

        return 'Unknown';
    }

    public static function getCountryCode($countryName)
    {
        static $map = null;

        if ($map === null) {
            $file_path = 'files/countries.json';
            $file = Storage::get($file_path);
            $countries = json_decode($file, true);

            $map = [];
            foreach ($countries as $c) {
                // Use lowercase for both key (country) and value (ISO)
                $map[strtolower($c['country'])] = strtolower($c['code']);
            }
        }

        return $map[strtolower(trim($countryName))] ?? null;
    }

    public static function createSlug($text)
    {
        $text = trim($text);

        // Convert to string, normalize, and remove diacritics
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);

        // Convert to lowercase and trim whitespace
        $text = strtolower(trim($text));

        // Replace '&' with '-and-'
        $text = str_replace('&', '-and-', $text);

        // Replace any non-word characters, spaces, or dashes with a single dash
        $text = preg_replace('/[\s\W-]+/', '-', $text);

        // replace % with 'percent'
        $text = str_replace('%', 'percent', $text);

        // Return the final slug
        return $text;
    }

    public static function emailClick($request)
    {
        $logged = Auth::check();

        $email = $request->email ?? null;

        $agent   = Helpers::getAgent();
        $ip      = Helpers::getIpAddress();
        $ipinfo  = Helpers::getIpInfo($ip);
        $country = (isset($ipinfo->country)) ? $ipinfo->country : 'Unknown';
        $city    = (isset($ipinfo->city)) ? $ipinfo->city : 'Unknown';

        if (!$logged && $email) {

            EmailClick::firstOrCreate([
                'email' => $email,
                'ip' => $ip,
                'city' => $city,
                'country' => $country,
                'agent' => $agent
            ]);

            $broadcasts = [
                ['channel' => 'contacts', 'event' => 'UpdateClicks']
            ];

            BroadcastJob::dispatch($broadcasts);
        }
    }

    public static function getActiveCountries()
    {
        $countries = [
            'United States',
            'United Kingdom',
            'Canada',
            'Kenya',
            'South Africa'
        ];

        return response()->json($countries);
    }

    public static function dateDifference($date1)
    {
        $date1 = new DateTime($date1);
        $today = date('Y-m-d');
        $date2 = new DateTime($today);
        $diff = $date1->diff($date2);

        $years = $diff->y;
        $months = $diff->m;
        $days = $diff->d;

        if ($years > 0 && $years == 1) {
            return $years . ' year';
        } else if ($years > 0) {
            return $years . ' years';
        } else if ($months > 0 && $months == 1) {
            return $months . ' month';
        } else if ($months > 0) {
            return $months . ' months';
        } else if ($days > 0 && $days == 1) {
            return $days . ' day';
        } else if ($days > 0) {
            return $days . ' days';
        } else {
            return 0;
        }
    }

    public static function verifyEmail($email)
    {
        $domain = explode('@', $email);
        $domain = $domain[1];

        $records = (getmxrr($domain, $mxRecords, $mxPriorities)) ? true : false;

        return $records ? true : false;
    }

    protected function verifyMX($domain)
    {
        $records = (getmxrr($domain, $mxRecords, $mxPriorities)) ? true : false;
        return $records ? $mxRecords : null;
    }

    protected function verifySSL($domain)
    {
        try {

            $client = new Client(['timeout' => 10]);

            $url = 'https://' . $domain;

            $response = $client->request('GET', $url);

            return ($response->getStatusCode() == 200) ? true : false;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function getAgent()
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    }

    public static function emailButton($url, $text)
    {
        return '<p style="margin:2rem 0;">
        <a href="' . $url . '" target="_blank" 
        style="
        color: #fff;
        background-color: #000;
        border-color: #000;
        box-shadow: none;
        border-radius: 5px !important;
        padding: 0.6rem 1.6rem;
        font-size:1rem;
        font-weight: 400;
        text-decoration: none;
        ">' . $text . '</a></p>';
    }

    public static function formatUnit($string)
    {
        if (empty($string)) return null;
        $newString = str_ireplace('unit', '', $string);
        $newString = str_ireplace('Unit', '', $string);
        $newString = str_ireplace('UNIT', '', $string);
        return 'Unit ' . trim($newString);
    }

    public static function formatCurrency($value)
    {
        return 'R ' . number_format($value, 2, '.', ' ');
    }

    public static function makeSlug($string)
    {
        $string = strtolower($string);
        $string = str_replace(' & ', ' and ', $string);
        $string = str_replace(' ', '-', $string);
        $string = str_replace('?', '', $string);
        return $string;
    }

    public static function daysBetween($start, $end)
    {
        $start = strtotime($start);
        $end = strtotime($end);
        $days = ($end - $start) / 86400;
        return $days;
    }

    public static function getCountry()
    {
        $ip = Helpers::getIpAddress();
        $ipinfo  = Helpers::getIpInfo($ip);
        return isset($ipinfo->country) ? $ipinfo->country : 'Unknown';
    }

    public static function formatCountry($country)
    {
        if ($country == 'United States') $country = 'US';
        if ($country == 'United Kingdom') $country = 'UK';
        return $country;
    }

    public static function getTimeAgo($date)
    {
        // format date as 5 minutes ago format
        // $timeAgo = new TimeAgo();
        // return $timeAgo->inWords(new DateTime($date));

        // format date as 23 January 2019 format
        $date = new DateTime($date);
        return $date->format('j F Y');
    }

    public static function formatPrice($price)
    {
        return number_format($price, 2, '.', ' ');
    }

    public static function getPercent($number, $percent)
    {
        return ($percent / 100) * $number;
    }

    public static function getIpInfo($ip)
    {
        $responseData = [];

        $urls = [
            // 'https://ipinfo.io/' . $ip . '/json',
            'http://ip-api.com/json/' . $ip
        ];

        $result = null;

        foreach ($urls as $url) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $result = curl_exec($ch);
            curl_close($ch);

            // check if result has ip key
            if (isset(json_decode($result)->ip)) break;

            // check if result has countryCode and country key
            if (isset(json_decode($result)->countryCode) && isset(json_decode($result)->country)) {
                $result = json_encode([
                    'ip'   => $ip,
                    'country' => json_decode($result)->countryCode,
                    'city' => json_decode($result)->city
                ]);
                break;
            }
        }

        $responseData = new stdClass();
        $responseData->ip = json_decode($result)->ip ?? null;
        $responseData->code = json_decode($result)->country ?? null;
        $responseData->city = json_decode($result)->city ?? null;
        $responseData->url = $url;

        return $responseData;
    }

    public static function getIpAddress()
    {
        if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
            $ip = $_SERVER["HTTP_CF_CONNECTING_IP"];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? 0;
        }
        return $ip;
    }

    public static function getCurrentUrl()
    {
        $url = ($_SERVER['REQUEST_URI'] == '/') ? config('app.url') : config('app.url') . $_SERVER['REQUEST_URI'];
        return $url;
    }

    public static function getAgentLogo($agent)
    {
        $isBot = self::isBot($agent);

        if (preg_match('/google/i', $agent) and preg_match('/bot/i', $agent)) {
            $agent_logo = self::google;
        } else if (preg_match('/bingbot/i', $agent)) {
            $agent_logo = self::microsoft;
        } else if (preg_match('/applebot/i', $agent)) {
            $agent_logo = self::apple;
        } else if (preg_match('/petalsearch/i', $agent)) {
            $agent_logo = self::petalsearch;
        } else if (preg_match('/facebookexternalhit/i', $agent)) {
            $agent_logo = self::facebook;
        } else if (preg_match('/twitterbot/i', $agent)) {
            $agent_logo = self::twitter;
        } else if (preg_match('/semrush/i', $agent)) {
            $agent_logo = self::semrush;
        } else if (preg_match('/ahrefs/i', $agent)) {
            $agent_logo = self::ahrefs;
        } else if (preg_match('/mobile/i', $agent)) {
            $agent_logo = self::mobile;
        } else if (preg_match('/Edg/', $agent)) {
            $agent_logo = self::edge;
        } else if (preg_match('/safari/i', $agent)) {
            $agent_logo = self::safari;
        } else if (preg_match('/opera/i', $agent)) {
            $agent_logo = self::opera;
        } else if (preg_match('/firefox/i', $agent)) {
            $agent_logo = self::firefox;
        } else if (preg_match('/chrome/i', $agent)) {
            $agent_logo = self::chrome;
        } else if ($isBot) $agent_logo = self::bot;
        else {
            $agent_logo = self::desktop;
        }

        return $agent_logo;
    }

    public static function getSourceLogo($source)
    {
        // set source logo
        if (preg_match('/youtube/i', $source)) {
            $source_logo = self::youtube;
        } else if (preg_match('/email/i', $source)) {
            $source_logo = self::email;
        } else if (preg_match('/twitter/i', $source)) {
            $source_logo = self::twitter;
        } else if (preg_match('/instagram/i', $source)) {
            $source_logo = self::instagram;
        } else if (preg_match('/linkedin/i', $source)) {
            $source_logo = self::linkedin;
        } else if (preg_match('/pinterest/i', $source)) {
            $source_logo = self::pinterest;
        } else if (preg_match('/tiktok/i', $source)) {
            $source_logo = self::tiktok;
        } else if (preg_match('/facebook_ads/i', $source)) {
            $source_logo = self::advert;
        } else if (preg_match('/facebook/i', $source)) {
            $source_logo = self::facebook;
        } else if (preg_match('/google_ads/i', $source)) {
            $source_logo = self::advert;
        } else if (preg_match('/google_display/i', $source)) {
            $source_logo = self::advert;
        } else {
            $source_logo = '';
        }

        return $source_logo;
    }

    public static function isMobile($agent)
    {
        if (preg_match('/mobile/i', $agent)) return true;
        else return false;
    }

    public static function isBot($agent)
    {
        if (
            preg_match('/google/i', $agent) ||
            preg_match('/bing/i', $agent) ||
            preg_match('/facebook/i', $agent) ||
            preg_match('/yahoo/i', $agent) ||
            preg_match('/panscient/i', $agent) ||
            preg_match('/crawl/i', $agent) ||
            preg_match('/slurp/i', $agent) ||
            preg_match('/yandex/i', $agent) ||
            preg_match('/dataminr/i', $agent) ||
            preg_match('/curl/i', $agent) ||
            preg_match('/headless/i', $agent) ||
            preg_match('/petalsearch/i', $agent) ||
            preg_match('/semrush/i', $agent) ||
            preg_match('/ahrefs/i', $agent) ||
            preg_match('/bot/i', $agent)
        ) return true;
        else return false;
    }

    public static function mailerliteApiToken()
    {
        return env('MAILERLITE_API_TOKEN');
    }
}
