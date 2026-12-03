<?php

namespace App\Controller;

use App\Entity\Slogan;
use App\Form\CobailType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestController extends AbstractController
{
    #[Route('/test', name: 'app_test', methods: ['GET'])]
    public function index(): Response
    {
        return new Response('Welcome !');
    }

    #[Route('/test_form', name: 'app_test_form', methods: ['GET', 'POST'])]
    public function form(Request $request): Response
    {
        $slogan = new Slogan();

        $form = $this->createForm(CobailType::class, $slogan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $content = $slogan->getContent();

            $validate = $form->get('validate')->getData();

            dd([
                'slogan' => $slogan,
                'validate' => $validate,
            ]);
        }

        return $this->render('test/form.html.twig', [
            'slogan' => $slogan,
            'form' => $form,
        ]);
    }
}
