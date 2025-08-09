<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class Cart
{
    /** @var array<string, CartLine> keyed by SKU */
    private array $lines = [];

    public function add(Product $product, int $quantity = 1): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be positive');
        }
        $sku = $product->sku;
        if (!isset($this->lines[$sku])) {
            $this->lines[$sku] = new CartLine($product, 0);
        }
        $this->lines[$sku] = $this->lines[$sku]->withAddedQuantity($quantity);
    }

    /** @return CartLine[] */
    public function lines(): array
    {
        return array_values($this->lines);
    }

    public function subtotal(): Money
    {
        $sum = Money::fromInt(0);
        foreach ($this->lines as $line) {
            $sum = $sum->add($line->lineTotal());
        }
        return $sum;
    }
}

final class CartLine
{
    public function __construct(
        public readonly Product $product,
        public readonly int $quantity
    ) {
        if ($quantity < 0) {
            throw new \InvalidArgumentException('Quantity cannot be negative');
        }
    }

    public function withAddedQuantity(int $quantity): self
    {
        return new self($this->product, $this->quantity + $quantity);
    }

    public function lineTotal(): Money
    {
        return $this->product->unitPrice->mul($this->quantity);
    }
}
