<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\BrowserKit\HttpBrowser;

class Amazon extends Command
{
    protected $signature = 'amazon';

    protected $description = 'Check amazon';

    protected $added = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $urls = [
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A239225011&ref_=nav_em__nav_desktop_sa_intl_activity_entertainment_0_2_10_2',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A7147444011&ref_=nav_em__nav_desktop_sa_intl_apparel_accessories_0_2_10_3',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A196601011&ref_=nav_em__nav_desktop_sa_intl_baby_toddler_toys_0_2_10_4',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A17720255011&ref_=nav_em__nav_desktop_sa_intl_baby_care_0_2_10_5',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A405369011&ref_=nav_em__nav_desktop_sa_intl_baby_stationary_0_2_10_6',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A166835011&ref_=nav_em__nav_desktop_sa_intl_car_seats_accessories_0_2_10_7',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A166764011&ref_=nav_em__nav_desktop_sa_intl_diapering_0_2_10_8',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A166777011&ref_=nav_em__nav_desktop_sa_intl_feeding_0_2_10_9',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A239226011&ref_=nav_em__nav_desktop_sa_intl_gifts_0_2_10_10',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A695338011&ref_=nav_em__nav_desktop_sa_intl_nursery_0_2_10_11',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A166887011&ref_=nav_em__nav_desktop_sa_intl_potty_training_0_2_10_12',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A166804011&ref_=nav_em__nav_desktop_sa_intl_pregnancy_and_maternity_0_2_10_13',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A166863011&ref_=nav_em__nav_desktop_sa_intl_safety_0_2_10_14',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A8446318011&ref_=nav_em__nav_desktop_sa_intl_strollers_and_accessories_0_2_10_15',
            'https://www.amazon.com/s?bbn=16225005011&rh=i%3Aspecialty-aps%2Cn%3A%2116225005011%2Cn%3A17726796011&ref_=nav_em__nav_desktop_sa_intl_travel_gear_0_2_10_16',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A11058281&ref_=nav_em__nav_desktop_sa_intl_makeup_0_2_11_2',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A11060451&ref_=nav_em__nav_desktop_sa_intl_skin_care_0_2_11_3',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A11057241&ref_=nav_em__nav_desktop_sa_intl__0_2_11_4',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A11056591&ref_=nav_em__nav_desktop_sa_intl_fragrance_0_2_11_5',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A17242866011&ref_=nav_em__nav_desktop_sa_intl_foot_hand_and_nail_care_0_2_11_6',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A11062741&ref_=nav_em__nav_desktop_sa_intl_tools_and_accessories_0_2_11_7',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A3778591&ref_=nav_em__nav_desktop_sa_intl_shave_and_hair_removal_0_2_11_8',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A3777891&ref_=nav_em__nav_desktop_sa_intl_personal_care_0_2_11_9',
            'https://www.amazon.com/s?bbn=16225006011&rh=i%3Aspecialty-aps%2Cn%3A%2116225006011%2Cn%3A10079992011&ref_=nav_em__nav_desktop_sa_intl_oral_care_0_2_11_10',
            'https://www.amazon.com/s?bbn=16225018011&rh=i%3Aspecialty-aps%2Cn%3A7141123011%2Cn%3A16225018011%2Cn%3A1040660&ref_=nav_em__nav_desktop_sa_intl_clothing_0_2_12_2',
            'https://www.amazon.com/s?bbn=16225018011&rh=i%3Aspecialty-aps%2Cn%3A7141123011%2Cn%3A16225018011%2Cn%3A679337011&ref_=nav_em__nav_desktop_sa_intl_shoes_0_2_12_3',
            'https://www.amazon.com/s?bbn=16225018011&rh=i%3Aspecialty-aps%2Cn%3A7141123011%2Cn%3A16225018011%2Cn%3A7192394011&ref_=nav_em__nav_desktop_sa_intl_jewelry_0_2_12_4',
            'https://www.amazon.com/s?bbn=16225018011&rh=i%3Aspecialty-aps%2Cn%3A7141123011%2Cn%3A16225018011%2Cn%3A6358543011&ref_=nav_em__nav_desktop_sa_intl_watches_0_2_12_5',
            'https://www.amazon.com/s?bbn=16225018011&rh=i%3Aspecialty-aps%2Cn%3A7141123011%2Cn%3A16225018011%2Cn%3A15743631&ref_=nav_em__nav_desktop_sa_intl_handbags_0_2_12_6',
            'https://www.amazon.com/s?bbn=16225018011&rh=i%3Aspecialty-aps%2Cn%3A7141123011%2Cn%3A16225018011%2Cn%3A2474936011&ref_=nav_em__nav_desktop_sa_intl_accessories_0_2_12_7',
        ];

        // reverse urls array
        $urls = array_reverse($urls);

        foreach ($urls as $url) {

            try {

                $total = 0;

                $userAgents = [
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.3',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0.1 Safari/605.1.15',
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:88.0) Gecko/20100101 Firefox/88.0',
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/90.0.4430.212 Safari/537.36',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:88.0) Gecko/20100101 Firefox/88.0',
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/94.0.4606.71 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:100.0) Gecko/20100101 Firefox/100.0',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/94.0.4606.71 Safari/537.36',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:99.0) Gecko/20100101 Firefox/99.0',
                    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.4606.71 Safari/537.36',
                ];

                // get a random user agent
                $userAgent = $userAgents[array_rand($userAgents)];

                $client = new HttpBrowser();

                $client->setServerParameter('HTTP_USER_AGENT', $userAgent);

                $crawler = $client->request('GET', $url);

                // title
                $title = $crawler->filter('span.a-size-base.a-color-base.a-text-bold')->extract(['_text']);

                // sales
                $sales = $crawler->filter('span.a-size-base.a-color-secondary')->extract(['_text']);

                // Output extracted text
                foreach ($sales as $sale) {
                    if (strpos($sale, 'K+ bought') !== false) {
                        $amount = str_replace('K+ bought in past month', '', $sale);
                        $total += $amount;
                    }
                }

                // show title and total
                $this->show($title[0] . ' - ' . $total);

            } catch (\Exception $e) {
                // $this->showOutput('Error: ' . $e->getMessage());
            }   

            // sleep
            $random = random_int(30, 60);
            sleep($random);

        }
    
    }

    public function showOutput($message)
    {
        $date = date('Y-m-d H:i:s');
        echo $date . ' ' . $message . "\n";
    }

    public function show($message)
    {
        echo $message . "\n";
    }



    
}
