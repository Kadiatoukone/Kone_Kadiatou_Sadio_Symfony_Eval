<?php

namespace App\Security;

use Symfony\Component\Mailer\MailerInterface;

class EmailVerifier
{
    private MailerInterface $mailer;

    public function __construct(MailerInterface $mailer)
    {
        $this->mailer = $mailer;
    }

    // Méthodes pour envoyer l’email de vérification à la main
}
