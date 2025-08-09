# Kglusinski Sales

Symboliczny moduł Sales (PHP, Composer) realizujący podstawowe funkcje koszyka i promocje:
- dodawanie produktów do koszyka
- prezentowanie oferty (subtotal, rabat, total, nazwa promocji)
- co 5-ty produkt tego samego typu gratis
- 10% rabatu powyżej 100 PLN (gdy wartość koszyka > 100.00)
- promocje nie łączą się – stosowana jest ta, która daje większy rabat

## Wymagania
- PHP >= 8.1
- Composer

## Instalacja (w repo lokalnym)
```bash
composer install
```

## Testy
```bash
composer test
```

## Statyczna analiza (PHPStan)
```bash
composer stan
```

## Szybki przykład użycia
```php
use Kglusinski\Sales\{Money, Product, Cart, OfferCalculator, EveryFifthFree, TenPercentOverThreshold};

$cart = new Cart();
$candy = new Product('CND', 'Candy', Money::fromPln(1.00));
$cart->add($candy, 5); // 5 x 1 PLN, co 5-ty gratis => 1 PLN rabatu

$calculator = new OfferCalculator([
    new EveryFifthFree(),
    new TenPercentOverThreshold(),
]);

$offer = $calculator->present($cart);
// $offer->subtotal->amount() === 500 (grosze)
// $offer->discount->amount() === 100
// $offer->total->amount() === 400
// $offer->appliedPromotion === 'every_fifth_free'

## Selektor promocji i breakdown

Oferta wybiera jedną, najlepszą promocję za pomocą selektora. Domyślnie używany jest `BestDiscountSelector`,
który wybiera promocję o najwyższym rabacie (przy remisie wygrywa pierwsza na liście przekazanej do `OfferCalculator`).

Możesz jawnie podać selektor lub zaimplementować własny (`PromotionSelector`):

```php
use Kglusinski\Sales\{OfferCalculator, EveryFifthFree, TenPercentOverThreshold, BestDiscountSelector};

$selector = new BestDiscountSelector(); // opcjonalne, to jest domyślny
$calc = new OfferCalculator([
    new EveryFifthFree(),
    new TenPercentOverThreshold(),
], $selector);
```

`Offer` zawiera również `breakdown` – listę linii rabatowych (`DiscountLine`),
które pozwalają zaprezentować zastosowaną promocję i jej kwotę:

```php
foreach ($offer->breakdown as $line) {
    // $line->promotionName (string)
    // $line->amount (Money)
}
```

## Licencja
MIT
