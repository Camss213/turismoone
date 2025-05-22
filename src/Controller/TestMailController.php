<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Routing\Annotation\Route;

class TestMailController extends AbstractController
{
    #[Route('/test-mail', name: 'app_test_mail')]
    public function testMail(MailerInterface $mailer): Response
    {
        try {
            $email = (new TemplatedEmail())
                ->from(new Address('tourismoone@gmail.com', 'TourismoOne'))
                ->to('tonadresseperso@gmail.com') // ⚠️ Change cette adresse par une vraie
                ->subject('🔒 Test de mail Symfony')
                ->html('<p>Ceci est un test depuis Symfony ✨</p>');

            $mailer->send($email);

            return new Response('<p style="color:green;">✅ Mail de test envoyé (si tout va bien 😅).</p>');
        } catch (\Throwable $e) {
            return new Response('<p style="color:red;">❌ Erreur : ' . $e->getMessage() . '</p>');
        }
    }
}

