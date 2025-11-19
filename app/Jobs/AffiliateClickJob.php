<?php

namespace App\Jobs;

use App\Events\AffiliateClick;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class AffiliateClickJob implements ShouldQueue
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
                case 'AffiliateClick': broadcast(new AffiliateClick($message)); break;
            }
        }
    }
}
