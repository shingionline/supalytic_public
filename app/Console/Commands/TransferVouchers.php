<?php

namespace App\Console\Commands;

use App\Models\Contact;
use App\Models\Voucher;
use App\Jobs\BroadcastJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TransferVouchers extends Command
{
    protected $signature = 'transfer:vouchers';

    protected $description = 'Transfer vouchers';

    protected $limit = 1000000000;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $i = 1;
        $action = '';

        $vouchers = Voucher::where('unsubscribed', '')
                            ->where('unsubscribed_rock', '')
                            ->where('unsubscribed_services', '')
                            ->where('valid', 'yes')
                            ->where('ymlp', '')
                            ->where('bounce_date', '<', '1990-01-01 00:00:00')
                            ->where('email', 'like', '%.co.za')
                            ->orderBy('id', 'asc')->limit($this->limit);

        $total = $vouchers->count();

        $vouchers = $vouchers->get();

        foreach ($vouchers as $voucher) {

            $email = $voucher->email;

            $check = Contact::where('email', $email)->first();

            if (!$check) {
                Contact::create([
                    'name' => '',
                    'email' => $email,
                    'business' => ''
                ]);

                $action = 'added';

                $broadcasts = [
                    ['channel' => 'contacts', 'data' => $email, 'event' => 'UpdateEmails'],
                ];
    
                BroadcastJob::dispatch($broadcasts);
            
            } else {
                $action = 'skipped';
            }

            $this->showOutput($i . '/' . $total . ' - ' . $email . ' - ' . $action);

            $i++;

            // set ymlp to yes using a raw query on connection 'supalytic'
            $sql = "UPDATE tbl_voucher SET ymlp = 'yes' WHERE id = '" . $voucher->id . "'";
            DB::connection('supalytic')->update($sql);

        }
    
    }
    
    public function showOutput($message)
    {
        $date = date('Y-m-d H:i:s');
        echo $date . ' - ' . $message . "\n";
    }
    
}
