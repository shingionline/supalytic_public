<?php

namespace App\Console\Commands;

use App\Models\Site;
use App\Models\User;
use App\Mail\InstallCode;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CheckTrackingCode extends Command
{
    protected $signature = 'check:tracking';

    protected $description = 'Check the installation status of tracking codes for all sites';

    public function handle()
    {
        $sites = Site::where('code', 'Not installed')->get();

        foreach ($sites as $site) {

            $user = User::find($site->user_id);

            Mail::to($user->email)->send(new InstallCode($user, $site));

            $this->info($site->name . ' - email sent to ' . $user->email);
        }
    }
}
