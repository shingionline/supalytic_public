<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Helpers\Helpers;
use Illuminate\Console\Command;

class Sitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate sitemap for products';

    protected $max_products = 1000000000;
    protected $products_in_group = 40000;

    // protected $max_products = 4;
    // protected $products_in_group = 2;

    public function handle()
    {
        $products = Product::take($this->max_products)->get();

        $product_groups = $products->chunk($this->products_in_group);

        foreach ($product_groups as $group => $products) {
            $this->createSitemap($products, $group);
        }
    }

    protected function createSitemap($products, $group)
    {
        $file_number = $group + 1;
        $file_name = 'sitemap-'.$file_number.'.xml';
        $this->info('Starting - ' . $file_name);

        $i = 1;
        $total = $products->count();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>
                <urlset
                    xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
                    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
                    xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
                    http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">';

        if ($file_number == 1) $xml .= '<url>
                 <loc>https://supalytic.com/</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>1.00</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/login</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.80</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/register</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.80</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/news</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.80</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/about-us</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.80</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/privacy-policy</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.80</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/terms-of-service</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.80</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/article-category/1/legal-documents</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.64</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/article/2/terms-of-service</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.51</priority>
                 </url>
                 <url>
                 <loc>https://supalytic.com/article/1/privacy-policy</loc>
                 <lastmod>2024-09-16T07:02:39+00:00</lastmod>
                 <priority>0.51</priority>
                 </url>';
    
            foreach ($products as $product) {

                $slug = Helpers::createSlug($product->name);

                $updated = date('Y-m-d\TH:i:sP', strtotime($product->updated_at));

                $xml .= '<url>
                <loc>https://supalytic.com/product/' . $product->id . '/' . $slug . '</loc>
                <lastmod>' . $updated . '</lastmod>
                <priority>0.80</priority>
                </url>';

                $this->info($i . '/' . $total . ' - Product #'.$product->id.' - added');
                $i++;
            }
    
            $xml .= '</urlset>';
    
            file_put_contents(public_path($file_name), $xml);

            $this->info('Finished - ' . $file_name);
            $this->info('-------------');
    }

    
}
