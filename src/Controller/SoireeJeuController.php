<?php

namespace App\Controller;

use App\Repository\SoireeJeuRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SoireeJeuController extends AbstractController
{
    #[Route('/soireejeu', name: 'app_soireejeu', methods: ['GET'])]
    public function index(SoireeJeuRepository $soireeJeuRepository): Response
    {
        return $this->render('soireejeu/index.html.twig', [
            'soireejeux' => $soireeJeuRepository->findAll(),
        ]);
    }
}
