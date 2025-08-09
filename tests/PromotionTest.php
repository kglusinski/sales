<?php

declare(strict_types=1);

namespace Kglusinski\Sales\Tests;

use Kglusinski\Sales\Cart;
use Kglusinski\Sales\Money;
use Kglusinski\Sales\OfferCalculator;
use Kglusinski\Sales\Product;
use Kglusinski\Sales\EveryFifthFree;
use Kglusinski\Sales\TenPercentOverThreshold;
use PHPUnit\Framework\TestCase;

final class PromotionTest extends TestCase
{
    public function test_every_fifth_free_promo(): void
    {
        $cart = new Cart();
        $candy = new Product('CND', 'Candy', Money::fromPln(1.00));
        $cart->add($candy, 5); // subtotal 5 PLN

        $calc = new OfferCalculator([new EveryFifthFree(), new TenPercentOverThreshold()]);
        $offer = $calc->present($cart);

        $this->assertSame(500, $offer->subtotal->amount());
        $this->assertSame(100, $offer->discount->amount());
        $this->assertSame(400, $offer->total->amount());
        $this->assertSame('every_fifth_free', $offer->appliedPromotion);
    }

    public function test_ten_percent_over_100_promo(): void
    {
        $cart = new Cart();
        $item = new Product('BIG', 'Big', Money::fromPln(101.00));
        $cart->add($item, 1); // 101 PLN

        $calc = new OfferCalculator([new EveryFifthFree(), new TenPercentOverThreshold()]);
        $offer = $calc->present($cart);

        $this->assertSame(10100, $offer->subtotal->amount());
        $this->assertSame(1010, $offer->discount->amount());
        $this->assertSame(9090, $offer->total->amount());
        $this->assertSame('ten_percent_over_100', $offer->appliedPromotion);
    }

    public function test_threshold_exactly_100_no_percent_discount(): void
    {
        $cart = new Cart();
        $item = new Product('EQ', 'Equal', Money::fromPln(100.00));
        $cart->add($item, 1); // exactly 100 PLN, should NOT apply percent promo

        $calc = new OfferCalculator([new EveryFifthFree(), new TenPercentOverThreshold()]);
        $offer = $calc->present($cart);

        $this->assertSame(10000, $offer->subtotal->amount());
        $this->assertSame(0, $offer->discount->amount());
        $this->assertSame(10000, $offer->total->amount());
        $this->assertNull($offer->appliedPromotion);
    }

    public function test_best_of_two_promotions_applies(): void
    {
        $cart = new Cart();
        // Create a case where both promos are eligible and 10% is better than 1 free item
        $candy = new Product('CND', 'Candy', Money::fromPln(20.00)); // 20 PLN each
        $cart->add($candy, 5); // subtotal 100 PLN, every_fifth_free => 20 PLN discount, percent should NOT apply at 100

        $calc = new OfferCalculator([new EveryFifthFree(), new TenPercentOverThreshold()]);
        $offer = $calc->present($cart);

        $this->assertSame(10000, $offer->subtotal->amount());
        $this->assertSame(2000, $offer->discount->amount());
        $this->assertSame(8000, $offer->total->amount());
        $this->assertSame('every_fifth_free', $offer->appliedPromotion);

        // Now push over threshold so both eligible and compare discounts
        $cart2 = new Cart();
        $cart2->add($candy, 6); // subtotal 120 PLN; fifth free => 1 free = 20 PLN; 10% => 12 PLN; best is 20 PLN
        $offer2 = (new OfferCalculator([new EveryFifthFree(), new TenPercentOverThreshold()]))->present($cart2);

        $this->assertSame(12000, $offer2->subtotal->amount());
        $this->assertSame(2000, $offer2->discount->amount());
        $this->assertSame(10000, $offer2->total->amount());
        $this->assertSame('every_fifth_free', $offer2->appliedPromotion);
    }
}
