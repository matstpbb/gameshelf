<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JeuController extends AbstractController
{
    #[Route('/jeux', name: 'app_jeu_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('jeu/index.html.twig');
    }

    // \d+ : l'identifiant ne peut contenir que des chiffres, sinon la route ne correspond pas (404).
    #[Route('/jeux/{id}', name: 'app_jeu_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        return $this->render('jeu/show.html.twig', [
            'id' => $id,
        ]);
    }
}
