<?php

namespace App\Classes;

use App\Models\EmailSent;
use App\Jobs\BroadcastJob;

class SaveEmail
{
    public static function save($user, $subject, $content, $headers = null)
    {
        $name = $user->name;

        if (!is_null($user->surname)) {
            $name .= ' ' . $user->surname;
        }

        if ($headers) {
            $sender_name = $headers->sender_name;
            $sender_email = $headers->sender_email;
        } else {
            $sender_name = config('app.name');
            $sender_email = env('MAIL_FROM_ADDRESS');
        }

        EmailSent::create([
            'sender_name'  => $sender_name,
            'sender_email' => $sender_email,
            'name'         => $name,
            'email'        => $user->email,
            'subject'      => $subject,
            'content'      => $content
        ]
        );

        $broadcasts = [
            ['channel' => 'emails', 'data' => $user, 'event' => 'UpdateEmails'],
        ];

        BroadcastJob::dispatch($broadcasts);
    }
}
