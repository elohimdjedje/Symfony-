<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfilController extends AbstractController
{
    #[Route('/profil', name: 'profil_index')]
    public function index(): Response
    {
        return $this->render('profil/index.html.twig', [
            'prenom' => 'Lucie',
            'age' => 30,
            'Inscription' => new \DateTime('2023-06-01'),
            // le "\" avant DateTime est pour indiquer qu'on utilise la classe globale DateTime, issue de PHP classique
        ]);
    }
}
