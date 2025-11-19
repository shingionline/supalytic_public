<?php

namespace App\Console\Commands;

use stdClass;
use Exception;
use GuzzleHttp\Client;
use App\Models\Article;
use App\Models\ArticleLink;
use Illuminate\Console\Command;
use Symfony\Component\BrowserKit\HttpBrowser;

class GetContentLocal extends Command
{
    protected $signature = 'get:content-local';

    protected $description = 'Get article content';

    protected $title = null;
    protected $published = null;
    protected $image = null;
    protected $paragraphs = null;
    protected $api_host;
    protected $api_url;
    protected $env;

    protected $client;

    public function __construct()
    {
        $this->env = env('APP_ENV');
        $this->api_host = 'https://supalytic.com';
        $this->api_url = $this->api_host . '/articles/receive';
        $this->client = new HttpBrowser();
        parent::__construct();
    }

    public function handle()
    {
        $limit = 1000;
        $links = ArticleLink::where('url','like','%mybroadband.co.za%')->whereNull('checked')->take($limit)->get();

        if ($links->isEmpty()) $this->showOutput('No links to process');

        foreach ($links as $link) { 

            try {

                $url = $link->url;

                $crawlData = $this->getInfo($url);

                echo "Processing: " . $url . "\n";

                $articleData = [
                    'title' => $crawlData->title,
                    'published' => $crawlData->published,
                    'image' => $crawlData->image,
                    'content' => $crawlData->paragraphs,
                    'source' => $crawlData->source,
                    'country' => 'za',
                    'url' => $url
                ];

                $result = $this->postArticle($articleData);

                print_r($result);

            } catch (Exception $e) { 
                echo "Processing: " . $url . "\n";
                echo $e->getMessage() . "\n";
            }

            // mark link as checked
            $link->checked = 'yes';
            $link->save();

            // wait for a random number of seconds between 1 and 10
            $seconds = random_int(1, 10);
            echo "\nWaiting for $seconds seconds...\n";
            sleep($seconds);

            echo "------------------------------- \n";

        }
    
    }

    public function postArticle($data)
    {
        try {

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $this->api_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.1.2) Gecko/20090729 Firefox/3.5.2 GTB5');
            $result = curl_exec($ch);

            if (curl_errno($ch)) return curl_error($ch);

            curl_close($ch);

            return $result;

        } catch (Exception $e) {
            return $e->getMessage();
        }

    }

    public function showOutput($message)
    {
        $date = date('Y-m-d H:i:s');
        echo $date . ' - ' . $message . "\n";
    }

    public function getInfo($url)
    {
        if (strpos($url, 'mybroadband.co.za') !== false) {
            return $this->getInfoMyBB($url);
        }
    }

    public function getInfoMyBB($url) 
    {
        $crawler = $this->client->request('GET', $url);
        
        // get title
        $this->title = $crawler->filter('h1')->text();

        // get published date
        $string_date = $crawler->filter('span.post-date')->text();
        $timestamp = strtotime($string_date);
        $formatted_date = date('Y-m-d', $timestamp);
        // append current hours, minutes and seconds to the date
        $formatted_date .= ' ' . date('H:i:s');
        $this->published = $formatted_date;

        // get image
        $this->image = $crawler->filter('img.attachment-post-thumbnail')->attr('src');

        // get content paragraphs, ordered lists and unordered lists
        $content = $crawler->filter('div.entry-content')->filter('p, li')->each(function ($node) {
            return $node->text();
        });
        $this->paragraphs = $this->createParagraphs($content);

        return $this->setData('mybb');
    }

    public function createParagraphs($content) 
    {
        $paragraphs = null;

        foreach ($content as $p) {
            if (!preg_match('/^Related article/', $p)) 
            $paragraphs .= "<p>$p</p>";
        }

        return $paragraphs;
    }

    public function formatImage($image) 
    {
        if (strpos($image, '?c=')) {
            $image = explode('?c=', $image);
            $image = $image[0];
        }

        if (strpos($image, '?q=')) {
            $image = explode('?q=', $image);
            $image = $image[0];
        }

        return $image;
    }

    public function setData($source) 
    {
        $data = new stdClass();
        $data->title = $this->title;
        $data->published = $this->published;
        $data->image = $this->image;
        $data->paragraphs = $this->paragraphs;
        $data->source = $source;

        return $data;
    }
    
}
