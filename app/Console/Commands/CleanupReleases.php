<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupReleases extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */

    protected $signature = 'cleanup:releases';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup old releases';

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
        $max_releases = 10;
        $releases = [];

        $dir = (env('APP_ENV') == 'production') ? '/var/www/SITES/supalytic.com/releases' : '/var/www/releases';

        if (!is_dir($dir)) {
            return "Releases directory not found \n";
        }

        $data = scandir($dir);

        foreach ($data as $value) {
            $value = intval($value);
            if (is_int($value) && $value > 0) {
                $releases[] = $value;
            }
        }

        // sort releases in descending according to release number
        rsort($releases);

        // keep the latest 5 releases
        array_splice($releases, 0, $max_releases);

        // remove the rest
        foreach ($releases as $release) {
            $release = $dir . '/' . $release;
            echo "Removing release: " . $release . "\n";
            exec('rm -rf ' . $release);
        }

    }
}
