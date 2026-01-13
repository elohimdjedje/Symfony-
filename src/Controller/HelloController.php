<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HelloController extends AbstractController
{
    #[Route('/', name: 'hello_index')]
    public function index(): Response
    {
        return $this->render('hello/index.html.twig', 
        [
            'prenom' => 'Mickael Elohim',
            'date' => (new \DateTime())->format('d/m/Y H:i:s'),
        ]);
    }

    // #[Route('/', name: 'app_accueil')]
    // public function home(): Response
    // {
    //     return $this->render('hello/index.html.twig', [
    //         'nom' => 'Dupont',
            
    //     ]);
    // }
}
