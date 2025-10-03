<?php
// src/Entity/Game/Puissance4/GameP4.php
namespace App\Entity\Game\Puissance4;

use App\Entity\Game\DTO\Game;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Service\Game\AbstractGameManagerService;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Game\Puissance4\GameP4Repository;

#[ORM\Entity(repositoryClass: GameP4Repository::class)]
class GameP4 extends Game
{

    #[ORM\ManyToOne(targetEntity: PlayerP4::class)]
    #[ORM\JoinColumn(name: 'player_id1', referencedColumnName: 'id', nullable: false)]
    private PlayerP4 $player1;

    #[ORM\ManyToOne(targetEntity: PlayerP4::class)]
    #[ORM\JoinColumn(name: 'player_id2', referencedColumnName: 'id', nullable: true)]
    private ?PlayerP4 $player2 = null;

    #[ORM\Column(type: 'boolean')]
    private bool $status = true; // 1 = actif, 0 = terminé

    #[ORM\Column(type: 'integer')]
    private int $turn = 1; // 1 = player1, 2 = player2

    #[ORM\Column(type: 'integer')]
    private ?int $winner; // 1 = player1, 2 = player2

    /**
     * Get the value of turn
     * @return int
     */
    public function getTurn(): int
    {
        return $this->turn;
    }

    /**
     * Set the value of turn
     * @param int $turn
     */
    public function setTurn(int $turn): void
    {
        $this->turn = $turn;
    }

    /**
     * Get the value of winner
     * @return int
     */
    public function getWinner(): ?int
    {
        return $this->winner;
    }

    /**
     * Set the value of winner
     * @param int $winner
     */
    public function setWinner(int $winner): void
    {
        $this->winner = $winner;
    }


    #[ORM\OneToMany(mappedBy: 'game', targetEntity: GridP4::class, orphanRemoval: true)]
    private Collection $gridStatuses;

    public function __construct(PlayerP4 $player1)
    {
        $this->player1 = $player1;
        $this->player2 = null;

        $this->gridStatuses = new ArrayCollection();
        $this->setGameName(AbstractGameManagerService::P4_LABEL);
    }




    /**
     * @return Collection<int, GridP4>
     */
    public function getGridStatuses(): Collection
    {
        return $this->gridStatuses;
    }

    public function setGridStatuses(\Doctrine\Common\Collections\Collection $gridStatuses): void
{
    $this->gridStatuses = $gridStatuses;
}

    public function addGridStatus(GridP4 $gridStatus): static
    {
        if (!$this->gridStatuses->contains($gridStatus)) {
            $this->gridStatuses->add($gridStatus);
           // $gridStatus->setGame($this);
        }

        return $this;
    }

    public function removeGridStatus(GridP4 $gridStatus): static
    {
        if ($this->gridStatuses->removeElement($gridStatus) && $gridStatus->getGame() === $this) {
            $gridStatus->setGame(null);
        }

        return $this;
    }

    /**
     * Get the grid as a 2D array
     * @return array
     */
    public function getGrid(): array
    {
        $latestGrid = $this->gridStatuses->last();
        $grid = [];
        if ($latestGrid) {
            foreach ($latestGrid->getData() as $row => $columns) {
                foreach ($columns as $column => $value) {
                    $grid[$row][$column] = $value;
                }
            }
        }
        return $grid;
    }

    

    /**
     * Get player1
     * @return PlayerP4
     */
    public function getPlayer1(): PlayerP4
    {
        return $this->player1;
    }

    /**
     * Set the value of playerId1
     * @param PlayerP4 $playerId1
     */
    public function setPlayerId1(int $playerId1): void
    {
        $this->player1 = $playerId1;
    }

    /**
     * Get the value of playerId2
     * @return PlayerP4
     */
    public function getPlayer2(): ?PlayerP4
    {
        return $this->player2;
    }

    /**
     * Set the value of playerId2
     * @param PlayerP4 $playerId2
     */
    public function setPlayer2(PlayerP4 $player2): void
    {
        $this->player2 = $player2;
    }

    /**
     * Get the value of status
     * @return bool
     */
    public function getStatus(): bool
    {
        return $this->status;
    }

    /**
     * Set the value of status
     * @param bool $status
     */
    public function setStatus(bool $status): void
    {
        $this->status = $status;
    }


    public function switchTurn(): void { $this->turn = $this->turn === 1 ? 2 : 1; }

    public function getWinningCombination(): ?array
    {
        $grid = $this->getGrid(); // Get the current grid state
    
        foreach ($grid as $row => $columns) {
            foreach ($columns as $col => $token) {
                if ($token !== null && $token !== 0) { // Ensure the cell is not empty
                    // Check horizontal
                    if ($this->checkDirection($grid, $row, $col, 0, 1)) {
                        return $this->getCoordinates($grid, $row, $col, 0, 1, $token);
                    }
                    // Check vertical
                    if ($this->checkDirection($grid, $row, $col, 1, 0)) {
                        return $this->getCoordinates($grid, $row, $col, 1, 0, $token);
                    }
                    // Check diagonal (top-left to bottom-right)
                    if ($this->checkDirection($grid, $row, $col, 1, 1)) {
                        return $this->getCoordinates($grid, $row, $col, 1, 1, $token);
                    }
                    // Check diagonal (bottom-left to top-right)
                    if ($this->checkDirection($grid, $row, $col, -1, 1)) {
                        return $this->getCoordinates($grid, $row, $col, -1, 1, $token);
                    }
                }
            }
        }
    
        return null; // No winning combination found
    }
    private function checkDirection(array $grid, int $row, int $col, int $rowDir, int $colDir): bool
    {
        $token = $grid[$row][$col];
        $count = 1;
    
        // Check in the positive direction
        for ($i = 1; $i < 4; $i++) {
            $newRow = $row + $i * $rowDir;
            $newCol = $col + $i * $colDir;
    
            if (isset($grid[$newRow][$newCol]) && $grid[$newRow][$newCol] === $token) {
                $count++;
            } else {
                break;
            }
        }
    
        // Check in the negative direction
        for ($i = 1; $i < 4; $i++) {
            $newRow = $row - $i * $rowDir;
            $newCol = $col - $i * $colDir;
    
            if (isset($grid[$newRow][$newCol]) && $grid[$newRow][$newCol] === $token) {
                $count++;
            } else {
                break;
            }
        }
    
        return $count >= 4; // Return true if there are at least 4 consecutive tokens
    }

    private function getCoordinates(array $grid, int $row, int $col, int $rowDir, int $colDir, $token): array
    {
        $coordinates = [[ $row, $col ]]; // Start with the initial token's coordinates
    
        // Check in the positive direction
        for ($i = 1; $i < 4; $i++) {
            $newRow = $row + $i * $rowDir;
            $newCol = $col + $i * $colDir;
    
            if (isset($grid[$newRow][$newCol]) && $grid[$newRow][$newCol] === $token) {
                $coordinates[] = [$newRow, $newCol];
            } else {
                break;
            }
        }
    
        // Check in the negative direction
        for ($i = 1; $i < 4; $i++) {
            $newRow = $row - $i * $rowDir;
            $newCol = $col - $i * $colDir;
    
            if (isset($grid[$newRow][$newCol]) && $grid[$newRow][$newCol] === $token) {
                array_unshift($coordinates, [$newRow, $newCol]); // Add to the beginning of the array
            } else {
                break;
            }
        }
    
        return $coordinates;
    }
}
