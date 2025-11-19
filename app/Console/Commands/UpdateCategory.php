<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class UpdateCategory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:category';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update product categories';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $products = Product::all();

        foreach ($products as $product) {
            
            $subCategory = $product->subCategory;

            $product->category_id = $subCategory->category_id;
            $product->save();

            echo "Product {$product->name} updated \n";
        }

    }
}
