<?php

namespace App\Console\Commands;

use Exception;
use App\Mail\Email;
use App\Models\Contact;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ContactSend extends Command
{
    protected $signature = 'contact:send';

    protected $description = 'Send contact emails';

    protected $max_emails = 50;

    protected $max_days = 7;

    protected $max_errors = 5;

    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        $total_sent = 0;
        $errors = 0;

        $contacts = Contact::where('registered', 'no')
        ->where('unsubscribed', 'no')
        ->where('verified', 'yes')
        ->where('failed', '')
        ->where('email', 'like', '%.co.za')
        ->where('emails_sent', '>', '0')->inRandomOrder()->get();

        foreach ($contacts as $contact) {

            $days = $contact->lastSendDays();
            
            if (($total_sent < $this->max_emails)) {

                if ($days < $this->max_days) {
                    $this->showOutput($contact->email . " - skipped - " . $days . " days");
                    continue;
                }

                try {

                    $mailer = (time() % 2 == 0) ? 'supalyticmailer' : 'supalytic';

                    if (env('APP_ENV') == 'local') $mailer = 'mailtrap';

                    $this->showOutput('mailer: ' . $mailer);

                    $subjects = [
                        'Google Ads alternative',
                        'Facebook Ads alternative',
                        'Better than Google Ads',
                        'Better than Facebook Ads',
                        'Try Facebook Ads alternative',
                        'Try Google Ads alternative',
                        'Advertise Smarter',
                        'Boost Your Marketing',
                        'Lower advertising costs',
                        'Advertise without limits'
                    ];

                    $button_text = 'Learn more';
                    $button_url  = config('app.url') . '/advertising';
                    $subject  = $subjects[array_rand($subjects)];
                    $template = new Email($contact, $subject, $button_text, $button_url);

                    // send email
                    Mail::mailer($mailer)->to($contact->email)->send($template);

                    $template->saveEmail($contact);
                    $template->broadcast($contact);

                    // update sent
                    $total_sent++;

                    // reset errors
                    $errors = 0;

                    $this->showOutput($total_sent . ' - ' . $contact->email . " - sent - " . $mailer);

                    // wait for a few seconds
                    $random = random_int(30, 60);
                    $this->showOutput("Waiting for " . $random . " seconds");
                    sleep($random);

                } catch (Exception $e) {

                    $errors++;
                    $this->showOutput($contact->email . ' - ' . $e->getMessage());
                    
                    if ($errors > $this->max_errors) {
                        $this->showOutput('Too many errors, exiting');
                        break;
                    }

                }

            }

        }

    }

    public function showOutput($message)
    {
        $date = date('Y-m-d H:i:s');
        echo $date . ' - ' . $message . "\n";
    }
    
}
