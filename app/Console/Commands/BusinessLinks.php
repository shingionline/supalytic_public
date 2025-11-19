<?php

namespace App\Console\Commands;

use Exception;
use GuzzleHttp\Client;
use App\Jobs\BroadcastJob;
use App\Models\BusinessLink;
use Illuminate\Console\Command;
use GuzzleHttp\Exception\RequestException;
use Symfony\Component\BrowserKit\HttpBrowser;

class BusinessLinks extends Command
{
    protected $signature = 'business:links';

    protected $description = 'Get business links';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // pluck the url
        $urls = BusinessLink::where('link_check', 'no')->inRandomOrder()->pluck('url');

        foreach ($urls as $url) {

            try {

            $this->showOutput('Processing: ' . $url);

            // check if url is accessible
            $client = new Client(['timeout' => 10]);

            try {

                $crawler = $client->get($url);
            
            } catch (RequestException $e) {
                if ($e->getCode() === 0 && stripos($e->getMessage(), 'timeout') !== false) {

                    $message = 'Request timed out after 10 seconds.';
                    $this->markUrlAsError($url, $message);
                    $this->showOutput($message);
                    continue;

                } else {
                    $message = $e->getMessage();
                    $this->markUrlAsError($url, $message);
                    $this->showOutput('ERROR: ' . $message);
                    continue;
                }
            }

            // continue if url is accessible
            $client = new HttpBrowser();

            $crawler = $client->request('GET', $url);

            $crawler->filter('a')->each(function ($node) use ($url) {
            
            $link = $node->link()->getUri();

            $valid = $this->checkValid($link);

            if ($valid) {

                $check = BusinessLink::where('url', $link)->first();

                if (!$check) {

                    BusinessLink::create(['url' => $link]);

                    $broadcasts = [
                        ['channel' => 'contacts', 'data' => $link, 'event' => 'UpdateLinks'],
                    ];
        
                    BroadcastJob::dispatch($broadcasts);
                }

                $this->showOutput($link);
            }

            });

            
            } catch (Exception $e) {
                $this->showOutput($e->getMessage());
            }

            // update link check to yes
            $this->markUrlAsChecked($url);

        }
    
    }

    public function showOutput($message)
    {
        $date = date('Y-m-d H:i:s');
        echo $date . ' - ' . $message . "\n";
    }

    public function markUrlAsError($url, $message)
    {
        BusinessLink::where('url', $url)->update(['link_check' => 'yes', 'link_error' => $message]);
    }

    public function markUrlAsChecked($url)
    {
        BusinessLink::where('url', $url)->update(['link_check' => 'yes']);
    }

    public function checkValid($link)
    {
        if (preg_match('/^https?:\/\/.*\.(co\.za|co\.uk|co\.ke)/', $link) and 
            !preg_match('/#/', $link) and 
            !preg_match('/=/', $link) and 
            !preg_match('/.jpg/', $link) and 
            !preg_match('/houzz.co.uk/', $link) and 
            !preg_match('/direction:asc/', $link) and 
            !preg_match('/direction:desc/', $link) and 
            !preg_match('/.pdf/', $link) and 
            !preg_match('/.png/', $link) and 
            !preg_match('/\?/', $link)) {
            return true;
        }
    }
    
}
