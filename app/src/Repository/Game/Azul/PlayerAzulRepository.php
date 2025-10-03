<?php

namespace App\Repository\Game\Azul;

use App\Entity\Game\Azul\PlayerAzul;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Game\Azul\GameAzul;

/**
 * @extends ServiceEntityRepository<PlayerAzul>
 *
  * @method PlayerAzul|null find($id, $lockMode = null, $lockVersion = null)
 * @method PlayerAzul|null findOneBy(array $criteria, array $orderBy = null)
 * @method PlayerAzul[]    findAll()
 * @method PlayerAzul[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PlayerAzulRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PlayerAzul::class);
    }

        public function findByUsernameAndGame(string $username, GameAzul $game): ?PlayerAzul
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.username = :username')
            ->andWhere('p.gameAzul = :game')
            ->setParameter('username', $username)
            ->setParameter('game', $game)
            ->getQuery()
            ->getOneOrNullResult();
    }

}
