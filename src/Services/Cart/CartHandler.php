<?php

namespace App\Service\Cart;

use App\Entity\Product;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class CartHandler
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
     * Remove product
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
     * Get total price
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