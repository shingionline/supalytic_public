<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use App\Mail\TrialEnded;
use Illuminate\Support\Facades\Mail;

class CheckTrial extends Command
{
    protected $signature = 'check:trial';

    protected $description = 'Check if trial has ended';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $emails_sent = 0;

        $users = User::where('trial_ended_email', 0)->get();

        foreach ($users as $user) {

            $days_left = $user->days_left();

            echo "\n" . $user->email . " " . $days_left . " days left";
            
            if ($days_left <= 0) {
                Mail::to($user->email)->send(new TrialEnded($user));
                $user->trial_ended_email = 1;
                $user->save();
                $emails_sent++;
                echo " - email sent";
            }

        }

        echo "\n------------------------";
        echo "\nTotal emails sent: " . $emails_sent . "\n";

    }
}
