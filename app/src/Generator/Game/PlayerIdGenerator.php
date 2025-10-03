<?php

namespace App\Generator\Game;

use App\Repository\Game\Glenmore\PlayerGLMRepository;
use App\Repository\Game\Myrmes\PlayerMYRRepository;
use App\Repository\Game\SixQP\PlayerSixQPRepository;
use App\Repository\Game\Splendor\PlayerSPLRepository;
use App\Repository\Game\Puissance4\PlayerP4Repository;
use App\Repository\Game\Azul\PlayerAzulRepository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Id\AbstractIdGenerator;

class PlayerIdGenerator extends AbstractIdGenerator
{
    public function __construct(
        private readonly PlayerSixQPRepository $playerSixQPRepository,
        private readonly PlayerSPLRepository $playerSPLRepository,
        private readonly PlayerGLMRepository $playerGLMRepository,
        private readonly PlayerMYRRepository $playerMYRRepository,
        private readonly PlayerP4Repository $playerP4Repository,
        private readonly PlayerAzulRepository $playerAZULRepository
    ) {
    }

    public function generateId(EntityManagerInterface $em, $entity): mixed
    {
        $player = $this->playerSixQPRepository->findOneBy([], ['id' => 'DESC']);
        $id = $player == null ? 0 : $player->getId();
        $lastId = $id;

        $player = $this->playerSPLRepository->findOneBy([], ['id' => 'DESC']);
        $id = $player == null ? 0 : $player->getId();
        $lastId = max($id, $lastId);

        $player = $this->playerGLMRepository->findOneBy([], ['id' => 'DESC']);
        $id = $player == null ? 0 : $player->getId();
        $lastId = max($id, $lastId);

        $player = $this->playerMYRRepository->findOneBy([], ['id' => 'DESC']);
        $id = $player == null ? 0 : $player->getId();
        $lastId = max($id, $lastId);

        $player = $this->playerP4Repository->findOneBy([], ['id' => 'DESC']);
        $id = $player == null ? 0 : $player->getId();
        $lastId = max($id, $lastId);

        $player = $this->playerAZULRepository->findOneBy([], ['id' => 'DESC']);
        $id = $player == null ? 0 : $player->getId();
        $lastId = max($id, $lastId);


        return $lastId + 1;
    }

}
