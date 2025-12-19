<?php

namespace App\Controller;

use App\Entity\LeadPurchase;
use App\Entity\QuoteRequest;
use App\Entity\User;
use App\Repository\LeadPurchaseRepository;
use App\Repository\QuoteRequestRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/pro')]
#[IsGranted('ROLE_PRO')]
class ProMarketplaceController extends AbstractController
{
    private const LEAD_COST = 25; // Coût en crédits pour acheter un lead

    #[Route('/marketplace', name: 'app_pro_marketplace')]
    public function marketplace(
        QuoteRequestRepository $quoteRequestRepository,
        LeadPurchaseRepository $purchaseRepository
    ): Response {
        /** @var User $user */
        $user = $this->getUser();
        $professional = $user->getProfessional();

        if (!$professional) {
            throw $this->createNotFoundException('Profil professionnel non trouvé');
        }

        // Récupérer tous les leads disponibles pour ce professionnel
        // (filtrés par spécialité et zone géographique)
        $availableLeads = $quoteRequestRepository->findAvailableLeadsForProfessional($professional);

        // Vérifier quels leads ont déjà été achetés par ce pro
        $purchasedLeadIds = [];
        foreach ($availableLeads as $lead) {
            if ($purchaseRepository->hasPurchased($professional, $lead)) {
                $purchasedLeadIds[] = $lead->getId();
            }
        }

        return $this->render('pro/marketplace.html.twig', [
            'professional' => $professional,
            'leads' => $availableLeads,
            'purchased_lead_ids' => $purchasedLeadIds,
            'lead_cost' => self::LEAD_COST,
        ]);
    }

    #[Route('/marketplace/buy/{id}', name: 'app_pro_buy_lead', methods: ['POST'])]
    public function buyLead(
        QuoteRequest $quoteRequest,
        EntityManagerInterface $entityManager,
        LeadPurchaseRepository $purchaseRepository
    ): Response {
        /** @var User $user */
        $user = $this->getUser();
        $professional = $user->getProfessional();

        if (!$professional) {
            throw $this->createNotFoundException('Profil professionnel non trouvé');
        }

        // Vérifier que le lead est disponible
        if ($quoteRequest->getStatus() !== 'available') {
            $this->addFlash('error', 'Ce lead n\'est plus disponible.');
            return $this->redirectToRoute('app_pro_marketplace');
        }

        // Vérifier que le pro n'a pas déjà acheté ce lead
        if ($purchaseRepository->hasPurchased($professional, $quoteRequest)) {
            $this->addFlash('warning', 'Vous avez déjà acheté ce lead.');
            return $this->redirectToRoute('app_pro_lead_show', ['id' => $quoteRequest->getId()]);
        }

        // Vérifier que le pro a assez de crédits
        if ($professional->getCredits() < self::LEAD_COST) {
            $this->addFlash('error', 'Crédits insuffisants. Vous avez ' . $professional->getCredits() . ' crédits, il en faut ' . self::LEAD_COST . '.');
            return $this->redirectToRoute('app_pro_marketplace');
        }

        // Débiter les crédits
        $professional->setCredits($professional->getCredits() - self::LEAD_COST);

        // Créer l'achat
        $purchase = new LeadPurchase();
        $purchase->setProfessional($professional);
        $purchase->setQuoteRequest($quoteRequest);
        $purchase->setCreditsCost(self::LEAD_COST);

        $entityManager->persist($purchase);
        $entityManager->flush();

        $this->addFlash('success', 'Lead acheté avec succès ! ' . self::LEAD_COST . ' crédits débités. Solde : ' . $professional->getCredits() . ' crédits.');
        return $this->redirectToRoute('app_pro_lead_show', ['id' => $quoteRequest->getId()]);
    }
}
