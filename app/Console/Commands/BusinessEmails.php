<?php

namespace App\Console\Commands;

use Exception;
use GuzzleHttp\Client;
use App\Models\Contact;
use App\Jobs\BroadcastJob;
use App\Models\BusinessLink;
use Illuminate\Console\Command;
use GuzzleHttp\Exception\RequestException;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\BrowserKit\HttpBrowser;

class BusinessEmails extends Command
{
    protected $signature = 'business:emails';

    protected $description = 'Get business emails';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $urls = BusinessLink::where('email_check', 'no')->inRandomOrder()->pluck('url');

        foreach ($urls as $url) {

            try {

                $this->showOutput('Processing: ' . $url);

                // check if url is accessible
                $client = new Client(['timeout' => 10]);

                try {

                    $crawler = $client->get($url);
                
                } catch (RequestException $e) {
                    if ($e->getCode() === 0 && stripos($e->getMessage(), 'timeout') !== false) {

                        $message = 'Request timed out after 10 seconds.';
                        $this->markUrlAsError($url, $message);
                        $this->showOutput($message);
                        continue;

                    } else {
                        $message = $e->getMessage();
                        $this->markUrlAsError($url, $message);
                        $this->showOutput('ERROR: ' . $message);
                        continue;
                    }
                }

                // continue if url is accessible
                $client = new HttpBrowser();

                $crawler = $client->request('GET', $url);

                $addresses = $this->getEmailAddresses($crawler->html());

                foreach ($addresses as $address) {
                    
                    $valid = $this->checkValid($address);

                    if ($valid) {

                        $check = Contact::where('email', $address)->first();

                        if (!$check) {
                            Contact::create([
                                'name' => '',
                                'email' => $address,
                                'business' => ''
                            ]);

                            $broadcasts = [
                                ['channel' => 'contacts', 'data' => $address, 'event' => 'UpdateEmails'],
                            ];
                
                            BroadcastJob::dispatch($broadcasts);
                        }

                        $this->showOutput($address);

                    }

                }

            }

            catch (Exception $e) {
                $this->showOutput($e->getMessage());
            }

            // update link check
            $this->markUrlAsChecked($url);

        }
    
    }

    public function showOutput($message)
    {
        $date = date('Y-m-d H:i:s');
        echo $date . ' - ' . $message . "\n";
    }

    public function markUrlAsError($url, $message)
    {
        BusinessLink::where('url', $url)->update(['email_check' => 'yes', 'email_error' => $message]);
    }

    public function markUrlAsChecked($url)
    {
        BusinessLink::where('url', $url)->update(['email_check' => 'yes']);
    }

    public function getEmailAddresses($html)
    {
        $pattern = '/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/';
        preg_match_all($pattern, $html, $matches);
        return $matches[0];
    }

    public function checkValid($link)
    {
        // if email address ends with .co.za .co.uk or .co.ke return true else return false
        $pattern = '/.co.za|.co.uk|.co.ke/';
        preg_match($pattern, $link, $matches);
        return $matches;
    }
    
}
