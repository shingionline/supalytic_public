<?php

namespace App\Console\Commands;

use Exception;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Console\Command;

class ProductImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product:images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move product images to new table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {

            $products = Product::all();

            foreach ($products as $product) {
                
                $check = ProductImage::where('product_id', $product->id)->first();

                if (!$check) {
                    $product->images()->firstOrCreate([
                        'product_id' => $product->id,
                        'url' => $product->image
                    ]);
        
                    $this->info('Product #' . $product->id . ' MOVED');
        
                } else {
                    $this->info('Product #' . $product->id . ' SKIPPED');
                }

            }
        
        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
}
