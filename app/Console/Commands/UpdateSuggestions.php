<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class UpdateSuggestions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:suggestions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update product suggestions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $max_products = 100000;
        $file_path = 'files/suggestions.json';

        if (Storage::exists($file_path)) {
            Storage::delete($file_path);
            $this->info('Deleted suggestions file');
        }

        $products = Product::orderBy('id','desc')->take($max_products)->get()->pluck('name')->toArray();

        $products = array_unique($products);

        $products = array_values($products);

        Storage::put($file_path, json_encode($products));
        $this->info('Created suggestions file');
    }
}
