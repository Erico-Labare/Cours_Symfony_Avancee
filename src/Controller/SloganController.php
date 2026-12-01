<?php

namespace App\Controller;

use App\Entity\Slogan;
use App\Form\SloganType;
use App\Repository\SloganRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/slogan')]
final class SloganController extends AbstractController
{
    #[Route(name: 'app_slogan_index', methods: ['GET'])]
    public function index(SloganRepository $sloganRepository): Response
    {
        return $this->render('slogan/index.html.twig', [
            'slogans' => $sloganRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_slogan_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $slogan = new Slogan();
        $form = $this->createForm(SloganType::class, $slogan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($slogan);
            $entityManager->flush();

            return $this->redirectToRoute('app_slogan_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('slogan/new.html.twig', [
            'slogan' => $slogan,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_slogan_show', methods: ['GET'])]
    public function show(Slogan $slogan): Response
    {
        return $this->render('slogan/show.html.twig', [
            'slogan' => $slogan,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_slogan_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Slogan $slogan, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SloganType::class, $slogan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_slogan_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('slogan/edit.html.twig', [
            'slogan' => $slogan,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_slogan_delete', methods: ['POST'])]
    public function delete(Request $request, Slogan $slogan, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$slogan->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($slogan);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_slogan_index', [], Response::HTTP_SEE_OTHER);
    }
}
