<?php

namespace App\Helpers;

class NotificationHelper
{
    public static function getLanguage($titles, $lang)
    {
        foreach ($titles as $value) {
            if ($value->language === $lang) {
                return $value->text;
            }
        }

        return '';
    }
}
