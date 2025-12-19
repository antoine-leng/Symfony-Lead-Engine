<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\LeadPurchaseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/pro')]
#[IsGranted('ROLE_PRO')]
class ProDashboardController extends AbstractController
{
    #[Route('/', name: 'app_pro_home')]
    public function home(): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $professional = $user->getProfessional();

        if (!$professional) {
            throw $this->createNotFoundException('Profil professionnel non trouvé');
        }

        return $this->render('pro/home.html.twig', [
            'professional' => $professional,
        ]);
    }

    #[Route('/dashboard', name: 'app_pro_dashboard')]
    public function dashboard(LeadPurchaseRepository $purchaseRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $professional = $user->getProfessional();

        if (!$professional) {
            throw $this->createNotFoundException('Profil professionnel non trouvé');
        }

        // Récupérer les leads achetés
        $purchases = $purchaseRepository->findPurchasedLeads($professional);

        return $this->render('pro/dashboard.html.twig', [
            'professional' => $professional,
            'purchases' => $purchases,
        ]);
    }
}
