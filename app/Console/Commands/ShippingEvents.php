<?php

namespace App\Console\Commands;

use App\Classes\Shipment;
use App\Models\OrderProduct;
use Illuminate\Console\Command;

class ShippingEvents extends Command
{
    protected $signature = 'shipping:events';

    protected $description = 'Get shipping events';

    public function handle()
    {
        $orderProducts = OrderProduct::whereNotNull('tracking_reference')
                                     ->with('order.address')
                                     ->with('product.seller')
                                     ->get();

        foreach ($orderProducts as $orderProduct) {
            $shipment = new Shipment();
            $response = $shipment->events($orderProduct);
            $this->info(json_encode($response));
        }
    }
}
