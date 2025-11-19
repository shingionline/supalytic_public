<?php

namespace App\Console\Commands;

use Exception;
use App\Models\Contact;
use App\Helpers\Helpers;
use Illuminate\Console\Command;

class VerifyEmails extends Command
{
    protected $signature = 'verify:emails';

    protected $description = 'Verify contact emails';

    protected $limit = 1000000000;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $valid = 0;
        $invalid = 0;

        $contacts = Contact::orderBy('id', 'asc')->limit($this->limit);

        $contacts = $contacts->get();

        foreach ($contacts as $contact) {

            try {

                $email = $contact->email;

                $verified = Helpers::verifyEmail($email);

                $status = $verified ? 'valid' : 'invalid';

                if ($verified) {
                    // $this->info($email . ' - ' . $status);
                    // $this->info(print_r($mxRecords));
                    // $this->info('---------------------------------');
                    $valid++;
                } else {
                    $this->error($email . ' - ' . $status);
                    $contact->delete();
                    $invalid++;
                }
            } catch (Exception $e) {
                $this->showOutput($e->getMessage());
            }
        }

        $this->showOutput('Valid: ' . $valid);
        $this->showOutput('Invalid: ' . $invalid);
    }

    public function showOutput($message)
    {
        $date = date('Y-m-d H:i:s');
        echo $date . ' - ' . $message . "\n";
    }
}
