<?php

namespace App\Repository\Game\Azul;

use App\Entity\Game\Azul\GameAzul;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GameAzul>
 *
 * @method GameAzul|null find($id, $lockMode = null, $lockVersion = null)
 * @method GameAzul|null findOneBy(array $criteria, array $orderBy = null)
 * @method GameAzul[]    findAll()
 * @method GameAzul[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GameAzulRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GameAzul::class);
    }

    //    /**
    //     * @return GameAzul[] Returns an array of GameAzul objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('g.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?GameAzul
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
