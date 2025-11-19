<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Classes\Shipment;
use App\Models\OrderProduct;

class ShippingEventsTest extends TestCase
{
    public function test_get_shipping_events()
    {
        $orderProduct = OrderProduct::find(1);

        $trackingEvents = json_decode(json_encode([
            [
                "id" => 1487500924,
                "parcel_id" => 0,
                "date" => "2025-03-01T12:04:37.978637Z",
                "status" => "delivered",
                "source" => "cpt-jhbroad2",
                "location" => "PTA",
                "message" => "",
            ],
            [
                "id" => 1489334967,
                "parcel_id" => 0,
                "date" => "2025-03-03T04:32:24.203201Z",
                "status" => "out-for-delivery",
                "source" => "whpta023.",
                "location" => "PTA",
                "message" => "",
                "data" => [
                    "hub_scanner_driver" => "zwavelpoort"
                ]
            ],
            [
                "id" => 1487500924,
                "parcel_id" => 0,
                "date" => "2025-02-28T12:04:37.978637Z",
                "status" => "in-transit",
                "source" => "cpt-jhbroad2",
                "location" => "CPT",
                "message" => "Outbound to JNB",
            ],
            [
                "id" => 1487328066,
                "parcel_id" => 0,
                "date" => "2025-02-28T10:54:29.294742Z",
                "status" => "at-hub",
                "source" => "cpt-a37",
                "location" => "CPT",
                "message" => "At CPT hub",
            ],
            [
                "id" => 1486694935,
                "parcel_id" => 0,
                "date" => "2025-02-28T06:49:08.314Z",
                "status" => "collected",
                "source" => "cptkillarneygardens",
                "lat" => -33.8240018,
                "lng" => 18.5311111,
                "message" => "",
            ],
            [
                "id" => 1486582196,
                "parcel_id" => 0,
                "date" => "2025-02-28T05:54:09.075982Z",
                "status" => "submitted",
                "source" => "Supalytic",
                "message" => "",
            ],
        ]));

        $shipment = new Shipment();
        $response = $shipment->events($orderProduct, $trackingEvents);

        $this->assertTrue($response['success']);
    }
}
