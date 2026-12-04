<?php

namespace App\Message;

class SendEmail
{
    public function __construct(
        private string $destinataire,
        private string $sujet,
        private string $texte,
    ) {
    }

    public function getDestinataire(): string
    {
        return $this->destinataire;
    }

    public function getSujet(): string
    {
        return $this->sujet;
    }

    public function getTexte(): string
    {
        return $this->texte;
    }
}

