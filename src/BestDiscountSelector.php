<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

/**
 * Picks promotion giving the highest discount. Tie-breaker: first in provided order.
 */
final class BestDiscountSelector implements PromotionSelector
{
    public function select(Cart $cart, array $promotions): ?SelectedPromotion
    {
        $best = null;
        $bestAmount = -1; // force any non-negative to win
        foreach ($promotions as $promotion) {
            $discount = $promotion->discount($cart);
            $amount = $discount->amount();
            if ($amount > $bestAmount) {
                $bestAmount = $amount;
                if ($amount > 0) {
                    $best = new SelectedPromotion($promotion->name(), $discount);
                } else {
                    $best = null;
                }
            }
        }
        return $best;
    }
}
