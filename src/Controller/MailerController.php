<?php

namespace App\Controller;

use App\Service\MailerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MailerController extends AbstractController
{
    #[Route('/mail', name: 'mail')]
    public function sendMail(MailerService $laPosteService): Response
    {
        $laPosteService->sendTemplate(
            'you@example.fr',
            'Bienvenue dans notre équipe !',
            'emails/team_event.html.twig',
            [
                'teamName' => 'Symfony',
            ]
        );

        return new Response('E-mail envoyé !');
    }
}


