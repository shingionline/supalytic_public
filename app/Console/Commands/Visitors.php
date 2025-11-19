<?php

namespace App\Console\Commands;

use App\Helpers\Helpers;
use App\Jobs\VisitorJob;
use App\Models\SiteVisitor;
use Faker\Factory as Faker;
use Illuminate\Console\Command;

class Visitors extends Command
{
    protected $signature = 'visitors {limit?} {siteId?}';

    protected $description = 'Generate fake visitors for a site';

    public function handle()
    {
        $user_id = 1;
        $site_id = $this->argument('siteId') ?? 4;
        $max_visitors = $this->argument('limit') ?? 1;

        $faker = Faker::create();

        // Some fixed URLs
        $pages = [
            '/',
            '/about-us',
            '/contact',
            '/blog',
            '/blog/laravel-seeder-tutorial',
            '/blog/php-tips',
            '/pricing',
            '/docs/getting-started',
        ];

        // Common referrers
        $referrers = [
            'https://google.com',
            'https://facebook.com',
            'https://twitter.com',
            'https://linkedin.com',
            'https://github.com',
            'https://youtube.com',
            'https://instagram.com',
            'https://pinterest.com',
            'https://reddit.com',
            'https://whatsapp.com',
            'https://tiktok.com',
            'https://quora.com',
            'https://medium.com',
            'https://stackoverflow.com',
            'https://wordpress.com',
            'https://bbc.com',
            'https://cnn.com',
            'https://nytimes.com',
            'https://bloomberg.com',
            'https://yahoo.com',
            'https://bing.com',
            'https://duckduckgo.com',
            'https://baidu.com',
            'https://yandex.com',
            'https://dribbble.com',
            null,
        ];

        // Countries with capitals
        $countries = [
            ['South Africa' => 'Pretoria'],
            ['United Kingdom' => 'London'],
            ['United States' => 'Washington, D.C.'],
            ['Canada' => 'Ottawa'],
            ['Germany' => 'Berlin'],
            ['France' => 'Paris'],
            ['Italy' => 'Rome'],
            ['Spain' => 'Madrid'],
            ['Portugal' => 'Lisbon'],
            ['Netherlands' => 'Amsterdam'],
            ['Belgium' => 'Brussels'],
            ['Sweden' => 'Stockholm'],
            ['Norway' => 'Oslo'],
            ['Denmark' => 'Copenhagen'],
            ['Finland' => 'Helsinki'],
            ['Switzerland' => 'Bern'],
            ['Austria' => 'Vienna'],
            ['Poland' => 'Warsaw'],
            ['Czech Republic' => 'Prague'],
            ['Hungary' => 'Budapest'],
            ['Greece' => 'Athens'],
            ['Turkey' => 'Ankara'],
            ['Russia' => 'Moscow'],
            ['China' => 'Beijing'],
            ['Japan' => 'Tokyo'],
            ['South Korea' => 'Seoul'],
            ['India' => 'New Delhi'],
            ['Pakistan' => 'Islamabad'],
            ['Australia' => 'Canberra'],
            ['New Zealand' => 'Wellington'],
            ['Mexico' => 'Mexico City'],
            ['Brazil' => 'Brasília'],
            ['Argentina' => 'Buenos Aires'],
            ['Chile' => 'Santiago'],
            ['Colombia' => 'Bogotá'],
            ['Nigeria' => 'Abuja'],
            ['Egypt' => 'Cairo'],
            ['Kenya' => 'Nairobi'],
            ['Ethiopia' => 'Addis Ababa'],
            ['Saudi Arabia' => 'Riyadh'],
            ['United Arab Emirates' => 'Abu Dhabi'],
            ['Qatar' => 'Doha'],
            ['Israel' => 'Jerusalem'],
            ['Iran' => 'Tehran'],
            ['Thailand' => 'Bangkok'],
            ['Vietnam' => 'Hanoi'],
            ['Indonesia' => 'Jakarta'],
            ['Philippines' => 'Manila'],
            ['Malaysia' => 'Kuala Lumpur'],
            ['Singapore' => 'Singapore'],
        ];

        // generate some random agents (20% bots, 80% real browsers)
        $agents = [
            // Real browsers
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/90.0.4430.93 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0.3 Safari/605.15',
            'Mozilla/5.0 (X11; Ubuntu; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/88.0.4324.96 Safari/537.36',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 14_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (Linux; Android 10; SM-G975F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/88.0.4324.93 Mobile Safari/537.36',
            'Mozilla/5.0 (iPad; CPU OS 14_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:86.0) Gecko/20100101 Firefox/86.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 11_2_3) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/89.0.4389.114 Safari/537.36',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/88.0.4324.96 Safari/537.36',
            'Mozilla/5.0 (Linux; Android 11; Pixel 5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/90.0.4430.91 Mobile Safari/537.36',
            // Bots
            'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
            'Mozilla/5.0 (compatible; Bingbot/2.0; +http://www.bing.com/bingbot.htm)',
        ];

        $this->info("Generating $max_visitors visitors for site $site_id...");

        for ($i = 1; $i <= $max_visitors; $i++) {
            $path = $faker->boolean(40) ? '/' : $faker->randomElement($pages);

            // choose country and city
            $countryData = $faker->randomElement($countries);
            $country = array_key_first($countryData);
            $city = $countryData[$country];

            // choose date
            $days_this_month = (int) date('j');
            $days_to_go_back = floor($days_this_month / 2);
            $start_of_this_month = date('Y-m-01');
            $start_date = date('Y-m-d', strtotime("-$days_to_go_back days", strtotime($start_of_this_month)));

            // decide if today
            $chooseToday = $faker->boolean(50);
            $created_at = ($chooseToday) ? now() : $faker->dateTimeBetween($start_date, 'now');

            $yesterday = now()->subDay();   // just for tests

            // $created_at = $yesterday;

            // choose agent
            $agent = $faker->randomElement($agents);
            $isBot = Helpers::isBot($agent) ? 1 : 0;

            $data = [
                'site_id'  => $site_id,
                'referrer' => $faker->randomElement($referrers),
                'ip'       => $faker->ipv4,
                'title'    => rtrim($faker->sentence(3), '.'),
                'url'      => 'https://codefixer.dev' . $path,
                'country'  => $country,
                'country_code' => Helpers::getCountryCode($country),
                'city'     => $city,
                'agent'    => $agent,
                'isbot'    => $isBot,
                'created_at' => $created_at,
                'updated_at' => $created_at,
            ];

            SiteVisitor::create($data);

            $broadcasts = [
                ['channel' => 'site_' . $site_id, 'data' => $data, 'event' => 'SiteVisitor'],
                ['channel' => 'user_' . $user_id, 'data' => $data, 'event' => 'SiteVisitor'],
            ];

            VisitorJob::dispatch($broadcasts);

            $this->line("Visitor #$i created for {$data['country']} - {$data['city']}");

            sleep(rand(1, 5));
        }

        $this->info("Finished creating visitors");
    }
}
