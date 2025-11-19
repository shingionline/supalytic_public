<?php

namespace App\Console\Commands;

use App\Models\ArticleLink;
use Illuminate\Console\Command;
use Symfony\Component\BrowserKit\HttpBrowser;

class GetLinks extends Command
{
    protected $signature = 'get:links';

    protected $description = 'Get article links';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $urls = [
            'https://businesstech.co.za/news/',
            'https://www.thesouthafrican.com/',
            'https://briefly.co.za/',
            'https://briefly.co.za/south-africa/',
            'https://briefly.co.za/politics/',
            'https://briefly.co.za/world/',
            'https://briefly.co.za/entertainment/',
            'https://briefly.co.za/people/',
            'https://briefly.co.za/people/women/',
            'https://briefly.co.za/sports/',
            "https://www.citizen.co.za/",
            'https://www.citizen.co.za/phakaaathi',
            'https://www.citizen.co.za/local-newspapers',
            'https://www.citizen.co.za/news/',
            'https://www.citizen.co.za/lotto/',
            'https://www.citizen.co.za/business/',
            'https://www.citizen.co.za/sport/',
            'https://www.citizen.co.za/sport/soccer/',
            'https://www.citizen.co.za/lifestyle/',
            'https://www.citizen.co.za/entertainment/',
            'https://www.citizen.co.za/motoring/',
            'https://www.citizen.co.za/auctions/',
            'https://www.citizen.co.za/multimedia/',
            'https://www.citizen.co.za/legal-notice/',
            'https://www.citizen.co.za/best-bets/',
            'https://www.citizen.co.za/competitions/',
            'https://www.citizen.co.za/sign-in/',
            'https://www.citizen.co.za/newsletter-subscription/',
            'https://www.citizen.co.za/news/south-africa/',
            'https://www.citizen.co.za/news/south-africa/education/',
            'https://www.citizen.co.za/news/news-world/news-africa/',
            'https://www.citizen.co.za/news/news-world/',
            'https://www.citizen.co.za/news/opinion/',
            'https://www.citizen.co.za/business/personal-finance/',
            'https://www.citizen.co.za/sport/cricket/',
            'https://www.citizen.co.za/sport/rugby/',
            'https://www.citizen.co.za/sport/horses/',
            'https://www.citizen.co.za/sport/soccer/local-soccer/',
            'https://www.citizen.co.za/sport/soccer/local-soccer/mgosi/',
            'https://www.citizen.co.za/sport/soccer/world-soccer/',
            'https://www.citizen.co.za/lifestyle/food-and-drink/',
            'https://www.citizen.co.za/lifestyle/health/',
            'https://www.citizen.co.za/lifestyle/fashion-and-beauty/',
            'https://www.citizen.co.za/lifestyle/technology/',
            'https://www.citizen.co.za/travel/',
            'https://www.citizen.co.za/entertainment/celebrity-news/',
            'https://www.citizen.co.za/entertainment/tv/',
            'https://www.citizen.co.za/about-us/',
            'https://www.citizen.co.za/authors/',
            'https://www.citizen.co.za/advertising/',
            'https://www.citizen.co.za/jobs-at-the-citizen/',
            'https://www.citizen.co.za/contact-us/',
        ];

        foreach ($urls as $url) {

            $client = new HttpBrowser();

            // Request the url
            $crawler = $client->request('GET', $url);

            // get all links from the page
            $crawler->filter('a')->each(function ($node) use ($url) {

                $link = $node->link()->getUri();

                $valid = $this->checkValid($link);

                if ($valid) {

                    $check = ArticleLink::where('url', $link)->first();

                    if (!$check) {
                        ArticleLink::create([
                            'url' => $link
                        ]);

                        $this->info('Link added: ' . $link);
                    }
                }
            });
        }
    }

    public function checkValid($link)
    {
        $valid = false;

        if (strpos($link, 'briefly.co.za') !== false || 
            strpos($link, 'citizen.co.za') !== false || 
            strpos($link, 'businesstech.co.za') !== false || 
            strpos($link, 'thesouthafrican.com') !== false
            ) $valid = true;

        if (
            // strlen($link) < 100 || 
            strpos($link, '=') !== false || 
            strpos($link, '?') !== false || 
            strpos($link, '@') !== false || 
            strpos($link, '.pdf') !== false || 
            strpos($link, '#') !== false) $valid = false;

        return $valid;
    }
}
