<?php

namespace App\Event;

use Symfony\Contracts\EventDispatcher\Event;

class BeforeMailer extends Event
{
    public function __construct(
        public string $subject,
        public string $content,
    ) {
    }
}
