<?php

namespace App\Support;

/**
 * Single place where amounts become text, so every screen shows the same
 * Rupiah format.
 */
final class Money
{
    public static function rupiah(float|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
