<?php

namespace App\Cart;

class ApiCart implements CartInterface
{
    public function add(int $productId, int $quantity): void
    {
        dd('API add');
    }

    public function remove(int $productId): void
    {
        dd('API remove');
    }

    public function getCart(): array
    {
        dd('API get cart');
    }

    public function clear(): void
    {
        dd('API clear');
    }
}
