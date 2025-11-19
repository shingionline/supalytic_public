<?php

namespace Database\Seeders;

use App\Models\ReturnReason;
use Illuminate\Database\Seeder;

class ReturnReasonSeeder extends Seeder
{
    public $statuses = [
        ['name' => 'Wrong product delivered'],
        ['name' => 'Product does not meet my expectations'],
        ['name' => 'Product no longer wanted'],
        ['name' => 'Product delivered in a poor or damaged condition'],
        ['name' => 'Missing parts or accessories'],
        ['name' => 'Product is defective or does not work'],
        ['name' => 'Description on website not accurate'],
    ];

    public function run()
    {
        foreach($this->statuses as $status){
            ReturnReason::firstOrCreate($status);
        }
    }
}