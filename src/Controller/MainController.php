<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    
    #[Route('/login', name: 'login')]
    public function login()
    {
        return $this->render('main/login.html.twig');
    }

    #[Route('/profile', name: 'profile')]
    public function profile()
    {
        return $this->render('main/profile.html.twig');
    }

    #[Route('/', name: 'home')]
    public function index(): Response
    {
        return $this->render('main/index.html.twig');
    }


    #[Route('/cart', name: 'cart')]
    public function cart()
    {
        return $this->render('main/cart.html.twig');
    }

    
    }
