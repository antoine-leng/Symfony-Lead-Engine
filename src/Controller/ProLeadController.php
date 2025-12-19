<?php

namespace App\Controller;

use App\Entity\QuoteRequest;
use App\Entity\User;
use App\Repository\LeadPurchaseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/pro')]
#[IsGranted('ROLE_PRO')]
class ProLeadController extends AbstractController
{
    #[Route('/leads', name: 'app_pro_leads')]
    public function leads(LeadPurchaseRepository $purchaseRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $professional = $user->getProfessional();

        if (!$professional) {
            throw $this->createNotFoundException('Profil professionnel non trouvé');
        }

        // Récupérer tous les leads achetés par ce professionnel
        $purchases = $purchaseRepository->findPurchasedLeads($professional);

        return $this->render('pro/leads.html.twig', [
            'professional' => $professional,
            'purchases' => $purchases,
        ]);
    }

    #[Route('/lead/{id}', name: 'app_pro_lead_show')]
    public function showLead(
        QuoteRequest $quoteRequest,
        LeadPurchaseRepository $purchaseRepository
    ): Response {
        /** @var User $user */
        $user = $this->getUser();
        $professional = $user->getProfessional();

        if (!$professional) {
            throw $this->createNotFoundException('Profil professionnel non trouvé');
        }

        // Vérifier que ce professionnel a bien acheté ce lead
        if (!$purchaseRepository->hasPurchased($professional, $quoteRequest)) {
            $this->addFlash('error', 'Vous devez acheter ce lead pour voir les coordonnées complètes du client.');
            return $this->redirectToRoute('app_pro_marketplace');
        }

        return $this->render('pro/lead_detail.html.twig', [
            'lead' => $quoteRequest,
            'professional' => $professional,
        ]);
    }
}
