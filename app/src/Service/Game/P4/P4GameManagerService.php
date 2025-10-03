<?php

namespace App\Service\Game\P4;

use App\Entity\Game\DTO\Game;
use App\Entity\Game\DTO\GameTranslation;
use App\Entity\Game\Puissance4\GameP4;
use App\Entity\Game\Puissance4\GridP4;
use App\Entity\Game\Puissance4\PlayerP4;
use App\Tests\Game\Factory\Unit\HelpTest;
use Symfony\Bundle\SecurityBundle\Security;



use App\Service\Game\AbstractGameManagerService;
use App\Service\Game\LogService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Common\Collections\Collection;
use Exception;

class P4GameManagerService extends AbstractGameManagerService
{
    private EntityManagerInterface $entityManager;
    private LogService $logService;

    private Security $security;

    public function __construct(
        EntityManagerInterface $entityManager,
        LogService $logService,
        Security $security,
    ) {
        $this->entityManager = $entityManager;
        $this->logService = $logService;
        $this->security = $security;

    }

    /**
     * createGame : create a P4 game
     */
    public function createGame(): int
    {

        if ($this->security->getUser() == null) {
            return AbstractGameManagerService::ERROR_PLAYER_NOT_FOUND;
        }
      $player1 = $this->createOnePlayer($this->security->getUser()->getUsername());


        $game = new GameP4($player1);
    
        $this->entityManager->persist($game);
        $this->entityManager->flush();
        $this->logService->sendSystemLog($game, GameTranslation::GAME_STRING
            . $game->getId() . " a été créée");
        return $game->getId();
    }



    public function createOnePlayer(string $playerName): PlayerP4
    {
        // $game = $this->getGameP4FromGame($game);
        // if ($game == null) {
        //     return AbstractGameManagerService::ERROR_INVALID_GAME;
        // }
        // if ($game->getPlayer2() != null ) {
        //     return AbstractGameManagerService::ERROR_ALREADY_IN_PARTY;
        // }
        $existingPlayer = $this->entityManager->getRepository(PlayerP4::class)->findOneBy(['username' => $playerName]);
        if ($existingPlayer === null) {
            $player = new PlayerP4($playerName);
            $this->entityManager->persist($player);
            $this->entityManager->flush();
            return $player;
        } else {
            $player = $existingPlayer;
            return $player;
        }
 
               
    }

        public function createPlayer(string $playerName, Game $game): int
    {
        if ($playerName == $game->getPlayer1()->getUsername()) {
            return AbstractGameManagerService::ERROR_ALREADY_IN_PARTY;
        }
        
        $game = $this->getGameP4FromGame($game);
        if ($game == null) {
            return AbstractGameManagerService::ERROR_INVALID_GAME;
        }
        if ($game->getPlayer2() != null ) {
            return AbstractGameManagerService::ERROR_ALREADY_IN_PARTY;
        }
        $player2 = $this->createOnePlayer($playerName);
        if ($player2 != null) {
        $game->setPlayer2($player2);
    }
        $this->entityManager->persist($game);
        $this->entityManager->flush();
        $this->logService->sendSystemLog($game, $playerName . " a rejoint la partie " . $game->getId());
        return AbstractGameManagerService::SUCCESS;
      
    }

    /**
     * deletePlayer : delete a P4 player
     */
    public function deletePlayer(string $playerName, Game $game): int
    {
        $game = $this->entityManager->getRepository(GameP4::class)->find($game->getId());
        if ($game == null) {
            return P4GameManagerService::ERROR_INVALID_GAME;
        }
        $player = $this->getPlayerFromNameAndGame($game, $playerName);
        if ($player == null) {
            return P4GameManagerService::ERROR_PLAYER_NOT_FOUND;
        }
        $this->entityManager->remove($player);
        $this->entityManager->flush();
        $this->logService->sendSystemLog(
            $game,
            $playerName . " a été retiré de la partie " . $game->getId()
        );
        return P4GameManagerService::SUCCESS;
    }

    /**
     * deleteGame : delete a P4 game
     */
    public function deleteGame(Game $game): int
    {
        $game = $this->getGameP4FromGame($game);
        if ($game == null) {
            return P4GameManagerService::ERROR_INVALID_GAME;
        }
        foreach ($game->getPlayers() as $playerP4) {
            $this->entityManager->remove($playerP4);
        }
        foreach ($game->getGridStatuses() as $gridP4) {
            $this->entityManager->remove($gridP4);
        }
        $this->logService->sendSystemLog($game, GameTranslation::GAME_STRING . $game->getId() . " s'est terminée");
        $this->entityManager->remove($game);
        $this->entityManager->flush();
        return P4GameManagerService::SUCCESS;
    }

    /**
     * launchGame : launch a P4 game
     * @throws Exception if game invalid
     */
    public function launchGame(Game $game): int
    {
        $game = $this->getGameP4FromGame($game);

        if ($game == null) {
            return AbstractGameManagerService::ERROR_INVALID_GAME;
        }

        if ($game->getPlayer2() != null) {

        $grid = new GridP4($game);
        $this->entityManager->persist($grid);
        $this->entityManager->flush();

        $game->setLaunched(true);
        $this->entityManager->persist($game);
        $this->entityManager->flush();
        $this->logService->sendSystemLog($game, GameTranslation::GAME_STRING . $game->getId() . " a commencé");
        return AbstractGameManagerService::SUCCESS;
    }

    }


    private function getGameP4FromGame(Game $game): ?GameP4
    {
        /** @var GameP4 $game */
        return $game->getGameName() == AbstractGameManagerService::P4_LABEL ? $game : null;
    }
}
