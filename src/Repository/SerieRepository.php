<?php

namespace App\Repository;

use App\Entity\Serie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Serie>
 */
class SerieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Serie::class);
    }

    /**
     * @return Serie[] Returns an array of Serie objects
     */
    public function findByCategorie(string $categorie): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.categorie = :categorie')
            ->setParameter('categorie', $categorie)
            ->orderBy('s.note', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Serie[] Returns an array of Serie objects
     */
    public function searchByNom(string $query): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.nom LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('s.note', 'DESC')
            ->getQuery()
            ->getResult();
    }
}

