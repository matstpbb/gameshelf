<?php

namespace App\Repository;

use App\Entity\Exemplaire;
use App\Entity\Jeu;
use App\Enum\StatutExemplaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Exemplaire>
 */
class ExemplaireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Exemplaire::class);
    }

    public function findAllOrderedByDateEntree(): QueryBuilder
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.dateEntree', 'DESC')
            ->addOrderBy('e.id', 'DESC');
    }

    /**
     * @return Exemplaire[]
     */
    public function findEnVenteByJeu(Jeu $jeu): array
    {
        return $this->findBy(
            ['jeu' => $jeu, 'statut' => StatutExemplaire::EnVente],
            ['prix' => 'ASC']
        );
    }
}
