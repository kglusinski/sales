<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class DiscountLine
{
    public function __construct(
        public readonly string $promotionName,
        public readonly Money $amount
    ) {
    }
}
