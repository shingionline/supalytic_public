<?php 

namespace App\Helpers;

use DateTime;

class ChannelHelper
{
    public static function ageInMonths($started)
    {
        $date = new DateTime($started);
        $now  = new DateTime();
        $interval = $date->diff($now);
        return $interval->m + ($interval->y * 12) + 1;
    }

    public static function subscriberRate($subscribers, $videos)
    {
        return ($videos > 0) ? $subscribers / $videos : 0;
    }

    public static function rank($subscriberRate, $months)
    {
        return $subscriberRate / ($months * $months * $months) * 10;
    }
}