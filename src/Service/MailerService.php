<?php

namespace App\Service;

use App\Event\BeforeMailer;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;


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

    public function sendTemplate(
        string $destinataire,
        string $sujet,
        string $template,
        array $contexte = []
    ): void {
        $email = new TemplatedEmail()
            ->from('no-reply@monservice.local')
            ->to($destinataire)
            ->subject($sujet)
            ->htmlTemplate($template)
            ->context(array_merge([
                'subject' => $sujet,
                'title' => $sujet,
                'signature' => 'Le Grand Conseil des Controllers™',
            ], $contexte));

        $this->mailer->send($email);
    }
}
