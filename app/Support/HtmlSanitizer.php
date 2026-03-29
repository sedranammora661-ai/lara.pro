<?php

namespace App\Support;
use Mews\Purifier\Facades\Purifier;
class HtmlSanitizer{
    public static function sanitize(?string $html):? string{
        if($html === null){
            return null ;
        }
        return Purifier::clean($html,'richtext');
    }
}
