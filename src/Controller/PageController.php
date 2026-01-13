<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/a-propos', name: 'app_about')]
    public function about(): Response
    {
        return new Response('Page à propos');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('page/contact.html.twig');
    }

    #[Route('/services', name: 'app_services')]
    public function services(): JsonResponse
    {
        return $this->json([
            'services' => [
                'web' => 'Développement web',
                'mobile' => 'Développement mobile',
                'design' => 'Design graphique'
            ]
        ]);
    }

   

}