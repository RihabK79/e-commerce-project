<?php

namespace App\Service\Cart;

use App\Entity\Product;

interface CartInterface
{
    
    public function add(Product $product, int $quantity = 1): void;

    public function remove(Product $product): void;

    public function getCart(): array;

    public function clearCart(): void;

    public function getTotal(): float;
}