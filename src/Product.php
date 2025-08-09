<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class Product
{
    public function __construct(
        public readonly string $sku,
        public readonly string $name,
        public readonly Money $unitPrice
    ) {
    }
}
