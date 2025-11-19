<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Contact;
use Illuminate\Console\Command;

class UpdateRegistered extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:registered';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update registered contacts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $registered = 0;
        $contacts = Contact::cursor();

        foreach ($contacts as $contact) {

            $email = $contact->email;

            $users = User::where('email', $email)->exists();

            if (!$users) {

                $domain = explode('@', $email)[1];

                $skip_strings = ['gmail', 'yahoo', 'hotmail', 'qq', 'telkom', 'webmail', 'vodamail', 'outlook', 'icloud', 'aol', 'msn', '.com'];

                foreach ($skip_strings as $skip_string) {
                    if (strpos($domain, $skip_string) !== false) {
                        continue 2; // Skip this contact entirely
                    }
                }

                $users = User::where('email', 'like', '%@' . $domain)->exists();
            }

            if ($users) {
                $contact->status = 'Registered';
                $contact->save();
                $registered++;

                $this->info($contact->email . ' - Registered');
            }
        }

        $this->info('Total registered: ' . $registered);
    }
}
