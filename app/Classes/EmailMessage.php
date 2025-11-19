<?php

namespace App\Classes;

use App\Helpers\Format;

class EmailMessage
{
    protected $button_text;
    protected $button_url;

    public function getMessage($button_text, $button_url)
    {
        $this->button_text = $button_text;
        $this->button_url  = $button_url;
        return $this->email();
    }

    public function email()
    {
        return 
        Format::paragraph('Dear business owner,') . 
        Format::paragraph('Are you frustrated by the increasing cost and complexity of advertising on Google and Facebook?') . 
        Format::paragraph('Supalytic offers a simple and affordable advertising platform which is used by thousands of businesses like yours to reach more customers.') . 
        Format::paragraph_no_padding('Here&#39;s what you get:-') . 
        Format::ul([
            'Unlimited views',
            'Unlimited clicks',
            'Country targeting',
            'Ads management dashboard',
            '14 day free trial'
        ]) . 
        Format::paragraph('Click the button to learn more.') . 
        Format::button($this->button_text, $this->button_url);
    }

}
