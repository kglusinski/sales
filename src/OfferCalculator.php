<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

final class OfferCalculator
{
    /** @param Promotion[] $promotions */
    public function __construct(
        private readonly array $promotions,
        private readonly ?PromotionSelector $selector = null
    ) {
    }

    public function present(Cart $cart): Offer
    {
        $subtotal = $cart->subtotal();
        $selector = $this->selector ?? new BestDiscountSelector();

        $selected = $selector->select($cart, $this->promotions);
        $bestDiscount = $selected ? $selected->discount : Money::fromInt(0);
        $bestName = $selected ? $selected->promotionName : null;

        $total = $subtotal->sub($bestDiscount);

        $breakdown = [];
        if ($bestName !== null) {
            $breakdown[] = new DiscountLine($bestName, $bestDiscount);
        }

        return new Offer($subtotal, $bestDiscount, $total, $bestName, $breakdown);
    }
}
