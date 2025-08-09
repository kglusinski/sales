<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class TenPercentOverThreshold implements Promotion
{
    private const THRESHOLD_GROSZE = 10000; // 100 PLN in grosze

    public function __construct(private readonly string $name = 'ten_percent_over_100') {}

    public function discount(Cart $cart): Money
    {
        $subtotal = $cart->subtotal();
        if ($subtotal->amount() > self::THRESHOLD_GROSZE) { // strictly greater than 100 PLN
            return $subtotal->percent(10);
        }
        return Money::fromInt(0);
    }

    public function name(): string
    {
        return $this->name;
    }
}
