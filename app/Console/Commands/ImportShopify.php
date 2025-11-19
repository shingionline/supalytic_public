<?php

namespace App\Console\Commands;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Exception\RequestException;
use App\Http\Controllers\ProductController;

class ImportShopify extends Command
{
    protected $signature = 'import:shopify';
    protected $description = 'Import products from Shopify and display title - price';

    public function handle()
    {
        $filename = 'shopify.csv';
        $seller_id  = 173;

        $productsAdded = 0;

        if (!Storage::exists("files/$filename")) {
            $this->error("File not found: files/$filename");
            return;
        }

        $file = Storage::path("files/$filename");
        $handle = fopen($file, 'r');

        if (!$handle) {
            $this->error("Could not open file: $filename");
            return;
        }

        $header = fgetcsv($handle); // Read the header row
        if ($header === false) {
            $this->error("Could not read header row from file.");
            fclose($handle);
            return;
        }

        $nameKey = array_search('Title', $header);
        $priceKey = array_search('Variant Price', $header);
        $descriptionKey  = array_search('Body (HTML)', $header);
        $categoryKey = array_search('Product Category', $header);
        $imageKey = array_search('Image Src', $header);

        if ($nameKey === false || $priceKey === false) {
            $this->error("Could not find 'Title' or 'Variant Price' columns in the CSV.");
            fclose($handle);
            return;
        }

        while (($row = fgetcsv($handle)) !== false) {
            $name = $row[$nameKey] ?? null;
            $price = $row[$priceKey] ?? null;
            $description  = $row[$descriptionKey] ?? null;
            $image = $row[$imageKey] ?? null;

            // convert price to float
            $price = (float) $price;

            if ($name && $price > 0 && $description) {

                $subCategory = ProductController::getSubCategory($name);

                $product = [
                    'seller_id' => $seller_id,
                    'name' => $name,
                    'price' => $price,
                    'sub_category' => $subCategory->name,
                    'description' => $description,
                    'image' => null,
                    'images' => [$image],
                    'url' => null,
                    'stock' => 10,
                ];

                $response = $this->postProduct($product);

                $this->info(json_encode($response, JSON_PRETTY_PRINT));

                $productsAdded++;

            }

        }

        fclose($handle);

        $this->info("------------");
        $this->info("Products added: $productsAdded");

    }

    public function postProduct(array $product): array
{
    $client = new Client();

    $host = 'https://supalytic.com';

    try {
        $response = $client->post($host . '/product/create', [
            'json' => ['product' => $product],
        ]);

        return [
            'status' => true,
            'data' => json_decode((string) $response->getBody(), true),
        ];

    } catch (Exception $e) {
        return [
            'status' => false,
            'error' => $e->getMessage(),
        ];
    }
}

}