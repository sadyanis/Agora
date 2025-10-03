<?php

namespace App\Service\Game;

use App\Entity\Game\DTO\Game;
use App\Entity\Game\DTO\Player;
use App\Entity\Platform\User;
use App\Repository\Game\Glenmore\GameGLMRepository;
use App\Repository\Game\Glenmore\PlayerGLMRepository;
use App\Repository\Game\Myrmes\GameMYRRepository;
use App\Repository\Game\Myrmes\PlayerMYRRepository;
use App\Repository\Game\Puissance4\PlayerP4Repository;
use App\Repository\Game\SixQP\GameSixQPRepository;
use App\Repository\Game\SixQP\PlayerSixQPRepository;
use App\Repository\Game\Puissance4\GameP4Repository;

use App\Repository\Game\Azul\GameAzulRepository;
use App\Repository\Game\Azul\PlayerAzulRepository;



use App\Repository\Game\Splendor\GameSPLRepository;
use App\Repository\Game\Splendor\PlayerSPLRepository;
use App\Service\Game\Azul\AzulGameManagerService;
use App\Service\Game\Glenmore\GLMGameManagerService;
use App\Service\Game\Myrmes\MYRGameManagerService;
use App\Service\Game\SixQP\SixQPGameManagerService;
use App\Service\Game\P4\P4GameManagerService;
use App\Service\Game\Splendor\SPLGameManagerService;
use Doctrine\ORM\EntityManagerInterface;

class GameManagerService
{
    private array $gameManagerServices;

    public function __construct(
        private GameSixQPRepository             $gameSixQPRepository,
        private GameSPLRepository               $gameSPLRepository,
        private GameGLMRepository               $gameGLMRepository,
        private GameMYRRepository               $gameMYRRepository,
        private GameP4Repository                $gameP4Repository,
        private GameAzulRepository              $gameAzulRepository,
        private PlayerSixQPRepository           $playerSixQPRepository,
        private PlayerSPLRepository             $playerSPLRepository,
        private PlayerGLMRepository             $playerGLMRepository,
        private PlayerMYRRepository             $playerMYRRepository,
        private PlayerAzulRepository              $playerAzulRepository,
        private PlayerP4Repository              $playerP4Repository,
        SixQPGameManagerService                 $sixQPGameManagerService,
        SPLGameManagerService                   $splGameManagerService,
        GLMGameManagerService                   $glmGameManagerService,
        MYRGameManagerService                   $myrGameManagerService,
        P4GameManagerService                    $p4GameManagerService,
        AzulGameManagerService                  $AzulGameManagerService,
        private readonly EntityManagerInterface $entityManager
    ) {
        $this->gameManagerServices[AbstractGameManagerService::SIXQP_LABEL] = $sixQPGameManagerService;
        $this->gameManagerServices[AbstractGameManagerService::SPL_LABEL] = $splGameManagerService;
        $this->gameManagerServices[AbstractGameManagerService::GLM_LABEL] = $glmGameManagerService;
        $this->gameManagerServices[AbstractGameManagerService::MYR_LABEL] = $myrGameManagerService;
        
        // TO MODIFY
        $this->gameManagerServices[AbstractGameManagerService::P4_LABEL] = $p4GameManagerService;
        $this->gameManagerServices[AbstractGameManagerService::AZUL_LABEL] = $AzulGameManagerService;

    }

    public function createGame(string $gameName): int
    {
        return $this->gameManagerServices[$gameName]->createGame();
    }

    public function joinGame(int $gameId, User $user): int
    {
        $game = $this->getGameFromId($gameId);
        if ($game == null) {
            return AbstractGameManagerService::ERROR_INVALID_GAME;
        }
        return $this->gameManagerServices[$game->getGameName()]->createPlayer($user->getUsername(), $game);
    }

    public function quitGame(int $gameId, User $user): int
    {
        $game = $this->getGameFromId($gameId);
        if ($game == null) {
            return AbstractGameManagerService::ERROR_INVALID_GAME;
        }
        if ($game->isLaunched()) {
            return AbstractGameManagerService::ERROR_GAME_ALREADY_LAUNCHED;
        }
        return $this->gameManagerServices[$game->getGameName()]->deletePlayer($user->getUsername(), $game);
    }

    public function deleteGame(int $gameId): int
    {
        $game = $this->getGameFromId($gameId);
        if ($game == null) {
            return AbstractGameManagerService::ERROR_INVALID_GAME;
        }
        return $this->gameManagerServices[$game->getGameName()]->deleteGame($game);
    }

    public function launchGame(int $gameId): int
    {
        $game = $this->getGameFromId($gameId);
        if ($game == null) {
            return AbstractGameManagerService::ERROR_INVALID_GAME;
        }
        return $this->gameManagerServices[$game->getGameName()]->launchGame($game);
    }

    /**
     * getGameFromId : enable to get a game object by an id depending on the game
     * @param int $gameId
     * @return Game|null
     */
    public function getGameFromId(int $gameId): ?Game
    {
        $game = $this->gameSixQPRepository->findOneBy(['id' => $gameId]);
        if ($game == null) {
            $game = $this->gameSPLRepository->findOneBy(['id' => $gameId]);
        }
        if ($game == null) {
            $game = $this->gameGLMRepository->findOneBy(['id' => $gameId]);
        }
        if ($game == null) {
            $game = $this->gameMYRRepository->findOneBy(['id' => $gameId]);
        }
        if ($game == null) {
            $game = $this->gameP4Repository->findOneBy(['id' => $gameId]);
        }
        if ($game == null) {
            $game = $this->gameAzulRepository->findOneBy(['id' => $gameId]);
        }
        return $game;
    }

    /**
     * @param int $playerId
     * @return Player|null
     */
    public function getPlayerFromId(int $playerId): ?Player
    {
        $player = $this->playerSixQPRepository->findOneBy(['id' => $playerId]);
        if ($player == null) {
            $player = $this->playerSPLRepository->findOneBy(['id' => $playerId]);
        }
        if ($player == null) {
            $player = $this->playerGLMRepository->findOneBy(['id' => $playerId]);
        }
        if ($player == null) {
            $player = $this->playerMYRRepository->findOneBy(['id' => $playerId]);
        }
        if ($player == null) {
            $player = $this->playerAzulRepository->findOneBy(['id' => $playerId]);
        }
        return $player;
    }

    /**
     * getExcludedPlayerFromGameId: return the excluded player from the game if it exists
     * @param int $gameId
     * @return Player|null
     */
    public function getExcludedPlayerFromGameId(int $gameId): ?Player
    {
        $player = $this->playerSixQPRepository->findOneBy(['game' => $gameId, 'excluded' => true]);
        if ($player == null) {
            $player = $this->playerSPLRepository->findOneBy(['gameSPL' => $gameId, 'excluded' => true]);
        }
        if ($player == null) {
            $player = $this->playerGLMRepository->findOneBy(['gameGLM' => $gameId, 'excluded' => true]);
        }
        if ($player == null) {
            $player = $this->playerMYRRepository->findOneBy(['gameMYR' => $gameId, 'excluded' => true]);
        }
        if ($player == null) {
            $player = $this->playerAzulRepository->findOneBy(['gameAzul' => $gameId, 'excluded' => true]);
        }
        return $player;
    }

    /**
     * excludePlayer : exclude the player from the game, by removing its username and set user excluded
     * @param Player $player
     * @param Game $game
     * @return void
     */
    public function excludePlayer(Player $player, Game $game): void
    {
        $player->setExcluded(true);
        $player->setUsername(null);
        $game->setPaused(true);
        $this->entityManager->persist($player);
        $this->entityManager->persist($game);
        $this->entityManager->flush();
    }

    /**
     * replacePlayer : replace a previously excluded player by a new user, by changing the player username
     *                  and re-launch the game
     * @param Player $player
     * @param string $username
     * @param Game $game
     * @return void
     */
    public function replacePlayer(Player $player, string $username, Game $game): void
    {
        $player->setExcluded(false);
        $player->setUsername($username);
        $game->setPaused(false);
        $this->entityManager->persist($player);
        $this->entityManager->persist($game);
        $this->entityManager->flush();
    }
}
