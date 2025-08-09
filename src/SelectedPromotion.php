<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class SelectedPromotion
{
    public function __construct(
        public readonly string $promotionName,
        public readonly Money $discount
    ) {
    }
}
