<?php

declare(strict_types=1);

namespace CatalogueData;

final class Price
{
    public static function format(int $cents): string
    {
        return sprintf("%d.%02d", intdiv($cents, 100), $cents % 100);
    }

    /** Convert a validated, non-negative decimal amount to cents. */
    public static function cents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode(".", $amount, 2), 2, "");
        return (int) $whole * 100 + (int) str_pad($fraction, 2, "0");
    }
}
