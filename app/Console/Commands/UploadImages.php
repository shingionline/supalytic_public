<?php

namespace App\Console\Commands;

use Exception;
use GuzzleHttp\Client;
use App\Models\Product;
use App\Classes\ImageClass;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class UploadImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'upload:images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Upload images to s3';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            
            $limit = 5000000;

            $products = Product::where('image', 'like', '%takealot.com%')->take($limit)->orderBy('id','asc')->get();

            foreach ($products as $product) {
                
                $image = $product->image;

                $client = new Client();

                $filename = $product->id . '.jpg';
                $localPath = 'images/' . $filename;

                $client->request('GET', $image, ['sink' => Storage::path($localPath)]);

                $expected_url = 'https://'.env('AWS_BUCKET').'.s3.amazonaws.com/products/'.$product->id.'.jpg';

                $url = ImageClass::uploadResize('products', $filename);

                if ($url == $expected_url) {
                    
                    $product->image = $url;

                    $product->save();

                    // delete local file
                    Storage::delete($localPath);

                    $this->info('Product ID: ' . $product->id . ' Date: ' . now()->format('Y-m-d H:i:s'));

                    // wait
                    $random = random_int(1, 30);
                    $this->info('Waiting for ' . $random . ' seconds');
                    sleep($random);

                } else {
                    $this->info('Error uploading image ' . $product->id);
                }
            }

        } catch (Exception $e) {
            $this->info($e->getMessage());
        }
    }
}
