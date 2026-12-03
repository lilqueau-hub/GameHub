<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class EmailService
{
    public function __construct(
        private MailerInterface $mailer
    )
    {
        
    }

    public function envoyerEmailConfirmation(
        string $destinataire,
        string $urlConfirmation
    ): void
    {
        $email = (new Email())
            ->from('gamehub@mail.com')
            ->to($destinataire)
            ->subject('Confirmez votre adresse e-mail')
            ->html(
                '<h1>Bienvenue au gamehub</h1>
                <p>Votre compte de GameHub a été créé.</p>'
            );
            $this->mailer->send($email);
    }
}