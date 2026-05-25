<?php

namespace App\Controller;

use App\Cart\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'cart')]
    public function index(
        CartHandler $cartHandler
    ): Response
    {
        $cart = $cartHandler->getCart();

        return $this->render(
            'main/cart.html.twig',
            [
                'cart' => $cart
            ]
        );
    }

    #[Route(
        '/cart/add/{id}',
        name: 'cart_add',
        methods: ['POST']
    )]
    public function add(
        int $id,
        Request $request,
        CartHandler $cartHandler
    ): Response
    {
        $quantity = $request
            ->request
            ->get('quantity', 1);

        $cartHandler->addProduct(
            $id,
            $quantity
        );

        return $this->redirectToRoute('cart');
    }

    #[Route(
        '/cart/remove/{id}',
        name: 'cart_remove'
    )]
    public function remove(
        int $id,
        CartHandler $cartHandler
    ): Response
    {
        $cartHandler->removeProduct($id);

        return $this->redirectToRoute('cart');
    }

    #[Route(
        '/cart/clear',
        name: 'cart_clear'
    )]
    public function clear(
        CartHandler $cartHandler
    ): Response
    {
        $cartHandler->clearCart();

        return $this->redirectToRoute('cart');
    }
}
