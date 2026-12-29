<?php

namespace App\Repository;

use App\Entity\Studio;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Studio>
 */
class StudioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Studio::class);
    }

    // Studios fondés entre deux dates (incluses). Une date null n'ajoute pas de condition.
    public function findByDateFondation(?\DateTimeImmutable $start, ?\DateTimeImmutable $end): QueryBuilder
    {
        $qb = $this->createQueryBuilder('s')
            ->orderBy('s.nom', 'ASC');

        if (null !== $start) {
            $qb->andWhere('s.dateFondation >= :start')
                ->setParameter('start', $start);
        }

        if (null !== $end) {
            $qb->andWhere('s.dateFondation <= :end')
                ->setParameter('end', $end);
        }

        return $qb;
    }
}
