<?php

namespace App\Console\Commands;

use App\Mail\MarketingEmail;
use Exception;
use App\Models\User;
use App\Models\Contact;
use App\Mail\UserWelcome;
use App\Mail\ContactEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class Email extends Command
{
    protected $signature = 'email';

    protected $description = 'Send a test email';

    public function handle()
    {
        try {
            $user = User::find(1);
            $contact = Contact::where('email', 'email@example.com')->first();
            // Mail::to(env('MY_GMAIL'))->send(new UserWelcome($user));
            Mail::mailer('julia')->to($contact->email)->send(new MarketingEmail($contact));
            $this->info('Email sent to ' . $contact->email);
        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
}
