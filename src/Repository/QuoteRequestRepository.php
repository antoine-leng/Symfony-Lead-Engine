<?php

namespace App\Repository;

use App\Entity\Professional;
use App\Entity\QuoteRequest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class QuoteRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, QuoteRequest::class);
    }

    /**
     * Trouve tous les leads disponibles pour un professionnel
     * (filtrés par spécialité et zone géographique)
     */
    public function findAvailableLeadsForProfessional(Professional $professional): array
    {
        // Récupérer les IDs des spécialités du pro
        $specialtyIds = $professional->getSpecialties()->map(fn($s) => $s->getId())->toArray();

        if (empty($specialtyIds)) {
            return [];
        }

        // Récupérer les zones d'intervention du pro
        $serviceZipCodes = $professional->getServiceZipCodes();

        if (empty($serviceZipCodes)) {
            return [];
        }

        return $this->createQueryBuilder('q')
            ->where('q.status = :status')
            ->andWhere('q.specialty IN (:specialties)')
            ->andWhere('q.zipCode IN (:zones)')
            ->setParameter('status', 'available')
            ->setParameter('specialties', $specialtyIds)
            ->setParameter('zones', $serviceZipCodes)
            ->orderBy('q.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
