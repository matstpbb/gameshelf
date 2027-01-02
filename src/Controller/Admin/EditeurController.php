<?php

namespace App\Controller\Admin;

use App\Entity\Editeur;
use App\Form\EditeurType;
use App\Repository\EditeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/editeur')]
final class EditeurController extends AbstractController
{
    #[Route('', name: 'app_admin_editeur_index', methods: ['GET'])]
    public function index(Request $request, EditeurRepository $editeurRepository): Response
    {
        $editeurs = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($editeurRepository->findAllOrderedByNom()),
            $request->query->getInt('page', 1),
            20
        );

        return $this->render('admin/editeur/index.html.twig', [
            'editeurs' => $editeurs,
        ]);
    }

    // Une seule action pour l'ajout et la modification : $editeur vaut null si Doctrine n'a rien trouvé.
    #[Route('/new', name: 'app_admin_editeur_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_editeur_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function form(?Editeur $editeur, Request $request, EntityManagerInterface $entityManager): Response
    {
        // L'adresse contient un id, mais il ne correspond à rien : erreur 404.
        if (null === $editeur && $request->attributes->has('id')) {
            throw $this->createNotFoundException('Éditeur introuvable');
        }

        // Le droit demandé n'est pas le même pour un ajout et pour une modification. Sinon : erreur 403.
        $this->denyAccessUnlessGranted(null === $editeur ? 'ROLE_AJOUT_JEU' : 'ROLE_EDITION_JEU');

        // Ajout : on crée un nouvel objet. Modification : on garde celui trouvé par Doctrine.
        $editeur ??= new Editeur();

        $form = $this->createForm(EditeurType::class, $editeur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($editeur);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_editeur_index');
        }

        return $this->render('admin/editeur/form.html.twig', [
            'form' => $form,
        ]);
    }

    // Doctrine cherche l'élément grâce à l'id de l'adresse. S'il n'existe pas, $editeur vaut null
    // et le template affiche « introuvable ».
    #[Route('/{id}', name: 'app_admin_editeur_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Editeur $editeur): Response
    {
        return $this->render('admin/editeur/show.html.twig', [
            'editeur' => $editeur,
        ]);
    }
}
