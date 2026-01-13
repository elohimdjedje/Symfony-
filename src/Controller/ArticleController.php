<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

use App\Repository\ArticleRepository;
use App\Entity\Article;
use App\Form\ArticleType;

#[Route('/articles')]
#[IsGranted('ROLE_USER')]
final class ArticleController extends AbstractController
{
    #[Route('/', name: 'article_index')]
    public function index(
        ArticleRepository $articleRepo
    ): Response
    {

        $articles = $articleRepo->findAll();

        // $articles = [
        //     ['title' => 'Premier article', 'auteur' => 'Alice'],
        //     ['title' => 'Deuxième article', 'auteur' => 'Bob'],
        //     ['title' => 'Troisième article', 'auteur' => 'Charlie'],
        // ];


        return $this->render('article/index.html.twig', [
            'articles' => $articles,
        ]);
    }

    #[Route('/new', name: 'article_new')]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $em->persist($article);
            $em->flush();
            return $this->redirectToRoute('article_index');
        }

        return $this->render('article/new.html.twig', [
            'form' => $form
        ]);
    }

    // Modifier un article existant
    #[Route('/{id}/edit', name: 'article_edit')]
    public function edit(
        Request $request,
        Article $article,
        EntityManagerInterface $em
    ): Response
    {
        $form = $this->createForm(ArticleType::class, $article, [
            'is_edit' => true
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Article modifié avec succès !');
            return $this->redirectToRoute('article_show', ['id' => $article->getId()]);
        }

        return $this->render('article/edit.html.twig', [
            'article' => $article,
            'form' => $form
        ]);
    }

    // Supprimer un article (méthode POST uniquement pour sécurité)
    #[Route('/{id}/delete', name: 'article_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Article $article,
        EntityManagerInterface $em
    ): Response
    {
        // Vérification du token CSRF pour la sécurité
        if ($this->isCsrfTokenValid('delete'.$article->getId(), $request->request->get('_token'))) {
            $em->remove($article);
            $em->flush();
            $this->addFlash('success', 'Article supprimé avec succès !');
        }
        return $this->redirectToRoute('article_index');
    }

    // on met toujours les wildcards '/{}' à la fin des routes 

    #[Route('/{id}', name: 'article_show')]
    public function show(
        Article $article
        ): Response
    {
        return $this->render('article/show.html.twig', [
            'article' => $article,
        ]);
    }


}
