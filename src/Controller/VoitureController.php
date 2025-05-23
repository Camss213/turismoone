<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class VoitureController extends AbstractController
{
    #[Route('/voitures', name: 'app_voitures')]
    public function index(EntityManagerInterface $em): Response
    {
        $voitures = $em->getRepository(Voiture::class)->findBy(['disponible' => true]);

        return $this->render('voiture/index.html.twig', [
            'voitures' => $voitures,
        ]);
    }

    #[Route('/voitures/ajouter', name: 'app_voiture_ajouter')]
    #[IsGranted('ROLE_USER')]
    public function ajouter(Request $request, EntityManagerInterface $em): Response
    {
        $voiture = new Voiture();
        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $voiture->setProprietaire($this->getUser());
            $voiture->setDisponible(true);

            // Récupération du nom de fichier image via champ caché 'image'
            $imageName = $request->request->get('image');
            if ($imageName) {
                $voiture->setImage($imageName);
            }
    
            $em->persist($voiture);
            $em->flush();
    
            $this->addFlash('success', 'Voiture ajoutée avec succès !');
            return $this->redirectToRoute('app_voitures');
        }
    
        return $this->render('voiture/ajouter.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/voiture/{id}', name: 'app_voiture_detail')]
    public function detail(Voiture $voiture): Response
    {
        return $this->render('voiture/detail.html.twig', [
            'voiture' => $voiture,
            'proprietaire' => $voiture->getProprietaire(),
        ]);
    }
}
