<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductView;
use Illuminate\Console\Command;

class UpdateViews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:views';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update product views';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // get product ids
        $productIds = ProductView::select('product_id')->distinct()->get();

        // get products
        $products = Product::whereIn('id', $productIds)->get();

        $this->info('Found ' . count($products) . ' products');

        // set views to 0
        Product::whereNotIn('id', $productIds)->update(['views' => 0]);

        $this->info('Updated products with 0 views');

        foreach ($products as $product) {

            $views = ProductView::where('product_id', $product->id)->count();

            $product->views = $views;
            $product->save();

            $this->info('Product ID: ' . $product->id . ' - Views: ' . $views);
        }
    }
}
