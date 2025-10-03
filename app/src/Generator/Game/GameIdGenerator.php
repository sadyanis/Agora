<?php

namespace App\Generator\Game;

use App\Repository\Game\Glenmore\GameGLMRepository;
use App\Repository\Game\Myrmes\GameMYRRepository;
use App\Repository\Game\SixQP\GameSixQPRepository;
use App\Repository\Game\Splendor\GameSPLRepository;
use App\Repository\Game\Puissance4\GameP4Repository;
use App\Repository\Game\Azul\GameAzulRepository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Id\AbstractIdGenerator;

class GameIdGenerator extends AbstractIdGenerator
{
    public function __construct(
        private readonly GameSixQPRepository $gameSixQPRepository,
        private readonly GameSPLRepository $gameSPLRepository,
        private readonly GameGLMRepository $gameGLMRepository,
        private readonly GameMYRRepository $gameMYRRepository,
        private readonly GameP4Repository $gameP4Repository,
        private readonly GameAzulRepository $gameAZULRepository


    ) {

    }

    public function generateId(EntityManagerInterface $em, $entity): mixed
    {
        $game = $this->gameSixQPRepository->findOneBy([], ['id' => 'DESC']);
        $id = $game == null ? 0 : $game->getId();
        $lastId = $id;

        $game = $this->gameSPLRepository->findOneBy([], ['id' => 'DESC']);
        $id = $game == null ? 0 : $game->getId();
        $lastId = max($id, $lastId);

        $game = $this->gameGLMRepository->findOneBy([], ['id' => 'DESC']);
        $id = $game == null ? 0 : $game->getId();
        $lastId = max($id, $lastId);

        $game = $this->gameMYRRepository->findOneBy([], ['id' => 'DESC']);
        $id = $game == null ? 0 : $game->getId();
        $lastId = max($id, $lastId);

        $game = $this->gameP4Repository->findOneBy([], ['id' => 'DESC']);
        $id = $game == null ? 0 : $game->getId();
        $lastId = max($id, $lastId);

        $game = $this->gameAZULRepository->findOneBy([], ['id' => 'DESC']);
        $id = $game == null ? 0 : $game->getId();
        $lastId = max($id, $lastId);

        return $lastId + 1;
    }

}
