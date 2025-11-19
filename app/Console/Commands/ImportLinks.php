<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ImportLinks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:links';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import takealot links from csv file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $added = 0;
        $skipped = 0;
        $uniqueUrls = [];

        $inputFile = 'links.csv';
        $outputFile = 'links.js';

        // read file - links.csv
        $file = Storage::get('files/' . $inputFile);

        // convert to array
        $links = array_map('str_getcsv', explode("\n", $file));

        // loop through links
        foreach ($links as $link) {

            if (empty($link[0])) {
                continue;
            }

            // skip if links does not contain 'PLID'
            if (!strpos($link[0], 'PLID')) {
                $skipped++;
                continue;
            }

            $link = trim($link[0]);

            // add to unique links
            if (!in_array($link, $uniqueUrls)) {
                $uniqueUrls[] = $link;
                $added++;
            } else {
                $skipped++;
            }

            $this->info("$link");
        }

        $uniqueUrls = json_encode($uniqueUrls, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        // save unique links as an array called 'links' in links.js file
        $content = "const links = " . $uniqueUrls . ";";
        Storage::put('files/links.js', $content);

        $this->info("Input file: $inputFile");
        $this->info("Output file: $outputFile");
        $this->info("Added: $added");
        $this->info("Skipped: $skipped");

    }
}
