<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AboutController extends AbstractController
{
    // Priority keeps this ahead of the catch-all /{service} route.
    #[Route('/za-men', name: 'app_about', priority: 1)]
    public function index(): Response
    {
        return $this->render('about/index.html.twig');
    }
}
