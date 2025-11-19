<?php

namespace App\Console\Commands;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\ProductController;

class ImportWoocommerce extends Command
{
    protected $signature = 'import:woocommerce';
    protected $description = 'Import products from Woocommerce CSV file';


    public function handle()
    {
        $filename = 'woocommerce.csv';
        $seller_id  = 177;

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

        // Map expected fields
        $idKey = array_search('ID', $header);
        $nameKey = array_search('Name', $header);
        $priceKey = array_search('Regular price', $header);
        $descriptionKey = array_search('Short description', $header);
        $imagesKey = array_search('Images', $header);
        $visibilityKey = array_search('Visibility in catalog', $header);

        while (($row = fgetcsv($handle)) !== false) {
            $id = $row[$idKey] ?? null;
            $name = $row[$nameKey] ?? null;
            $price = $row[$priceKey] ?? null;
            $description = $row[$descriptionKey] ?? null;
            $images = $row[$imagesKey] ?? null;
            $visibility = $row[$visibilityKey] ?? null;

            // convert price to float
            $price = (float) $price;

            if ($name && $price > 0) {

                $description = empty($description) ? '' : $description;

                $subCategory = ProductController::getSubCategory($name);

                $product = [
                    'seller_id' => $seller_id,
                    'name' => $name,
                    'price' => $price,
                    'sub_category' => $subCategory->name,
                    'description' => $description,
                    'image' => null,
                    'images' => [$images],
                    'url' => null,
                    'stock' => 10,
                ];

                $this->info($id . " - " . $name . " - R" . $price . " - " . $visibility . " - " . $description);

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
