<?php

namespace App\Service\Cart;

use App\Entity\Product;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use App\Service\Cart\CartInterface;

class SessionCart implements CartInterface
{
    private SessionInterface $session;

    public function __construct(SessionInterface $session)
    {
        $this->session = $session;
    }

    /**
     * Get cart from session
     */
    public function getCart(): array
    {
        return $this->session->get('cart', []);
    }

    /**
     * Add product to cart
     */
    public function add(Product $product, int $quantity = 1): void
    {
        $cart = $this->getCart();
        $id = $product->getId();

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }

        $this->session->set('cart', $cart);
    }

    /**
     * Remove product from cart
     */
    public function remove(Product $product): void
    {
        $cart = $this->getCart();

        unset($cart[$product->getId()]);

        $this->session->set('cart', $cart);
    }

    /**
     * Clear cart
     */
    public function clearCart(): void
    {
        $this->session->remove('cart');
    }

    /**
     * Calculate total
     */
    public function getTotal(): float
    {
        $total = 0;

        foreach ($this->getCart() as $item) {
            $total += $item['product']->getPrice() * $item['quantity'];
        }

        return $total;
    }
}