<?php

namespace App\Console\Commands;

use App\Models\Contact;
use App\Helpers\Helpers;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class UploadContacts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'upload:contacts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Upload contacts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $added = 0;
        $skipped = 0;

        $filename = 'data.csv';

        // read file - stores.csv
        $file = Storage::get('files/' . $filename);

        // convert to array
        $stores = array_map('str_getcsv', explode("\n", $file));

        // remove header
        // array_shift($stores);

        // loop through stores
        foreach ($stores as $store) {

            if (empty($store[0]) || empty($store[1])) {
                continue;
            }

            $business = trim($store[0]);
            $email = trim($store[1]);

            // lowercase email
            $email = strtolower($email);

            // check if email format is valid
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            // skip if email does not end with '.co.za'
            if (!Helpers::endsWith($email, '.co.za')) {
                $skipped++;
                continue;
            }

            // check if email is valid
            $valid = Helpers::verifyEmail($email);

            $status = $valid ? 'valid' : 'invalid';

            if (!$valid) {
                $this->error($email . ' - ' . $status);
                $skipped++;
                continue;;
            }

            // check if email exists
            $contact = Contact::where('email', $email)->first();
            if ($contact) {
                $skipped++;
                continue;
            }

            Contact::create([
                'email' => $email,
                'business' => $business,
            ]);

            $added++;

            $this->info("$business - $email - ADDED");
        }


        $this->info("File: $filename");
        $this->info("Added: $added");
        $this->info("Skipped: $skipped");

    }
}
