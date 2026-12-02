<?php

namespace App\Controller;

use App\Entity\Manifestation;
use App\Form\ManifestationType;
use App\Repository\ManifestationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/manifestations')]
class ManifestationController extends AbstractController
{
    // LISTE DES MANIFESTATIONS
    #[Route('/', name: 'manifestation_index', methods: ['GET'])]
    public function index(
        ManifestationRepository $repository
    ): Response {
        return $this->render('manifestation/index.html.twig', [
            'manifestations' => $repository->findAll(),
        ]);
    }

    // CRÉATION
    #[Route('/new', name: 'manifestation_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $manifestation = new Manifestation();

        $form = $this->createForm(ManifestationType::class, $manifestation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($manifestation);
            $entityManager->flush();

            $this->addFlash('success', 'Manifestation créée avec succès !');

            return $this->redirectToRoute('manifestation_index');
        }

        return $this->render('manifestation/new.html.twig', [
            'form' => $form,
        ]);
    }

    // AFFICHAGE
    #[Route('/{id}', name: 'manifestation_show', methods: ['GET'])]
    public function show(Manifestation $manifestation): Response
    {
        return $this->render('manifestation/show.html.twig', [
            'manifestation' => $manifestation,
        ]);
    }

    // MODIFICATION
    #[Route('/{id}/edit', name: 'manifestation_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Manifestation $manifestation,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(ManifestationType::class, $manifestation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Manifestation modifiée avec succès !');

            return $this->redirectToRoute('manifestation_index');
        }

        return $this->render('manifestation/edit.html.twig', [
            'manifestation' => $manifestation,
            'form' => $form,
        ]);
    }

    // SUPPRESSION
    #[Route('/{id}', name: 'manifestation_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Manifestation $manifestation,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete'.$manifestation->getId(),
            $request->request->get('_token')
        )) {
            $entityManager->remove($manifestation);
            $entityManager->flush();

            $this->addFlash('success', 'Manifestation supprimée !');
        }

        return $this->redirectToRoute('manifestation_index');
    }
}
