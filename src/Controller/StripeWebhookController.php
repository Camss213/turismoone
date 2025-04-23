
<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UserRepository;
use Stripe\Webhook;

class StripeWebhookController extends AbstractController
{
    private string $endpointSecret;

    public function __construct(ParameterBagInterface $params)
    {
        $this->endpointSecret = $params->get('STRIPE_WEBHOOK_SECRET');
    }

    #[Route('/stripe/webhook', name: 'stripe_webhook', methods: ['POST'])]
    public function index(Request $request, UserRepository $userRepo, EntityManagerInterface $em): Response
    {
        $payload = $request->getContent();
        $sigHeader = $request->headers->get('stripe-signature');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $this->endpointSecret);
        } catch (\Exception $e) {
            return new Response('Webhook error: ' . $e->getMessage(), 400);
        }

        // Cas : abonnement annulé
        if ($event->type === 'customer.subscription.deleted') {
            $customerEmail = $event->data->object->customer_email ?? null;
            if ($customerEmail) {
                $user = $userRepo->findOneBy(['email' => $customerEmail]);
                if ($user && in_array('ROLE_LOUEUR', $user->getRoles())) {
                    $user->setRoles(array_diff($user->getRoles(), ['ROLE_LOUEUR']));
                    $em->flush();
                }
            }
        }

        return new Response('Webhook reçu', 200);
    }
}
