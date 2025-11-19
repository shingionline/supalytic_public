<?php

namespace App\Console\Commands;

use App\Classes\Shipment;
use App\Models\OrderProduct;
use Illuminate\Console\Command;

class CreateShipments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:shipments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create shipments for orders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orderProducts = OrderProduct::whereNull('tracking_reference')
        ->with('order.address')
        ->with('product.seller')
        ->get();

        foreach ($orderProducts as $orderProduct) {

            // create shipment
            $shipment = new Shipment();

            $response = $shipment->create($orderProduct, 'ECO');
            
            if (!$response['success']) {
                $response = $shipment->create($orderProduct, 'LOF');
            }

            if (!$response['success']) continue;

            $shipmentId = $response['shipmentId'];
            
            // create shipping label
            $response = $shipment->label($orderProduct, $shipmentId);
            if (!$response['success']) continue;

            // create shipping sticker
            $response = $shipment->sticker($orderProduct, $shipmentId);
            if (!$response['success']) continue;

            // get events
            $response = $shipment->events($orderProduct);

            $this->info(json_encode($response));
        }
    }
}
