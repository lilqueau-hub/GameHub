<?php

namespace App\Controller;

use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\BrowserKit\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;

final class VerificationEmailController extends AbstractController
{
    // #[Route('/verification/email', name: 'app_verification_email')]
    // public function index(): Response
    // {
    //     return $this->render('verification_email/index.html.twig', [
    //         'controller_name' => 'VerificationEmailController',
    //     ]);
    // }

    #[Route('verifier-email', name: 'app_verification_email', methods: ['GET'])]
    public function verifierEmail(
        Request $request,
        EntityManagerInterface $em,
        VerifyEmailHelperInterface $verifyEmailHelper,
        UtilisateurRepository $utilisateurRepository
    ): Response
    {
        // récupérer id user
        $id = $request->query->get('id');

        if(!$id) {
            throw $this->createNotFoundException('Identifiant manquant');
        }
        $utilisateur = $utilisateurRepository->find($id);
        if (!$utilisateur) {
            throw $this->createNotFoundException('Utilisateur introuvable');
        }
        if ($utilisateur->isEstConfirme()) {
            $this->addFlash('success', 'Votre compte est déjà confirmé/');
            return $this->redirectToRoute('app_connexion');
        }

        try {
            $verifyEmailHelper->validateEmailConfirmationFromRequest(
                $request,
                $utilisateur->getId(),
                $utilisateur->getEmail(),
            );
        }
        catch (VerifyEmailExceptionInterface $exception)
        {
            $this->addFlash('error', 'Le lien de confirmation est invalide ou expiré.');
            return $this->redirectToRoute('app_connexion0');
        }

        $utilisateur->setEstConfirme(true);
        $em->flush();
        $this->addFlash('success', 'Votre adresse e-mail est confirmé. Vous pouvez vous connecter.');

        return $this->redirectToRoute('app_connexion');
    }
}
