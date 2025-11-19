<?php

namespace App\Http\Controllers;

use Google\Client;
use Google\Service\ShoppingContent;

class GoogleShoppingController extends Controller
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

    public function list()
    {
        $products = $this->service->products->listProducts($this->merchantId);

        // foreach ($products->getResources() as $product) {
        //     $this->info("Product ID: {$product->getId()} - Title: {$product->getTitle()}");
        // }

        return $products;
    }
}
