<?php

namespace App\Console\Commands;

use DOMXPath;
use stdClass;
use Exception;
use DOMElement;
use App\Models\ArticleLink;
use App\Classes\ArticleClass;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\BrowserKit\HttpBrowser;

class GetContent extends Command
{
    protected $signature = 'get:content {source}';
    protected $description = 'Get article content';

    // allow a domain parameter to be passed
    protected $domain = null;

    protected $title = null;
    protected $author = null;
    protected $published = null;
    protected $banner = null;
    protected $content = null;
    protected $category = null;
    protected $client;

    public function __construct()
    {
        $this->client = new HttpBrowser();
        parent::__construct();
    }

    public function handle()
    {
        $limit = 5000;

        $source = $this->argument('source');
        $this->info('Source: ' . $source);

        $links = ArticleLink::whereNull('checked')
                            ->where('url', 'like', '%' . $source . '%')
                            ->inRandomOrder()
                            ->limit($limit)
                            ->get();

        // $links = [
        //     (object)[
        //         'url' => 'https://businesstech.co.za/news/government/824640/new-gun-ban-for-south-africa/',
        //         'checked' => null,
        //     ],
        // ];

        foreach ($links as $link) {

            try {

                $url = $link->url;
                $this->info('Processing: ' . $url);
                $crawlData = $this->getInfo($url);

                if (
                    $crawlData->title &&
                    $crawlData->content &&
                    $crawlData->author &&
                    $crawlData->category &&
                    $crawlData->published &&
                    $crawlData->banner
                ) {
                    $crawlData->url = $url;
                    // dd($crawlData);
                    $article = new ArticleClass();
                    $response = $article->create($crawlData);
                    $this->info($response);
                } else {
                    $this->error('Failed to extract all data: ' . $url);
                }

                // Mark the link as checked
                $link->checked = 'yes';
                $link->save();

                // sleep for 5 - 20 seconds
                $seconds = rand(5, 20);
                $this->info('Sleeping for ' . $seconds . ' seconds');
                sleep($seconds);
            } catch (Exception $e) {

                $this->error($e->getMessage());
            }
        }
    }

    protected function getInfo($url)
    {
        if (str_contains($url, 'briefly.co.za')) {
            return $this->getInfoBriefly($url);
        } else if (str_contains($url, 'citizen.co.za')) {
            return $this->getInfoCitizen($url);
        } else if (str_contains($url, 'thesouthafrican.com')) {
            return $this->getInfoTheSouthAfrican($url);
        } else if (str_contains($url, 'businesstech.co.za')) {
            return $this->getInfoBusinessTech($url);
        }
    }

    protected function getInfoBusinessTech(string $url): stdClass
    {
        $client = new HttpBrowser();
        $crawler = $client->request('GET', $url);

        // get title from <h1 class="viewsHeaderText">
        $titleClass = 'h1';
        $title = $crawler->filter($titleClass)->count()
            ? $crawler->filter($titleClass)->text()
            : null;

        // dd($title);

        $authorClass = '.author-link';
        $author = $crawler->filter($authorClass)->count()
            ? $crawler->filter($authorClass)->text()
            : null;

        // remove 'By' from author name
        if ($author) {
            $author = str_replace('By', '', $author);
            $author = str_replace('Sponsored by ', '', $author);
            $author = preg_replace('/[^\P{C}\P{Z}\x20]/u', '', $author);
            $author = trim(preg_replace('/\s+/u', ' ', $author));
            $author = trim($author);
        }

        // dd($author);

        // get published from <meta property="article:published_time" content="2025-05-19T02:30:55+00:00" />
        $publishedClass = 'meta[property="article:published_time"]';
        $published = $crawler->filter($publishedClass)->count()
            ? $crawler->filter($publishedClass)->attr('content')
            : null;

        // set published to current timestamp
        $published = $published ?? date('Y-m-d H:i:s');

        // dd($published);

        // get banner from <meta property="og:image" content="https://media.citizen.co.za/wp-content/uploads/2025/05/President-Cyril-Ramaphosa-Afrikaner-US-Trump-Elon-Musk.jpg" />
        $banner = $crawler->filter('meta[property="og:image"]')->count()
            ? $crawler->filter('meta[property="og:image"]')->attr('content')
            : null;

        // dd($banner);

        $catInfo = str_replace('https://businesstech.co.za/', '', $url);
        $catInfo = explode('/', $catInfo);
        $category = $catInfo[0] ?? null;
        $category = str_replace('-', ' ', $category);
        $category = ucwords($category);

        // dd($category);

        $content = '';
        $contentClass = '.entry-content';
        if ($crawler->filter($contentClass)->count()) {

            $htmlNode = $crawler->filter($contentClass)->first()->getNode(0);

            // Remove unwanted child nodes before extraction
            $xpath = new DOMXPath($htmlNode->ownerDocument);

            foreach ([
                './/header[contains(@class, "entry-header")]',
                './/div[contains(@class, "ratio")]',
                './/div[contains(@class, "my-4")]',
                './/div[contains(@id, "google-ad")]',
                './/div[contains(@class, "read-more-post")]',
                './/div[contains(@class, "card")]',
                './/div[contains(@class, "single-featured-image")]',
                './/div[contains(@class, "post__read-also") and contains(@class, "c-article-read-also")]',
                './/button[contains(@class, "article-image__button")]',
            ] as $query) {
                foreach ($xpath->query($query) as $removeNode) {
                    $removeNode->parentNode->removeChild($removeNode);
                }
            }

            // Remove width and height attributes from all <img> tags
            foreach ($xpath->query('.//img') as $img) {
                if ($img instanceof DOMElement) {
                    $img->removeAttribute('width');
                    $img->removeAttribute('height');
                }
            }

            // Loop through and extract HTML for each child inside `.post__content`, skipping the outer div
            foreach ($htmlNode->childNodes as $childNode) {
                if ($childNode->nodeType === XML_ELEMENT_NODE) {

                    // skip if element contains "ALSO READ"
                    if ($childNode->textContent && (
                        str_contains($childNode->textContent, 'ALSO READ:') || 
                        str_contains($childNode->textContent, 'NOW READ:')
                        )) {
                        continue;
                    }
                    $content .= $childNode->ownerDocument->saveHTML($childNode);
                }
            }
        }

        // save content to file
        Storage::put('files/extracted.html', $content);

        // dd($content);

        return (object)[
            'title' => $title,
            'author' => $author,
            'category' => $category,
            'published' => $published,
            'banner' => $banner,
            'content' => trim($content),
        ];
    }

    protected function getInfoTheSouthAfrican(string $url): stdClass
    {
        $client = new HttpBrowser();
        $crawler = $client->request('GET', $url);

        // get title from <h1 class="viewsHeaderText">
        $title = $crawler->filter('h1')->count()
            ? $crawler->filter('h1')->text()
            : null;

        $author = $crawler->filter('.single-view__author')->count()
            ? $crawler->filter('.single-view__author')->text()
            : null;

        // remove 'By' from author name
        if ($author) {
            $author = str_replace('By', '', $author);
            $author = str_replace('Sponsored by ', '', $author);
            $author = preg_replace('/[^\P{C}\P{Z}\x20]/u', '', $author);
            $author = trim(preg_replace('/\s+/u', ' ', $author));
            $author = trim($author);
        }

        // get published from <meta property="article:published_time" content="2025-05-19T02:30:55+00:00" />
        $published = $crawler->filter('meta[property="article:published_time"]')->count()
            ? $crawler->filter('meta[property="article:published_time"]')->attr('content')
            : null;

        // get banner from <meta property="og:image" content="https://media.citizen.co.za/wp-content/uploads/2025/05/President-Cyril-Ramaphosa-Afrikaner-US-Trump-Elon-Musk.jpg" />
        $banner = $crawler->filter('meta[property="og:image"]')->count()
            ? $crawler->filter('meta[property="og:image"]')->attr('content')
            : null;

        $catInfo = str_replace('https://www.thesouthafrican.com/', '', $url);
        $catInfo = explode('/', $catInfo);
        $category = $catInfo[0] ?? null;
        $category = str_replace('-', ' ', $category);
        $category = ucwords($category);

        $content = '';
        $contentClass = '.single-view__content-wrapper';
        if ($crawler->filter($contentClass)->count()) {

            $htmlNode = $crawler->filter($contentClass)->first()->getNode(0);

            // Remove unwanted child nodes before extraction
            $xpath = new DOMXPath($htmlNode->ownerDocument);

            // Remove <div class="call_to_action">
            foreach ($xpath->query('.//div[contains(@class, "call_to_action")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // remove <div id="google-ad*
            foreach ($xpath->query('.//div[contains(@id, "google-ad")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // remove <div class="read-more-post">
            foreach ($xpath->query('.//div[contains(@class, "read-more-post")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // remove <div class="card">
            foreach ($xpath->query('.//div[contains(@class, "card")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // remove <div class="single-featured-image">
            foreach ($xpath->query('.//div[contains(@class, "single-featured-image")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove <div class="post__read-also c-article-read-also">
            foreach ($xpath->query('.//div[contains(@class, "post__read-also") and contains(@class, "c-article-read-also")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove <button class="article-image__button">
            foreach ($xpath->query('.//button[contains(@class, "article-image__button")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove width and height attributes from all <img> tags
            foreach ($xpath->query('.//img') as $img) {
                if ($img instanceof DOMElement) {
                    $img->removeAttribute('width');
                    $img->removeAttribute('height');
                }
            }

            // Loop through and extract HTML for each child inside `.post__content`, skipping the outer div
            foreach ($htmlNode->childNodes as $childNode) {
                if ($childNode->nodeType === XML_ELEMENT_NODE) {

                    // skip if element contains "ALSO READ"
                    if ($childNode->textContent && (
                        str_contains($childNode->textContent, 'ALSO READ:') || 
                        str_contains($childNode->textContent, 'NOW READ:')
                        )) {
                        continue;
                    }
                    $content .= $childNode->ownerDocument->saveHTML($childNode);
                }
            }
        }

        // save content to file
        Storage::put('files/extracted.html', $content);

        // dd($content);

        return (object)[
            'title' => $title,
            'author' => $author,
            'category' => $category,
            'published' => $published,
            'banner' => $banner,
            'content' => trim($content),
        ];
    }

    protected function getInfoCitizen(string $url): stdClass
    {
        $client = new HttpBrowser();
        $crawler = $client->request('GET', $url);

        // get title from <h1 class="viewsHeaderText">
        $title = $crawler->filter('h1')->count()
            ? $crawler->filter('h1')->text()
            : null;

        $author = $crawler->filter('.author-name')->count()
            ? $crawler->filter('.author-name')->text()
            : null;

        // remove 'By' from author name
        if ($author) {
            $author = str_replace('By', '', $author);
            $author = str_replace('Sponsored by ', '', $author);
            $author = preg_replace('/[^\P{C}\P{Z}\x20]/u', '', $author);
            $author = trim(preg_replace('/\s+/u', ' ', $author));
            $author = trim($author);
        }

        // get published from <meta property="article:published_time" content="2025-05-19T02:30:55+00:00" />
        $published = $crawler->filter('meta[property="article:published_time"]')->count()
            ? $crawler->filter('meta[property="article:published_time"]')->attr('content')
            : null;

        // get banner from <meta property="og:image" content="https://media.citizen.co.za/wp-content/uploads/2025/05/President-Cyril-Ramaphosa-Afrikaner-US-Trump-Elon-Musk.jpg" />
        $banner = $crawler->filter('meta[property="og:image"]')->count()
            ? $crawler->filter('meta[property="og:image"]')->attr('content')
            : null;

        $catInfo = str_replace('https://www.citizen.co.za/', '', $url);
        $catInfo = explode('/', $catInfo);
        $category = $catInfo[0] ?? null;
        $category = str_replace('-', ' ', $category);
        $category = ucwords($category);

        $content = '';
        $contentClass = '.single-content';
        if ($crawler->filter($contentClass)->count()) {

            $htmlNode = $crawler->filter($contentClass)->first()->getNode(0);

            // Remove unwanted child nodes before extraction
            $xpath = new DOMXPath($htmlNode->ownerDocument);

            // Remove <div class="call_to_action">
            foreach ($xpath->query('.//div[contains(@class, "call_to_action")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // remove <div id="google-ad*
            foreach ($xpath->query('.//div[contains(@id, "google-ad")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // remove <div class="read-more-post">
            foreach ($xpath->query('.//div[contains(@class, "read-more-post")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // remove <div class="card">
            foreach ($xpath->query('.//div[contains(@class, "card")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // remove <div class="single-featured-image">
            foreach ($xpath->query('.//div[contains(@class, "single-featured-image")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove <div class="post__read-also c-article-read-also">
            foreach ($xpath->query('.//div[contains(@class, "post__read-also") and contains(@class, "c-article-read-also")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove <button class="article-image__button">
            foreach ($xpath->query('.//button[contains(@class, "article-image__button")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove width and height attributes from all <img> tags
            foreach ($xpath->query('.//img') as $img) {
                if ($img instanceof DOMElement) {
                    $img->removeAttribute('width');
                    $img->removeAttribute('height');
                }
            }

            // Loop through and extract HTML for each child inside `.post__content`, skipping the outer div
            foreach ($htmlNode->childNodes as $childNode) {
                if ($childNode->nodeType === XML_ELEMENT_NODE) {

                    // skip if element contains "ALSO READ"
                    if ($childNode->textContent && (
                        str_contains($childNode->textContent, 'ALSO READ:') || 
                        str_contains($childNode->textContent, 'NOW READ:')
                        )) {
                        continue;
                    }
                    $content .= $childNode->ownerDocument->saveHTML($childNode);
                }
            }
        }

        // save content to file
        // Storage::put('files/extracted.html', $content);

        return (object)[
            'title' => $title,
            'author' => $author,
            'category' => $category,
            'published' => $published,
            'banner' => $banner,
            'content' => trim($content),
        ];
    }

    protected function getInfoBriefly(string $url): stdClass
    {
        $crawler = $this->client->request('GET', $url);

        $title = $crawler->filter('h1.c-main-headline')->count()
            ? $crawler->filter('h1.c-main-headline')->text()
            : null;

        $author = $crawler->filter('.c-article-author__name')->count()
            ? $crawler->filter('.c-article-author__name')->text()
            : null;

        $published = $crawler->filter('time')->count()
            ? $crawler->filter('time')->attr('datetime')
            : null;

        $banner = $crawler->filter('figure img')->count()
            ? $crawler->filter('figure img')->attr('src')
            : null;

        $catInfo = str_replace('https://briefly.co.za/', '', $url);
        $catInfo = explode('/', $catInfo);
        $category = $catInfo[0] ?? null;
        $category = str_replace('-', ' ', $category);
        $category = ucwords($category);

        // get author from <div class="c-article-info__authors">
        if ($crawler->filter('.c-article-info__authors')->count()) {
            $author = $crawler->filter('.c-article-info__authors')->first()->text();
            $author = str_replace('by', '', $author);
            $author = preg_replace('/[^\P{C}\P{Z}\x20]/u', '', $author);
            $author = trim(preg_replace('/\s+/u', ' ', $author));
            $author = trim($author);
        }

        $content = '';
        if ($crawler->filter('.post__content')->count()) {

            $htmlNode = $crawler->filter('.post__content')->first()->getNode(0);

            // Remove unwanted child nodes before extraction
            $xpath = new DOMXPath($htmlNode->ownerDocument);

            // Remove <div class="call_to_action">
            foreach ($xpath->query('.//div[contains(@class, "call_to_action")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove <div class="post__read-also c-article-read-also">
            foreach ($xpath->query('.//div[contains(@class, "post__read-also") and contains(@class, "c-article-read-also")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove <button class="article-image__button">
            foreach ($xpath->query('.//button[contains(@class, "article-image__button")]') as $removeNode) {
                $removeNode->parentNode->removeChild($removeNode);
            }

            // Remove width and height attributes from all <img> tags
            foreach ($xpath->query('.//img') as $img) {
                if ($img instanceof DOMElement) {
                    $img->removeAttribute('width');
                    $img->removeAttribute('height');
                }
            }

            // Loop through and extract HTML for each child inside `.post__content`, skipping the outer div
            foreach ($htmlNode->childNodes as $childNode) {
                if ($childNode->nodeType === XML_ELEMENT_NODE) {
                    $content .= $childNode->ownerDocument->saveHTML($childNode);
                }
            }
        }

        // save content to file
        Storage::put('files/extracted.html', $content);

        return (object)[
            'title' => $title,
            'author' => $author,
            'category' => $category,
            'published' => $published,
            'banner' => $banner,
            'content' => trim($content),
        ];
    }


    public function setData()
    {
        $data = new stdClass();
        $data->title = $this->title;
        $data->author = $this->author;
        $data->category = $this->category;
        $data->published = $this->published;
        $data->banner = $this->banner;
        $data->content = trim($this->content);
        return $data;
    }
}
