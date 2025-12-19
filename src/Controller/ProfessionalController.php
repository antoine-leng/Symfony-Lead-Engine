<?php

namespace App\Controller;

use App\Entity\Professional;
use App\Entity\User;
use App\Repository\ProfessionalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfessionalController extends AbstractController
{
    #[Route('/professionals', name: 'app_professionals')]
    public function index(ProfessionalRepository $professionalRepository): Response
    {
        $professionals = $professionalRepository->findAll();

        return $this->render('professional/index.html.twig', [
            'professionals' => $professionals,
        ]);
    }

    #[Route('/professional/{id}', name: 'app_professional_show')]
    public function show(Professional $professional): Response
    {
        // Déterminer si c'est le propre profil de l'utilisateur
        $isOwnProfile = false;

        if ($this->isGranted('ROLE_PRO') && $this->getUser()) {
            /** @var User $user */
            $user = $this->getUser();

            if ($user->getProfessional() && $user->getProfessional()->getId() === $professional->getId()) {
                $isOwnProfile = true;
            }
        }

        return $this->render('professional/show.html.twig', [
            'professional' => $professional,
            'is_own_profile' => $isOwnProfile,
        ]);
    }
}
