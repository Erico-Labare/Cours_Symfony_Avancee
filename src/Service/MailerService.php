<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class MailerService
{
    public function __construct(
        private MailerInterface $mailer
    ) {
    }

    public function send(
        string $destinataire,
        string $sujet,
        string $texte
    ): void {
        $email = (new Email())
            ->from('no-reply@monservice.local')
            ->to($destinataire)
            ->subject($sujet)
            ->text($texte);

        $this->mailer->send($email);
    }
}
