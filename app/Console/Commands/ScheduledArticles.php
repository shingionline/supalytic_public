<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;

class ScheduledArticles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scheduled:articles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check scheduled articles and publish them';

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
        $today = date('Y-m-d');

        $articles = Article::where('scheduled', $today)->get();

        foreach ($articles as $article) {
            $date                = date('Y-m-d H:i:s');
            $article->status     = 'Active';
            $article->created_at = $date;
            $article->updated_at = $date;
            $article->scheduled  = null;
            $article->save();
        }
    }
}
