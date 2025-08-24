<?php

namespace App\Helpers;

class CurrencyHelper
{
    public static function formatPrice($price)
    {
        return number_format($price) . ' DA';
    }
}
