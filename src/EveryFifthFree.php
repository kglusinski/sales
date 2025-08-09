<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class EveryFifthFree implements Promotion
{
    public function __construct(private readonly string $name = 'every_fifth_free') {}

    public function discount(Cart $cart): Money
    {
        $discount = Money::fromInt(0);
        foreach ($cart->lines() as $line) {
            $freeCount = intdiv($line->quantity, 5); // every 5th is free
            if ($freeCount > 0) {
                $discount = $discount->add($line->product->unitPrice->mul($freeCount));
            }
        }
        return $discount;
    }

    public function name(): string
    {
        return $this->name;
    }
}
