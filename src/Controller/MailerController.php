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
            'Bonjour ! Voici un email envoyé depuis notre service LaPoste.'
        );

        return new Response('E-mail envoyé !');
    }
}

