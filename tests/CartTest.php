<?php

declare(strict_types=1);

namespace Kglusinski\Sales\Tests;

use Kglusinski\Sales\Cart;
use Kglusinski\Sales\Money;
use Kglusinski\Sales\Product;
use PHPUnit\Framework\TestCase;

final class CartTest extends TestCase
{
    public function test_add_products_and_subtotal(): void
    {
        $cart = new Cart();
        $apple = new Product('SKU1', 'Apple', Money::fromPln(2.50)); // 2.50 PLN
        $candy = new Product('SKU2', 'Candy', Money::fromPln(1.00)); // 1.00 PLN

        $cart->add($apple, 2); // 5.00
        $cart->add($candy, 3); // 3.00

        $this->assertSame(800, $cart->subtotal()->amount());
    }
}
