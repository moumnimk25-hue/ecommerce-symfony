<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Product;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    // ========================
    // PAGE ACCUEIL
    // ========================

    #[Route('/', name: 'home')]
    public function home(): Response
    {
        return $this->render('main/index.html.twig');
    }

    // ========================
    // PROFILE
    // ========================

    #[Route('/profile', name: 'profile')]
    public function profile(): Response
    {
        return $this->render('main/profile.html.twig');
    }

    // ========================
    // CATÉGORIES
    // ========================

    #[Route('/categories', name: 'categories')]
    public function categories(
        CategoryRepository $categoryRepository
    ): Response {

        $categories = $categoryRepository->findAll();

        return $this->render(
            'main/browse_categories.html.twig',
            [
                'categories' => $categories,
            ]
        );
    }

    // ========================
    // PRODUITS PAR CATÉGORIE
    // ========================

    #[Route(
        '/category/{id}/products',
        name: 'products_by_category'
    )]
    public function productsByCategory(
        Category $category
    ): Response {

        return $this->render(
            'main/products_by_category.html.twig',
            [
                'category' => $category,
                'products' => $category->getProducts(),
            ]
        );
    }

    // ========================
    // DÉTAILS PRODUIT
    // ========================

    #[Route('/product/{id}', name: 'product_details')]
    public function productDetails(
        Product $product
    ): Response {

        return $this->render(
            'main/product_details.html.twig',
            [
                'product' => $product,
            ]
        );
    }
}
