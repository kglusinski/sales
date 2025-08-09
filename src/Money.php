<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

/**
 * Simple value object to represent money in grosze (integer, PLN cents).
 * Avoids floating point issues. Immutable.
 */
final class Money
{
    private int $amount; // in grosze

    private function __construct(int $amount)
    {
        $this->amount = $amount;
    }

    public static function fromInt(int $amount): self
    {
        return new self($amount);
    }

    public static function fromPln(float $pln): self
    {
        return new self((int) round($pln * 100));
    }

    public function amount(): int
    {
        return $this->amount;
    }

    public function add(self $other): self
    {
        return new self($this->amount + $other->amount);
    }

    public function sub(self $other): self
    {
        return new self($this->amount - $other->amount);
    }

    public function mul(int $multiplier): self
    {
        return new self($this->amount * $multiplier);
    }

    public function percent(int $percent): self
    {
        return new self((int) floor($this->amount * $percent / 100));
    }

    public function max(self $other): self
    {
        return ($this->amount >= $other->amount) ? $this : $other;
    }

    public function toPlnString(): string
    {
        $value = number_format($this->amount / 100, 2, '.', '');
        return $value;
    }
}
