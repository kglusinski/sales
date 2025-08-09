<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

interface Promotion
{
    /**
     * Calculates discount for the given cart.
     */
    public function discount(Cart $cart): Money;

    /**
     * Identifier/name of the promotion.
     */
    public function name(): string;
}
