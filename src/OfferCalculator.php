<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class OfferCalculator
{
    /** @param Promotion[] $promotions */
    public function __construct(private readonly array $promotions)
    {
    }

    public function present(Cart $cart): Offer
    {
        $subtotal = $cart->subtotal();
        $bestDiscount = Money::fromInt(0);
        $bestName = null;
        foreach ($this->promotions as $promotion) {
            $d = $promotion->discount($cart);
            if ($d->amount() > $bestDiscount->amount()) {
                $bestDiscount = $d;
                $bestName = $promotion->name();
            }
        }
        $total = $subtotal->sub($bestDiscount);
        return new Offer($subtotal, $bestDiscount, $total, $bestName);
    }
}
