<?php

namespace App\Cart;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    private CartInterface $cart;

    public function __construct(
        #[Autowire(service: SessionCart::class)]
        CartInterface $cart
    )
    {
        $this->cart = $cart;
    }

    public function addProduct(int $productId, int $quantity): void
    {
        $this->cart->add($productId, $quantity);
    }

    public function removeProduct(int $productId): void
    {
        $this->cart->remove($productId);
    }

    public function getCart(): array
    {
        return $this->cart->getCart();
    }

    public function clearCart(): void
    {
        $this->cart->clear();
    }
}
