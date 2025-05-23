<?php
namespace App\Controller;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Uid\Uuid;

class UploadController extends AbstractController
{
    #[Route('/upload-voiture-image', name: 'upload_voiture_image', methods: ['POST'])]
    public function upload(Request $request): JsonResponse
    {
        /** @var UploadedFile $file */
        $file = $request->files->get('logo');

        if (!$file || !$file->isValid()) {
            return new JsonResponse(['error' => 'Aucune image valide n’a été envoyée.'], 400);
        }

        $extension = $file->guessExtension();
        $filename = 'voiture_' . Uuid::v4()->toRfc4122() . '.' . $extension;
        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/voitures';

        $filesystem = new Filesystem();
        if (!$filesystem->exists($uploadDir)) {
            $filesystem->mkdir($uploadDir, 0777);
        }

        $file->move($uploadDir, $filename);

        return new JsonResponse(['filename' => $filename]);
    }
}
