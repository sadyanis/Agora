<?php
namespace App\Service\Game\Azul;

use App\Entity\Game\Azul\PlayerAzul;
use Doctrine\ORM\EntityManagerInterface;

class ScoringService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function calculateScore(PlayerAzul $player): int
{
    $personalBoard = $player->getPersonalBoard();
    $wall = $personalBoard->getWall();
    $floorLine = $personalBoard->getFloorLine();

    $score = 0;
    $visited = [];

    $rows = count($wall);
    $cols = count($wall[0]);

    for ($row = 0; $row < $rows; $row++) {
        for ($col = 0; $col < $cols; $col++) {
            if ($wall[$row][$col] !== null && empty($visited[$row][$col])) {
                $score += $this->exploreAndScore($wall, $row, $col, $visited);
            }
        }
    }

    // Penalty
    $score -= $this->calculateFloorLinePenalty($floorLine);

    return  $score;
}
private function exploreAndScore(array $wall, int $rowIndex, int $colIndex, array &$visited): int
{
    $visited[$rowIndex][$colIndex] = true;
    $score = 1;

    $hasHorizontal = false;
    $hasVertical = false;

    
    if (isset($wall[$rowIndex][$colIndex - 1]) && $wall[$rowIndex][$colIndex - 1] !== null) {
        $hasHorizontal = true;
    }
    if (isset($wall[$rowIndex][$colIndex + 1]) && $wall[$rowIndex][$colIndex + 1] !== null) {
        $hasHorizontal = true;
    }
    if (isset($wall[$rowIndex - 1][$colIndex]) && $wall[$rowIndex - 1][$colIndex] !== null) {
        $hasVertical = true;
    }
    if (isset($wall[$rowIndex + 1][$colIndex]) && $wall[$rowIndex + 1][$colIndex] !== null) {
        $hasVertical = true;
    }

    // si une tuile appartien à la même ligne ou colonne on ajoute 1 point
    if ($hasHorizontal && $hasVertical) {
        $score += 1;
    }

    // directions
    $directions = [
        [-1, 0], 
        [1, 0],  
        [0, -1], 
        [0, 1],  
    ];

    foreach ($directions as [$dRow, $dCol]) {
        $newRow = $rowIndex + $dRow;
        $newCol = $colIndex + $dCol;

        if (
            isset($wall[$newRow][$newCol]) &&
            $wall[$newRow][$newCol] !== null &&
            empty($visited[$newRow][$newCol])
        ) {
            $score += $this->exploreAndScore($wall, $newRow, $newCol, $visited);
        }
    }

    return $score;
}


    

    private function calculateTileScore(array $wall, int $rowIndex, int $colIndex): int
    {
        $score = 1;

        // Calculate points for connected tiles in the same row
        $rowCount = 1;
        for ($i = $colIndex - 1; $i >= 0 && $wall[$rowIndex][$i] !== null; $i--) {
            $rowCount++;
        }
        for ($i = $colIndex + 1; $i < count($wall[$rowIndex]) && $wall[$rowIndex][$i] !== null; $i++) {
            $rowCount++;
        }
        if ($rowCount > 1) {
            $score += $rowCount - 1;
        }

        // Calculate points for connected tiles in the same column
        $colCount = 1;
        for ($i = $rowIndex - 1; $i >= 0 && $wall[$i][$colIndex] !== null; $i--) {
            $colCount++;
        }
        for ($i = $rowIndex + 1; $i < count($wall) && $wall[$i][$colIndex] !== null; $i++) {
            $colCount++;
        }
        if ($colCount > 1) {
            $score += $colCount - 1;
        }

        return $score;
    }

    public function calculateFloorLinePenalty(array $floorLine): int
    {
        $penaltyPoints = [1, 1, 2, 2, 2, 3, 3];
        $penalty = 0;
        $filtredFloorLine = array_filter($floorLine, function ($tile) {
            return isset($tile['color']) && $tile['color'] !== 'empty';
        });
       
    
       
        $index = 0;
        foreach ($filtredFloorLine as $tile){
            $penalty += $penaltyPoints[$index];
            $index++;
        }
        return $penalty;
    }

    public function updateScore(PlayerAzul $player): void
    {
        $score = $this->calculateScore($player);
        $player->setScore($score);
        $this->entityManager->persist($player);
        $this->entityManager->flush();
    }
}