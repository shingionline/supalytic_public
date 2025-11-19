<?php

namespace Database\Seeders;

use App\Models\TransactionType;
use Illuminate\Database\Seeder;

class TransactionTypeSeeder extends Seeder
{
    public $services = [
        ['id' => 1, 'name' => 'Subscription', 'action' => ''],
    ];

    public function run()
    {
        foreach($this->services as $service){
            TransactionType::firstOrCreate($service);
        }
    }
}