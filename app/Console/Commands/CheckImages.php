<?php

namespace App\Console\Commands;

use App\Helpers\Helpers;
use App\Models\ProductImage;
use Illuminate\Console\Command;

class CheckImages extends Command
{
    protected $signature = 'check:images';
    protected $description = 'Check if image exists';
    protected $limit = 1000000000;
    protected $order = 'desc';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $images = ProductImage::take($this->limit)->where('checked',0)->orderBy('id', $this->order)->get();

        foreach ($images as $image) {
            $url = $image->url;
            $product_id = $image->product_id;
            $exists = Helpers::checkImageExists($url);

            if ($exists) {
                $this->info("Product ID: $product_id Exists: $url");
            } else {
                $image->delete();
                $this->error("Product ID: $product_id Deleted: $url");
            }

            $image->checked = 1;
            $image->tries = $image->tries + 1;
            $image->save();
        }
    }
}
