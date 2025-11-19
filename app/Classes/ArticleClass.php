<?php

namespace App\Classes;

use Exception;
use GuzzleHttp\Client;
use App\Models\Article;
use App\Models\BlogCategory;
use Illuminate\Support\Facades\Storage;

class ArticleClass
{
    public function create($crawlData)
    {
        try {
            $title = $crawlData->title;
            $author = $crawlData->author;
            $categoryName = $crawlData->category;
            $published = $crawlData->published;
            $banner = $crawlData->banner;
            $content = $crawlData->content;
            $url = $crawlData->url;

            // Check if category exists
            $category = BlogCategory::where('name', $categoryName)->first();

            if (!$category) {
                $category = BlogCategory::create([
                    'icon' => 'fa fa-newspaper',
                    'status' => 'Active',
                    'homepage' => 'Yes',
                    'sort_order' => 1,
                    'name' => $categoryName,
                ]);
            }

            // check if article already exists with this url
            $check = Article::where('url', $url)->first();

            if ($check) {
                return response()->json([
                    'success' => false,
                    'message' => 'Article already exists'
                ]);
            }

            // create the article
            Article::create([
                'category_id' => $category->id,
                'status' => 'Active',
                'title' => $title,
                'content' => $content,
                'banner' => $this->getS3Url($banner),
                'url' => $url,
                'author' => $author,
                'published' => $published,
            ]);

            return response()->json([
                'success' => true,
                'title' => $title,
                'message' => 'Article created successfully'
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getS3Url($banner)
    {
        try {
            $client = new Client();

            $hash = md5(uniqid(random_bytes(10), true));

            $filename = $hash . '.jpg';
            $localPath = 'images/' . $filename;

            $client->request('GET', $banner, ['sink' => Storage::path($localPath)]);

            return ImageClass::uploadResize('articles', $filename);

        } catch (Exception) {

            return $banner;
            
        }
    }
}
