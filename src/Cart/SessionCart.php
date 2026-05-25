<?php

namespace App\Cart;

use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private $session;

    public function __construct(
        RequestStack $requestStack
    )
    {
        $this->session = $requestStack
            ->getSession();
    }

    public function add(
        int $productId,
        int $quantity
    ): void
    {
        $cart = $this->session
            ->get('cart', []);

        if (isset($cart[$productId])) {

            $cart[$productId] += $quantity;

        } else {

            $cart[$productId] = $quantity;
        }

        $this->session
            ->set('cart', $cart);
    }

    public function remove(
        int $productId
    ): void
    {
        $cart = $this->session
            ->get('cart', []);

        unset($cart[$productId]);

        $this->session
            ->set('cart', $cart);
    }

    public function getCart(): array
    {
        return $this->session
            ->get('cart', []);
    }

    public function clear(): void
    {
        $this->session
            ->remove('cart');
    }
}
