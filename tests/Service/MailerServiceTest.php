<?php

namespace App\Tests\Service;

use App\Service\MailerService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class MailerServiceTest extends TestCase
{
    public function testSendEmail(): void
    {
        $mailer = $this->createMock(MailerInterface::class);

        $mailer->expects($this->once())
            ->method('send')
            ->with($this->callback(function (Email $email) {
                return
                    count($email->getTo()) === 1
                    && $email->getTo()[0]->getAddress() === 'test@example.fr'
                    && count($email->getFrom()) === 1
                    && $email->getFrom()[0]->getAddress() === 'no-reply@monservice.local'
                    && $email->getSubject() === 'Test Symfony'
                    && $email->getTextBody() === 'Bonjour !';
            }));

        $service = new MailerService($mailer);

        $service->send(
            'test@example.fr',
            'Test Symfony',
            'Bonjour !'
        );
    }
}

