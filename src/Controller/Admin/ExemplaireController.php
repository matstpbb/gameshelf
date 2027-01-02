<?php

namespace App\Controller\Admin;

use App\Entity\Exemplaire;
use App\Form\ExemplaireType;
use App\Repository\ExemplaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/exemplaire')]
final class ExemplaireController extends AbstractController
{
    #[Route('', name: 'app_admin_exemplaire_index', methods: ['GET'])]
    public function index(Request $request, ExemplaireRepository $exemplaireRepository): Response
    {
        $exemplaires = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($exemplaireRepository->findAllOrderedByDateEntree()),
            $request->query->getInt('page', 1),
            20
        );

        return $this->render('admin/exemplaire/index.html.twig', [
            'exemplaires' => $exemplaires,
        ]);
    }

    // Une seule action pour l'ajout et la modification : $exemplaire vaut null si Doctrine n'a rien trouvé.
    #[Route('/new', name: 'app_admin_exemplaire_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_exemplaire_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function form(?Exemplaire $exemplaire, Request $request, EntityManagerInterface $entityManager): Response
    {
        // L'adresse contient un id, mais il ne correspond à rien : erreur 404.
        if (null === $exemplaire && $request->attributes->has('id')) {
            throw $this->createNotFoundException('Exemplaire introuvable');
        }

        // Le droit demandé n'est pas le même pour un ajout et pour une modification. Sinon : erreur 403.
        $this->denyAccessUnlessGranted(null === $exemplaire ? 'ROLE_AJOUT_JEU' : 'ROLE_EDITION_JEU');

        // Ajout : on crée un nouvel objet. Modification : on garde celui trouvé par Doctrine.
        $exemplaire ??= new Exemplaire();

        $form = $this->createForm(ExemplaireType::class, $exemplaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($exemplaire);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_exemplaire_index');
        }

        return $this->render('admin/exemplaire/form.html.twig', [
            'form' => $form,
        ]);
    }

    // Doctrine cherche l'élément grâce à l'id de l'adresse. S'il n'existe pas, $exemplaire vaut null
    // et le template affiche « introuvable ».
    #[Route('/{id}', name: 'app_admin_exemplaire_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Exemplaire $exemplaire): Response
    {
        return $this->render('admin/exemplaire/show.html.twig', [
            'exemplaire' => $exemplaire,
        ]);
    }
}
