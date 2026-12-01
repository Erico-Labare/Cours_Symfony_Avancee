<?php

namespace App\Controller;

use App\Service\MailerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MailerController extends AbstractController
{
    #[Route('/mail', name: 'mail')]
    public function sendMail(MailerService $mailerService): Response
    {
        $mailerService->send(
            'you@exemple.fr',
            'Bonjour',
            '<h1>Bonjour !</h1><p>Voici un email.</p>'
        );

        return new Response('E-mail envoyé !');
    }
}

