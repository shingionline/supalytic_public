<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Product;
use App\Mail\ApprovedEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class BulkApprove extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'approve';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bulk approve products';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $products = Product::where('status', 'In Review')->orderBy('id','asc')->get();

        foreach ($products as $product) {
            
            $product->update(['status' => 'Approved']);
            $seller = User::find($product->seller_id);
            Mail::to($seller->email)->send(new ApprovedEmail($seller, $product));
            
            $this->info('Approved product ID: ' . $product->id);
        }

    }
}
