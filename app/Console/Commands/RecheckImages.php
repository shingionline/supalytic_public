<?php

namespace App\Console\Commands;

use App\Helpers\Helpers;
use App\Models\ProductImage;
use Illuminate\Console\Command;

class RecheckImages extends Command
{
    protected $signature = 'recheck:images';
    protected $description = 'Re check if image exists';
    protected $limit = 1000000000;
    protected $max_tries = 3;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $images = ProductImage::take($this->limit)->onlyTrashed()->orderBy('updated_at', 'asc')->get();

        $this->info("Deleted images: " . count($images));

        foreach ($images as $image) {
            $url = $image->url;
            $product_id = $image->product_id;
            $tries = $image->tries;

            if ($tries >= $this->max_tries) {
                $image->forceDelete();
                $this->error("Product ID: $product_id Force deleted: $url Tried: $tries");
                continue;
            }

            $exists = Helpers::checkImageExists($url);

            if ($exists) {
                $image->deleted_at = null;
                $image->save();
                $this->info("Product ID: $product_id Exists: $url");
            } else {
                $this->error("Product ID: $product_id Not found: $url");
            }

            $image->tries = $image->tries + 1;
            $image->save();
            
        }
    }
}
