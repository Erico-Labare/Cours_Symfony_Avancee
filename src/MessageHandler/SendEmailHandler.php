<?php

namespace App\MessageHandler;

use App\Message\SendEmail;
use App\Service\MailerService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SendEmailHandler
{
    public function __construct(
        private MailerService $MailerService,
    ) {
    }

    public function __invoke(SendEmail $message): void
    {
        $this->MailerService->send(
            $message->getDestinataire(),
            $message->getSujet(),
            $message->getTexte()
        );
    }
}
