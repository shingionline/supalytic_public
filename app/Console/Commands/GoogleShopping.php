<?php

namespace App\Console\Commands;

use Exception;
use Google\Client;
use App\Mail\LogEmail;
use App\Models\Product;
use App\Helpers\Helpers;
use App\Models\SubCategory;
use Illuminate\Console\Command;
use Google\Service\ShoppingContent;
use Illuminate\Support\Facades\Mail;
use Google\Service\ShoppingContent\Product as GoogleProduct;

class GoogleShopping extends Command
{

    protected $signature = 'google:shopping';
    protected $description = 'Upload products to Google Shopping';
    protected $merchantId;
    protected $client;
    protected $service;

    public function __construct()
    {
        parent::__construct();
        $this->merchantId = env('GOOGLE_MERCHANT_ID');
        $this->client = new Client();
        $this->client->setApplicationName(config('app.name'));
        $this->client->setAuthConfig(storage_path('app/google/service_account.json'));
        $this->client->addScope(ShoppingContent::CONTENT);
        $this->service = new ShoppingContent($this->client);
    }

    public function handle()
    {
        $product_limit = 1000000;
        $added = 0;
        
        try {

            $products = Product::whereNull('google')
                               ->orderBy('id', 'asc')
                               ->take($product_limit)
                               ->get();

            foreach ($products as $myProduct) {

                $slug = Helpers::createSlug($myProduct->name);
                $link = 'https://supalytic.com/product/'.$myProduct->id.'/'.$slug;
                $description = strip_tags($myProduct->description);

                $category = SubCategory::find($myProduct->sub_category_id)->name;

                $images = $myProduct->images;

                // skip if images are empty
                if (!count($images) > 0) { continue; }

                $googleProduct = new GoogleProduct([
                    'offerId' => $myProduct->id,
                    'title' => $myProduct->name,
                    'description' => $description,
                    'link' => $link,
                    'imageLink' => $images[0]->url,
                    'productTypes' => ['Home > ' . $category],
                    'contentLanguage' => 'en',
                    'condition' => 'new',
                    'targetCountry' => 'ZA',
                    'channel' => 'online',
                    'availability' => 'in stock',
                    'price' => [
                        'value' => $myProduct->price,
                        'currency' => 'ZAR',
                    ],
                ]);

                $this->service->products->insert($this->merchantId, $googleProduct);

                $myProduct->google = 'yes';
                $myProduct->save();

                $response = [
                    'message' => 'Product uploaded #'.$myProduct->id,
                    'date' => date('Y-m-d H:i:s'),
                ];

                $this->info(json_encode($response));
                $added++;

            }

            // Send email
            // $message = 'Google shopping: '.$added.' products added';
            // Mail::mailer('cpanel')->to(env('SUPPORT_EMAIL'))->send(new LogEmail($message));
            

        } catch (Exception $e) {
            $this->error($e->getMessage());
        }

    }
}
