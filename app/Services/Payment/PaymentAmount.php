<?php

namespace App\Services\Payment;

class PaymentAmount
{
    public static function matches(int $expected, mixed $received): bool
    {
        if (! is_string($received) && ! is_int($received)) {
            return false;
        }

        $amount = (string) $received;
        if (! preg_match('/^(0|[1-9][0-9]*)(?:\.0{1,2})?$/D', $amount)) {
            return false;
        }

        return (int) strtok($amount, '.') === $expected;
    }
}
