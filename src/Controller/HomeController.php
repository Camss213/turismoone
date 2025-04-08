<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\UtilisateurType;
use App\Entity\Voiture;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EntityManagerInterface $em): Response
    {
        $villes = $em->getRepository(Voiture::class)->createQueryBuilder('v')
            ->select('DISTINCT v.localisation')
            ->getQuery()->getResult();

        $marques = $em->getRepository(Voiture::class)->createQueryBuilder('v')
            ->select('DISTINCT v.marque')
            ->getQuery()->getResult();

        $modeles = $em->getRepository(Voiture::class)->createQueryBuilder('v')
            ->select('DISTINCT v.modele')
            ->getQuery()->getResult();

        return $this->render('home/index.html.twig', [
            'villes' => $villes,
            'marques' => $marques,
            'modeles' => $modeles
        ]);
    }

    #[Route('/voitures', name: 'app_voitures')]
    public function voitures(): Response
    {
        return $this->render('voiture/index.html.twig');
    }

    #[Route('/reservations', name: 'app_reservations')]
    public function reservations(): Response
    {
        return $this->render('reservation/index.html.twig');
    }

    #[Route('/profil', name: 'app_profil')]
    public function profil(): Response
    {
        return $this->render('utilisateur/profil.html.twig');
    }

    #[Route('/profil/modifier', name: 'app_modifier_profil')]
    public function modifierProfil(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(UtilisateurType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Profil mis à jour avec succès.');
            return $this->redirectToRoute('app_profil');
        }

        return $this->render('utilisateur/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Cette méthode peut rester vide : elle est interceptée par le firewall.');
    }

    #[Route('/inscription', name: 'app_inscription')]
    public function inscription(): Response
    {
        return $this->render('registration/register.html.twig');
    }

    #[Route('/reinitialiser-mot-de-passe', name: 'app_reinitialiser_mot_de_passe')]
    public function resetPassword(): Response
    {
        return new Response('<h2>Page de réinitialisation du mot de passe</h2>');
    }
}
