<?php

namespace Database\Seeders;

use App\Models\ShippingStatus;
use Illuminate\Database\Seeder;

class ShippingStatusSeeder extends Seeder
{
    public $statuses = [
        ["name" => "ready-for-collection"],
        ["name" => "awaiting-dropoff"],
        ["name" => "collection-exception"],
        ["name" => "collection-failed-attempt"],
        ["name" => "collected"],
        ["name" => "at-hub"],
        ["name" => "swad-dimensions"],
        ["name" => "swad-imaging"],
        ["name" => "returned-to-hub"],
        ["name" => "in-transit"],
        ["name" => "at-destination-hub"],
        ["name" => "out-for-delivery"],
        ["name" => "delivery-exception"],
        ["name" => "delivery-failed-attempt"],
        ["name" => "in-locker"],
        ["name" => "ready-for-pickup"],
        ["name" => "collect-and-return-to-hub"],
        ["name" => "collected-from-locker"],
        ["name" => "collected-from-counter"],
        ["name" => "delivered"],
        ["name" => "cancelled"],
        ["name" => "floor-check"],
    ];

    public function run()
    {
        foreach($this->statuses as $status){
            ShippingStatus::firstOrCreate($status);
        }
    }
}