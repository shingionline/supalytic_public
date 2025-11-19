<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Classes\MediaStack;
use Illuminate\Console\Command;

class GetArticles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'get:articles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get new articles';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $added = 0;
        $countries = [];
        $sources   = ['cnn'];
        $source = new MediaStack($countries,$sources);
        $articles = $source->fetch();
        $articles = collect($articles);

        foreach ($articles as $article) {

            $check = Article::where('url', $article['url'])->first();

            if (!$check) {
                $new_article = new Article();
                $new_article->author = $article['author'];
                $new_article->title = $article['title'];
                $new_article->description = $article['description'];
                $new_article->url = $article['url'];
                $new_article->source = $article['source'];
                $new_article->image = $article['image'];
                $new_article->country = $article['country'];
                $new_article->published = $article['published_at'];
                $new_article->save();
                $added++;
            }
        }

        echo "Articles added: $added \n";

    }
}
