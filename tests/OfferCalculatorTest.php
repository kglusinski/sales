<?php

declare(strict_types=1);

namespace Kglusinski\Sales\Tests;

use Kglusinski\Sales\Cart;
use Kglusinski\Sales\Money;
use Kglusinski\Sales\OfferCalculator;
use Kglusinski\Sales\Product;
use Kglusinski\Sales\Promotion;
use PHPUnit\Framework\TestCase;

final class OfferCalculatorTest extends TestCase
{
    public function test_present_returns_zero_discount_when_no_promotions(): void
    {
        $cart = new Cart();
        $item = new Product('A', 'A', Money::fromPln(10));
        $cart->add($item, 2); // 20 PLN

        $calc = new OfferCalculator([]);
        $offer = $calc->present($cart);

        $this->assertSame(2000, $offer->subtotal->amount());
        $this->assertSame(0, $offer->discount->amount());
        $this->assertSame(2000, $offer->total->amount());
        $this->assertNull($offer->appliedPromotion);
    }

    public function test_present_with_empty_cart(): void
    {
        $cart = new Cart();
        $calc = new OfferCalculator([]);
        $offer = $calc->present($cart);

        $this->assertSame(0, $offer->subtotal->amount());
        $this->assertSame(0, $offer->discount->amount());
        $this->assertSame(0, $offer->total->amount());
        $this->assertNull($offer->appliedPromotion);
    }

    public function test_present_selects_best_discount_between_promotions(): void
    {
        $cart = new Cart();
        $item = new Product('B', 'B', Money::fromPln(50)); // 50 PLN
        $cart->add($item, 3); // subtotal 150 PLN (15000)

        // Promo1: flat 10 PLN
        $promo1 = new class implements Promotion {
            public function discount(Cart $cart): Money { return Money::fromPln(10); }
            public function name(): string { return 'flat_10'; }
        };
        // Promo2: 10% of subtotal (should be 15 PLN)
        $promo2 = new class implements Promotion {
            public function discount(Cart $cart): Money { return $cart->subtotal()->percent(10); }
            public function name(): string { return 'percent_10'; }
        };

        $calc = new OfferCalculator([$promo1, $promo2]);
        $offer = $calc->present($cart);

        $this->assertSame(15000, $offer->subtotal->amount());
        $this->assertSame(1500, $offer->discount->amount());
        $this->assertSame(13500, $offer->total->amount());
        $this->assertSame('percent_10', $offer->appliedPromotion);
    }
}
