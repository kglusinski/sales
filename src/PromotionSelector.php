<?php

declare(strict_types=1);

namespace Kglusinski\Sales;

/**
 * Strategy for selecting which promotion to apply.
 */
interface PromotionSelector
{
    /**
     * @param Promotion[] $promotions
     * @return SelectedPromotion|null Null when no promotion provides a positive discount
     */
    public function select(Cart $cart, array $promotions): ?SelectedPromotion;
}
