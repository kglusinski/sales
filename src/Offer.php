<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class Offer
{
    public function __construct(
        public readonly Money $subtotal,
        public readonly Money $discount,
        public readonly Money $total,
        public readonly ?string $appliedPromotion
    ) {
    }
}
