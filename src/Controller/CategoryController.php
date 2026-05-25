<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CategoryController extends AbstractController
{
    #[Route('/category', name: 'categories')]
    public function index(CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();

        return $this->render('/main/browse_categories.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/product/category/{id}', name: 'products_by_category')]
    public function productsByCategory(Category $category): Response
    {
        $products = $category->getProducts();

        return $this->render('main/products_by_category.html.twig', [
            'products' => $products,
            'category' => $category,
        ]);
    }

}