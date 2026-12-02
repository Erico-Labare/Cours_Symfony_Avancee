<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use App\Event\BeforeMailer;

class MailerListener
{
    #[AsEventListener(event: 'laposte.pre_send')]
    public function onLaPostePreSend(BeforeMailer $event): void
    {
        $event->subject = '[LaPoste] ' . $event->subject;
        $event->content .= "\n--\nC'est bien marqué \"La Poste\" ici";
    }
}
