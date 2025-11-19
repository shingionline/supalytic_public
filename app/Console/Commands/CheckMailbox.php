<?php

namespace App\Console\Commands;

use App\Models\Contact;
use App\Jobs\BroadcastJob;
use Illuminate\Console\Command;
use Webklex\IMAP\Facades\Client;

class CheckMailbox extends Command
{
    protected $signature = 'check:mailbox';

    protected $description = 'Check mailbox for new emails';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $i = 1;

        $mailboxes = ['supalytic', 'supalyticmailer'];

        foreach ($mailboxes as $mailbox) {

            $this->showOutput('Checking mailbox: ' . $mailbox);

            $client = Client::account($mailbox);
            $client->connect();

            $folder = $client->getFolder('INBOX');

            $messages = $folder->messages()->all()->get();
            
            foreach ($messages as $message) {

                $body = $message->getTextBody();
                $subject = $message->getSubject();

                $this->showOutput($subject);

                $failedSubject = $this->failedSubject($subject);

                if ($failedSubject) {

                    $emailAddresses = $this->getEmailAddresses($body);

                    $this->markAsFailed($emailAddresses, $subject);

                    $this->moveToProcessed($message);

                } else {
                    $this->moveToReplies($message);
                }

                $i++;
                
            }

            $client->disconnect();

        }

    }

    public function moveToProcessed($message)
    {
        $message->move($folder_path = "Processed");
    }

    public function moveToReplies($message)
    {
        $message->move($folder_path = "Replies");
    }

    public function showOutput($message)
    {
        $date = date('Y-m-d H:i:s');
        echo $date . ' - ' . $message . "\n";
    }

    public function markAsFailed($emailAddresses, $subject)
    {
        foreach ($emailAddresses as $emailAddress) {
            Contact::where('email', $emailAddress)->update([
                'failed' => 'yes',
                'failed_subject' => $subject,
            ]);
            $this->showOutput($emailAddress . ' - failed');

            // broadcast
            $broadcasts = [
                ['channel' => 'contacts', 'data' => $emailAddress, 'event' => 'UpdateFailed'],
            ];

            BroadcastJob::dispatch($broadcasts);

        }
    }

    public function failedSubject($subject)
    {
        return (preg_match('/fail/i', $subject) ||
                preg_match('/undelivered/i', $subject) ||
                preg_match('/undeliverable/i', $subject) ||
                preg_match('/bounce/i', $subject) ||
                preg_match('/returned/i', $subject) ||
                preg_match('/rejected/i', $subject) ||
                preg_match('/blocked/i', $subject) ||
                preg_match('/spam/i', $subject)) ? true : false;
    }

    public function getEmailAddresses($body)
    {
        $pattern = '/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b/';
        preg_match_all($pattern, $body, $matches);
        $emailAddresses = $matches[0];
        return array_unique($emailAddresses);
    }
    
}
