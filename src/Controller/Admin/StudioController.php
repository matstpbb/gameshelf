<?php

namespace App\Controller\Admin;

use App\Entity\Studio;
use App\Form\StudioType;
use App\Repository\StudioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/studio')]
final class StudioController extends AbstractController
{
    #[Route('', name: 'app_admin_studio_index', methods: ['GET'])]
    public function index(StudioRepository $studioRepository): Response
    {
        return $this->render('admin/studio/index.html.twig', [
            'studios' => $studioRepository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    // Une seule action pour l'ajout et la modification : $studio vaut null si Doctrine n'a rien trouvé.
    #[Route('/new', name: 'app_admin_studio_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_studio_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function form(?Studio $studio, Request $request, EntityManagerInterface $entityManager): Response
    {
        // L'adresse contient un id, mais il ne correspond à rien : erreur 404.
        if (null === $studio && $request->attributes->has('id')) {
            throw $this->createNotFoundException('Studio introuvable');
        }

        // Ajout : on crée un nouvel objet. Modification : on garde celui trouvé par Doctrine.
        $studio ??= new Studio();

        $form = $this->createForm(StudioType::class, $studio);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($studio);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_studio_index');
        }

        return $this->render('admin/studio/form.html.twig', [
            'form' => $form,
        ]);
    }

    // Doctrine cherche l'élément grâce à l'id de l'adresse. S'il n'existe pas, $studio vaut null
    // et le template affiche « introuvable ».
    #[Route('/{id}', name: 'app_admin_studio_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Studio $studio): Response
    {
        return $this->render('admin/studio/show.html.twig', [
            'studio' => $studio,
        ]);
    }
}
