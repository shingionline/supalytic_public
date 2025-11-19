<?php 

namespace App\Helpers;

class Format
{
    public static function ul($lines)
    {
        $start  = '<ul style="font-size:1rem;">';
        $inside = null;
        $end    = '</ul>';

        foreach ($lines as $line)
        {
            $inside .= '<li>'.$line.'</li>';
        }

        return $start . $inside . $end;
    }

    public static function button($text, $url)
    {
        return '<div style="margin:.8rem 0 1.2rem 0;"><a href="'.$url.'" style="color:#fff;background-color:#0c0c0c;border-color:#0c0c0c;box-shadow:none;border-radius:0.4rem!important;padding:.6rem 1.6rem;font-size:1rem;font-weight:400;text-decoration:none;" target="_blank">'.$text.'</a></div>';
    }

    public static function paragraph($text)
    {
        return '<div style="padding-bottom:0.7rem;font-size:1rem;">'.$text.'</div>';
    }

    public static function paragraph_no_padding($text)
    {
        return '<div style="font-size:1rem;">'.$text.'</div>';
    }

}