<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class AbonnementController extends AbstractController
{
    #[Route('/abonnement', name: 'abonnement_page')]
    public function index(): Response
    {
        return $this->render('abonnement/index.html.twig', [
            'stripe_public_key' => $_ENV['STRIPE_PUBLIC_KEY']
        ]);
    }

    #[Route('/create-abonnement-session', name: 'create_abonnement_session')]
    public function createAbonnementSession(): JsonResponse
    {
        $user = $this->getUser();
        Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'mode' => 'subscription',
            'line_items' => [[
                'price' => $_ENV['STRIPE_PRICE_ID'],
                'quantity' => 1,
            ]],
            'customer_email' => $user->getEmail(),
            'success_url' => $this->generateUrl('abonnement_success', [], 0),
            'cancel_url' => $this->generateUrl('abonnement_cancel', [], 0),
        ]);

        return new JsonResponse(['id' => $session->id]);
    }

    #[Route('/abonnement/success', name: 'abonnement_success')]
    public function success(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!in_array('ROLE_LOUEUR', $user->getRoles())) {
            $user->setRoles(array_merge($user->getRoles(), ['ROLE_LOUEUR']));
            $em->flush();
        }

        return $this->render('abonnement/success.html.twig');
    }

    #[Route('/abonnement/cancel', name: 'abonnement_cancel')]
    public function cancel(): Response
    {
        return $this->render('abonnement/cancel.html.twig');
    }
}