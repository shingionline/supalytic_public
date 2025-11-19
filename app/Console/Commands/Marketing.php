<?php

namespace App\Console\Commands;

use App\Mail\MarketingEmail;
use Exception;
use App\Models\Contact;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class Marketing extends Command
{
    protected $signature = 'marketing {limit?}';

    protected $description = 'Send marketing emails';

    public function handle()
    {
        $limit = $this->argument('limit') ?? 1;
        $sent  = 0;
        $i     = 1;

        try {

            $contacts = Contact::where('status', 'Waiting')
                ->whereNotNull('business')
                ->take($limit)
                ->get();

            $total = $contacts->count();

            foreach ($contacts as $contact) {

                $email = $contact->email;

                Mail::mailer('cpanel')->to($email)->send(new MarketingEmail($contact));

                $this->info("$i/$total - $email - sent");

                // wait a bit
                $rand = rand(30, 120);
                $this->info('Waiting for ' . $rand . ' seconds');
                sleep($rand);

                $sent++;
                $i++;
            }
        } catch (Exception $e) {
            return response()->json([
                $this->error($e->getMessage())
            ]);
        }

        $this->info('Emails sent: ' . $sent);
    }
}
