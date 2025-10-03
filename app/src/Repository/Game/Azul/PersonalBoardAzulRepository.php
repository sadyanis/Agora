<?php

namespace App\Repository\Game\Azul;

use App\Entity\Game\Azul\PersonalBoardAzul;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PersonalBoardAzul>
 *
 * @method PersonalBoardAzul|null find($id, $lockMode = null, $lockVersion = null)
 * @method PersonalBoardAzul|null findOneBy(array $criteria, array $orderBy = null)
 * @method PersonalBoardAzul[]    findAll()
 * @method PersonalBoardAzul[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PersonalBoardAzulRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PersonalBoardAzul::class);
    }
    public function findByPlayerId($playerId): ?PersonalBoardAzul
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.player = :val')
            ->setParameter('val', $playerId)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    //    /**
    //     * @return PersonalBoardAzul[] Returns an array of PersonalBoardAzul objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?PersonalBoardAzul
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
