<?php

namespace App\Console\Commands;

use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Console\Command;

class GetCategory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'get:category';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get product category';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $names = ['valpre still water'];

        foreach ($names as $name) {
            
            $subCategory = ProductController::getSubCategory($name);

            $this->info("{$name} : {$subCategory->name}");

        }
    }
}
