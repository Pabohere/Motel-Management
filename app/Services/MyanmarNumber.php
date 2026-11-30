<?php

namespace App\Services;

final class MyanmarNumber
{
    public static function format(int|float $amount, int $decimals = 0): string
    {
        return strtr(number_format($amount, $decimals), [
            '0' => '၀', '1' => '၁', '2' => '၂', '3' => '၃', '4' => '၄',
            '5' => '၅', '6' => '၆', '7' => '၇', '8' => '၈', '9' => '၉',
        ]);
    }
}
