<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Symfony\Component\BrowserKit\HttpBrowser;

class ShowDate extends Command
{
    protected $signature = 'date';

    protected $description = 'Show the current date and time';

    protected $added = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $now = now();
        $this->info("Current Date & Time: " . $now->toDateTimeString());
    }
    
}
