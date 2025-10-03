<?php 
    namespace App\Service\Game\P4;

    use App\Entity\Game\DTO\Game;
    use App\Entity\Game\Puissance4\GameP4;
    use App\Entity\Game\Puissance4\PlayerP4;
    use App\Entity\Game\Puissance4\GridP4;
    use App\Repository\Game\Puissance4\GameP4Repository;
    use App\Repository\Game\Puissance4\PlayerP4Repository;
    use App\Repository\Game\Puissance4\GridP4Repository;    
    use App\Service\Game\AbstractGameManagerService;
    use App\Service\Game\LogService;
    use Doctrine\Common\Collections\Collection;
    use Doctrine\ORM\EntityManagerInterface;
    use Symfony\Component\Mercure\HubInterface;
    use Symfony\Component\Mercure\Update;
    use Psr\Log\LoggerInterface;
    use Exception;
    

class P4Service
{
    
    private EntityManagerInterface $entityManager;
    private PlayerP4Repository $playerP4Repository;

    private GridP4Repository $gridP4Repository;
    private GameP4Repository $gameP4Repository;

    private LogService $logService;

    private HubInterface $hub;


    public function __construct(
        EntityManagerInterface $entityManager,
        PlayerP4Repository $playerP4Repository,
        GridP4Repository $gridP4Repository,
        GameP4Repository $gameP4Repository,
        LogService $logService,
        HubInterface $hub,
        LoggerInterface $logger
    ) {
        $this->entityManager = $entityManager;
        $this->playerP4Repository = $playerP4Repository;
        $this->gridP4Repository = $gridP4Repository;
        $this->gameP4Repository = $gameP4Repository;
        $this->logService = $logService;
        $this->hub = $hub;
    }
    

    public function addToken(GameP4 $game, PlayerP4 $player, int $column): bool
    {
        // Check if it's the player's turn
        if (($game->getTurn() === 1 && $player->getId() !== $game->getPlayer1()->getId()) ||
            ($game->getTurn() === 2 && $player->getId() !== $game->getPlayer2()->getId())) {
            return false;
        }

        // Create a new GridP4 entity for the new move
        $latestGrid = $game->getGridStatuses()->last();
        $newGrid = new GridP4($game);
        if ($latestGrid) {
            $newGrid->setData($latestGrid->getData());
        }
        $this->entityManager->persist($newGrid);

        if (!$newGrid->addToken($column, $game->getTurn())) {
            throw new Exception("Column is full.");
        }

        // Check for a winner
        if ($this->checkForWinner($newGrid->getData(), $game->getTurn())) {
            $game->setWinner($game->getTurn());
            $game->setStatus(false); // Game is finished
        } else {
            // Switch turn
            $game->switchTurn();
        }

        $this->entityManager->flush();

        // Rafraîchir l'objet $game pour s'assurer qu'il contient les données mises à jour
        $this->entityManager->refresh($game);
        $this->publishUpdate($game);
        return true;
    }

    private function publishUpdate(GameP4 $game)
    {
        $update = new Update(
            sprintf('/game/p4/%d', $game->getId()),
            json_encode([
                'grid' => $game->getGrid(),
                'turn' => $game->getTurn(),
                'winner' => $game->getWinner(),
            ])
        );

        $this->hub->publish($update);
        
    }
    private function getAvailableRow(GridP4 $grid, int $column): ?int
    {
        for ($row = $grid->getRows() - 1; $row >= 0; $row--) {
            if ($grid->getToken($row, $column) === null) {
                return $row;
            }
        }
        return null;
    }
    // public function getPlayerFromGame(GameP4 $game, string $name): ?PlayerP4
    // {
    //     foreach ($game->getPlayers() as $player) {
    //         if ($player->getUsername() === $name) {
    //             return $player;
    //         }
    //     }
    //     return null;
    // }
    public function getPlayerByUsername(GameP4 $game, string $username): ?PlayerP4
    {
        $player = $this->playerP4Repository->findOneBy(['username' => $username]);

        if ($player) {
            return $player;
        }

        return null;
    }

    private function checkForWinner(array $grid, int $playerId): bool
    {
        // Check horizontal, vertical, and diagonal lines for a winning condition
        $rows = count($grid);
        $cols = count($grid[0]);

        // Check horizontal lines
        for ($row = 0; $row < $rows; $row++) {
            for ($col = 0; $col <= $cols - 4; $col++) {
                if ($grid[$row][$col] === $playerId &&
                    $grid[$row][$col + 1] === $playerId &&
                    $grid[$row][$col + 2] === $playerId &&
                    $grid[$row][$col + 3] === $playerId) {
                    return true;
                }
            }
        }

        // Check vertical lines
        for ($col = 0; $col < $cols; $col++) {
            for ($row = 0; $row <= $rows - 4; $row++) {
                if ($grid[$row][$col] === $playerId &&
                    $grid[$row + 1][$col] === $playerId &&
                    $grid[$row + 2][$col] === $playerId &&
                    $grid[$row + 3][$col] === $playerId) {
                    return true;
                }
            }
        }

        // Check diagonal lines (bottom-left to top-right)
        for ($row = 3; $row < $rows; $row++) {
            for ($col = 0; $col <= $cols - 4; $col++) {
                if ($grid[$row][$col] === $playerId &&
                    $grid[$row - 1][$col + 1] === $playerId &&
                    $grid[$row - 2][$col + 2] === $playerId &&
                    $grid[$row - 3][$col + 3] === $playerId) {
                    return true;
                }
            }
        }

        // Check diagonal lines (top-left to bottom-right)
        for ($row = 0; $row <= $rows - 4; $row++) {
            for ($col = 0; $col <= $cols - 4; $col++) {
                if ($grid[$row][$col] === $playerId &&
                    $grid[$row + 1][$col + 1] === $playerId &&
                    $grid[$row + 2][$col + 2] === $playerId &&
                    $grid[$row + 3][$col + 3] === $playerId) {
                    return true;
                }
            }
        }

        return false;
    }

    public function restartGame(GameP4 $game): void
    {
        // Remove all existing grid statuses for the game
        foreach ($game->getGridStatuses() as $gridStatus) {
            $this->entityManager->remove($gridStatus);
        }
        $this->entityManager->flush();

        // Reset the grid
        $newGrid = new GridP4($game);
        $this->entityManager->persist($newGrid);

        // Reset game properties
        $game->setGridStatuses(new \Doctrine\Common\Collections\ArrayCollection([$newGrid]));
        $game->setTurn(1);
        $game->setWinner(0);
        $game->setStatus(true); // Game is active

        $this->entityManager->flush();

        // Publish the update
        $this->publishUpdate($game);
    }

}







?>