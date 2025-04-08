<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Utilisateur;

class UtilisateurController extends AbstractController
{
    #[Route('/connexion', name: 'app_connexion')]
    public function connexion(Request $request, EntityManagerInterface $em): Response
    {
        $erreur = null;

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $mdp = $request->request->get('mot_de_passe');

            $utilisateur = $em->getRepository(Utilisateur::class)->findOneBy(['email' => $email]);

            if ($utilisateur && $mdp === $utilisateur->getMotDePasse()) {
                $this->addFlash('success', 'Connexion réussie');
                // Tu peux ajouter une vraie session plus tard
                return $this->redirectToRoute('app_profil');
            } else {
                $erreur = 'Identifiants invalides';
            }
        }

        return $this->render('utilisateur/connexion.html.twig', [
            'erreur' => $erreur
        ]);
    }

    #[Route('/profil', name: 'app_profil')]
    public function profil(): Response
    {
        return $this->render('utilisateur/profil.html.twig');
    }
}
