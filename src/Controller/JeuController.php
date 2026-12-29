<?php

namespace App\Controller;

use App\Entity\Jeu;
use App\Repository\ExemplaireRepository;
use App\Repository\JeuRepository;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JeuController extends AbstractController
{
    #[Route('/jeux', name: 'app_jeu_index', methods: ['GET'])]
    public function index(Request $request, JeuRepository $jeuRepository): Response
    {
        // Pagerfanta lit seulement les 20 jeux de la page demandée (?page=2 dans l'adresse).
        $jeux = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($jeuRepository->findAllOrderedByTitre()),
            $request->query->getInt('page', 1),
            20
        );

        return $this->render('jeu/index.html.twig', [
            'jeux' => $jeux,
        ]);
    }

    // \d+ : l'identifiant ne peut contenir que des chiffres, sinon la route ne correspond pas (404).
    #[Route('/jeux/{id}', name: 'app_jeu_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Jeu $jeu, ExemplaireRepository $exemplaireRepository): Response
    {
        return $this->render('jeu/show.html.twig', [
            'jeu' => $jeu,
            // Seulement les exemplaires en vente : le tri est fait par le repository.
            'exemplaires' => $jeu ? $exemplaireRepository->findEnVenteByJeu($jeu) : [],
        ]);
    }
}
