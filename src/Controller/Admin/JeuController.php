<?php

namespace App\Controller\Admin;

use App\Entity\Jeu;
use App\Form\JeuType;
use App\Repository\JeuRepository;
use App\Security\Voter\JeuVoter;
use Doctrine\ORM\EntityManagerInterface;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/jeu')]
final class JeuController extends AbstractController
{
    #[Route('', name: 'app_admin_jeu_index', methods: ['GET'])]
    public function index(Request $request, JeuRepository $jeuRepository): Response
    {
        $jeux = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($jeuRepository->findAllOrderedByTitre()),
            $request->query->getInt('page', 1),
            20
        );

        return $this->render('admin/jeu/index.html.twig', [
            'jeux' => $jeux,
        ]);
    }

    // Une seule action pour l'ajout et la modification : $jeu vaut null si Doctrine n'a rien trouvé.
    #[Route('/new', name: 'app_admin_jeu_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_jeu_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function form(?Jeu $jeu, Request $request, EntityManagerInterface $entityManager): Response
    {
        // L'adresse contient un id, mais il ne correspond à rien : erreur 404.
        if (null === $jeu && $request->attributes->has('id')) {
            throw $this->createNotFoundException('Jeu introuvable');
        }

        if (null === $jeu) {
            // Ajout : on crée un nouveau jeu, et son créateur est l'utilisateur connecté.
            $this->denyAccessUnlessGranted('ROLE_AJOUT_JEU');
            $jeu = new Jeu();
            $jeu->setCreatedBy($this->getUser());
        } elseif (!$this->isGranted('ROLE_EDITION_JEU')) {
            // Modification sans ROLE_EDITION_JEU : seul le Voter peut accorder l'accès, au créateur du jeu.
            $this->denyAccessUnlessGranted(JeuVoter::IS_CREATOR, $jeu);
        }

        $form = $this->createForm(JeuType::class, $jeu);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($jeu);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_jeu_index');
        }

        return $this->render('admin/jeu/form.html.twig', [
            'form' => $form,
        ]);
    }

    // Doctrine cherche l'élément grâce à l'id de l'adresse. S'il n'existe pas, $jeu vaut null
    // et le template affiche « introuvable ».
    #[Route('/{id}', name: 'app_admin_jeu_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Jeu $jeu): Response
    {
        return $this->render('admin/jeu/show.html.twig', [
            'jeu' => $jeu,
        ]);
    }
}
