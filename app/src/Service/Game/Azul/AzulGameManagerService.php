<?php

namespace App\Service\Game\Azul;

use App\Entity\Game\DTO\Game;
use App\Entity\Game\DTO\GameTranslation;
use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\AzulParameters;
use App\Entity\Game\Azul\AzulTranslation;

use App\Repository\Game\Azul\PlayerAzulRepository;





use Symfony\Bundle\SecurityBundle\Security;
use App\Tests\Game\Factory\Unit\HelpTest;


use App\Service\Game\AbstractGameManagerService;
use App\Service\Game\LogService;
use App\Service\Game\Azul\RpundService;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Exception;


class AzulGameManagerService extends AbstractGameManagerService
{
    private EntityManagerInterface $entityManager;
    private LogService $logService;

    private RoundService $roundService;
    private PlayerAzulRepository $playerAzulRepository;
    private Security $security;

    public function __construct(
        EntityManagerInterface $entityManager,
        LogService $logService,
        Security $security,
        PlayerAzulRepository $playerAzulRepository,
        RoundService $roundService
    ) {
        $this->entityManager = $entityManager;
        $this->logService = $logService;
        $this->security = $security;
        $this->playerAzulRepository = $playerAzulRepository;
        $this->roundService = $roundService;
    }

    public function createGame(): int
    {
        $game = new GameAzul();
        $game->setGameName(AbstractGameManagerService::AZUL_LABEL);
        $this->entityManager->persist($game);
        $this->entityManager->flush();
        $this->logService->sendSystemLog($game, GameTranslation::GAME_STRING . $game->getId() . " a été créée");
        return $game->getId();
    }

    public function createPlayer(string $playerName, Game $game): int
    {
        $game = $this->getGameAzulFromGame($game);
        if ($game == null) {
            return AzulGameManagerService::ERROR_INVALID_GAME;
        }
        if ($game->isLaunched()) {
            return AzulGameManagerService::ERROR_GAME_ALREADY_LAUNCHED;
        }
        if (count($game->getPlayers()) >= AzulParameters::MAX_NUMBER_OF_PLAYER) {
            return AzulGameManagerService::ERROR_INVALID_NUMBER_OF_PLAYER;
        }
        if ($this->playerAzulRepository->findOneBy(['username' => $playerName, 'gameAzul' => $game->getId()]) != null) {
            return AzulGameManagerService::ERROR_ALREADY_IN_PARTY;
        }
        $player = new PlayerAzul($playerName);
        $player->setScore(0);

        $personalBoard = new PersonalBoardAzul();
        $personalBoard->setWall(array_fill(0, 5, array_fill(0, 5, null)));
        $personalBoard->setPatternLine(array_fill(0, 5, []));
        $personalBoard->setFloorLine([]);
        $personalBoard->setPlayer($player);
        $this->entityManager->persist($personalBoard);

        $game->addPlayer($player);
        $this->entityManager->persist($player);
        $this->entityManager->flush();
        $this->logService->sendPlayerLog($game, $player, $playerName . " a rejoint la partie " . $game->getId());
        return AzulGameManagerService::SUCCESS;
    }

    public function deletePlayer(string $playerName, Game $game): int
    {
        $game = $this->entityManager->getRepository(GameAzul::class)->find($game->getId());
        if ($game == null) {
            return AzulGameManagerService::ERROR_INVALID_GAME;
        }
        $player = $this->getPlayerFromNameAndGame($game, $playerName);
        if ($player == null) {
            return AzulGameManagerService::ERROR_PLAYER_NOT_FOUND;
        }
        $this->entityManager->remove($player);
        $this->entityManager->flush();
        $this->logService->sendSystemLog($game, $playerName . " a été retiré de la partie " . $game->getId());
        return AzulGameManagerService::SUCCESS;
    }

    public function deleteGame(Game $game): int
    {
        $game = $this->getGameAzulFromGame($game);
        if ($game == null) {
            return AzulGameManagerService::ERROR_INVALID_GAME;
        }
        foreach ($game->getPlayers() as $playerAzul) {
            $this->entityManager->remove($playerAzul);
        }
        $this->logService->sendSystemLog($game, GameTranslation::GAME_STRING . $game->getId() . " s'est terminée");
        $this->entityManager->remove($game);
        $this->entityManager->flush();
        return AzulGameManagerService::SUCCESS;
    }

    public function launchGame(Game $game): int
    {
        $game = $this->getGameAzulFromGame($game);
        if ($game == null) {
            return AzulGameManagerService::ERROR_INVALID_GAME;
        }

        $game->setBag([
            'blue' => 20,
            'black' => 20,
            'red' => 20,
            'yellow' => 20,
            'white' => 20,
            "one" => 1,
        ]);
        $game->setBox([]);
        $game->setCenter([]);
        $game->setTileLayings(array_fill(0, 2 * count($game->getPlayers()) + 1, []));
        $game->setLaunched(true);
        $players = $game->getPlayers();
        if (!empty($players)) {
            $players->first()->setTurnOfPlayer(true);
        }
        $this->entityManager->persist($game);
        $this->entityManager->flush();
        $this->roundService->initializeFirstRound($game);
        $this->logService->sendSystemLog($game, GameTranslation::GAME_STRING . $game->getId() . " a commencé");
        return AzulGameManagerService::SUCCESS;
    }

    private function getGameAzulFromGame(Game $game): ?GameAzul
    {
        return $game->getGameName() == AbstractGameManagerService::AZUL_LABEL ? $game : null;
    }
}