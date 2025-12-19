<?php

namespace App\Repository;

use App\Entity\LeadPurchase;
use App\Entity\Professional;
use App\Entity\QuoteRequest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LeadPurchaseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LeadPurchase::class);
    }

    /**
     * Vérifie si un professionnel a déjà acheté un lead
     */
    public function hasPurchased(Professional $professional, QuoteRequest $quoteRequest): bool
    {
        $result = $this->createQueryBuilder('lp')
            ->select('COUNT(lp.id)')
            ->where('lp.professional = :pro')
            ->andWhere('lp.quoteRequest = :quote')
            ->setParameter('pro', $professional)
            ->setParameter('quote', $quoteRequest)
            ->getQuery()
            ->getSingleScalarResult();

        return $result > 0;
    }

    /**
     * Récupère tous les leads achetés par un professionnel
     */
    public function findPurchasedLeads(Professional $professional): array
    {
        return $this->createQueryBuilder('lp')
            ->select('lp, qr, s, u')
            ->leftJoin('lp.quoteRequest', 'qr')
            ->leftJoin('qr.specialty', 's')
            ->leftJoin('qr.user', 'u')
            ->where('lp.professional = :pro')
            ->setParameter('pro', $professional)
            ->orderBy('lp.purchasedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
