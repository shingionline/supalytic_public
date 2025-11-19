<?php

namespace App\Jobs;

use App\Events\NewFile;
use App\Events\NewContact;
use App\Events\NewMessage;
use App\Events\NewProduct;
use App\Events\SkipChannel;
use App\Events\UpdateLinks;
use App\Events\UpdateClicks;
use App\Events\UpdateEmails;
use App\Events\UpdateFailed;
use App\Events\UpdateVideos;
use App\Events\UpdateMessage;
use App\Events\UpdateProject;
use Illuminate\Bus\Queueable;
use App\Events\NewTransaction;
use App\Events\UpdateChannels;
use App\Events\UpdateComments;
use App\Events\UpdateContacts;
use App\Events\UpdateVerified;
use App\Events\UpdateRegistered;
use App\Events\UpdateNotification;
use App\Events\UpdateUnsubscribed;
use App\Events\NewLandingPageVisitor;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Events\NewProject as NewProjectEvent;

class BroadcastJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $broadcasts;

    public $tries = 25;
    public $maxExceptions = 3;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($broadcasts)
    {
        $this->broadcasts = $broadcasts;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        
        foreach ($this->broadcasts as $broadcast) {

            $message['channel'] = $broadcast['channel'];
            $message['data'] = (isset($broadcast['data'])) ? $broadcast['data'] : [];
            $event = $broadcast['event'];

            switch ($event) {
                case 'UpdateProject': broadcast(new UpdateProject($message)); break;
                case 'NewProjectEvent': broadcast(new NewProjectEvent($message)); break;
                case 'NewTransaction': broadcast(new NewTransaction($message)); break;
                case 'NewMessage': broadcast(new NewMessage($message)); break;
                case 'NewContact': broadcast(new NewContact($message)); break;
                case 'UpdateComments': broadcast(new UpdateComments($message)); break;
                case 'UpdateContacts': broadcast(new UpdateContacts($message)); break;
                case 'UpdateVerified': broadcast(new UpdateVerified($message)); break;
                case 'UpdateEmails': broadcast(new UpdateEmails($message)); break;
                case 'UpdateLinks': broadcast(new UpdateLinks($message)); break;
                case 'UpdateClicks': broadcast(new UpdateClicks($message)); break;
                case 'UpdateRegistered': broadcast(new UpdateRegistered($message)); break;
                case 'UpdateUnsubscribed': broadcast(new UpdateUnsubscribed($message)); break;
                case 'UpdateFailed': broadcast(new UpdateFailed($message)); break;
            }
        }
    }
}
