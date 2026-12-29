<?php

namespace App\Repository;

use App\Entity\Jeu;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Jeu>
 */
class JeuRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Jeu::class);
    }

    // Renvoie un QueryBuilder, et non un tableau : Pagerfanta y ajoute la limite de la page.
    public function findAllOrderedByTitre(): QueryBuilder
    {
        return $this->createQueryBuilder('j')
            ->orderBy('j.titre', 'ASC')
            ->addOrderBy('j.id', 'ASC');
    }
}
