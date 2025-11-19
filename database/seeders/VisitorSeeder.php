<?php

namespace Database\Seeders;

use App\Jobs\VisitorJob;
use App\Models\SiteVisitor;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class VisitorSeeder extends Seeder
{
    public function run()
    {
        $user_id = 1;
        $site_id = 2;
        $max_visitors = 500;

        $faker = Faker::create();

        // Some fixed URLs on codefixer.dev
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
            null,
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

        for ($i = 0; $i < $max_visitors; $i++) {

            $path = $faker->boolean(40) ? '/' : $faker->randomElement($pages);

            // Pick a random country with capital
            $countryData = $faker->randomElement($countries);
            $country = array_key_first($countryData);
            $city = $countryData[$country];

            $data = [
                'site_id'  => $site_id,
                'referrer' => $faker->randomElement($referrers),
                'ip'       => $faker->ipv4,
                'title'    => rtrim($faker->sentence(3), '.'),
                'url'      => 'https://codefixer.dev' . $path,
                'country'  => $country,
                'city'     => $city,
                'agent'    => $faker->userAgent,
                'isbot'    => $faker->boolean(10), // ~10% bots
            ];

            SiteVisitor::create($data);

            $broadcasts = [
                ['channel' => 'site_' . $site_id, 'data' => $data, 'event' => 'SiteVisitor'],
                ['channel' => 'user_' . $user_id, 'data' => $data, 'event' => 'SiteVisitor'],
            ];

            VisitorJob::dispatch($broadcasts);

            $delay = rand(1, 5);
            sleep($delay);
        }
    }
}
