<?php
namespace App\Service\Game\Azul;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\AzulParameters;
use App\Service\Game\LogService;
use App\Service\Game\Azul\ScoringService;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Game\Azul\AzulTranslation;


class TileService
{
    private EntityManagerInterface $entityManager;
    private LogService $logService;
    private ScoringService $scoringService;

    public function __construct(
        EntityManagerInterface $entityManager,
        LogService $logService,
        ScoringService $scoringService,
    ) {
        $this->entityManager = $entityManager;
        $this->logService = $logService;
        $this->scoringService = $scoringService;
    }

// WORKED ---------------------------------------------------
    public function drawTiles(GameAzul $game, int $count): array
    {
        $bag = $game->getBag();
        $drawnTiles = [];
        $tiles = [];
        //test a faire sur le count et le nbr de tuiles restantes dans le sac
        $lefCount = array_sum($bag);
        if($count > array_sum($bag)){   
            $count = $lefCount;
        }
        // Exclusion de la tuile premier joueur
        $tileOne = $bag["one"] ?? 0;
        unset($bag["one"]);

        // Transformer les données du sac en un tableau 
        foreach ($bag as $color => $quantity) {
            $tiles = array_merge($tiles, array_fill(0, $quantity, $color));
        }

        // Mélanger le tableau de tuiles
        shuffle($tiles);

        // On pioche le nombre demandé
        $pickedTiles = array_slice($tiles, 0, $count);

        // Transformer les tuiles piochées en format clé-valeur
        $drawnTiles = array_count_values($pickedTiles);

        // Reconstruction du sac (en retirant les tuiles piochées)
        $remainingTiles = array_slice($tiles, $count);
        $newBag = array_count_values($remainingTiles);

        // Ajout de la tuile premier joueur au sac si elle existait
        if ($tileOne > 0) {
            $newBag['one'] = $tileOne;
        }

        // Assurer que toutes les couleurs sont présentes (sinon, mettre à 0)
        foreach (array_keys($bag) as $color) {
            if (!isset($newBag[$color])) {
                $newBag[$color] = 0;
            }
        }

        // Mise à jour du sac de tuiles
        $game->setBag($newBag);
        $this->entityManager->persist($game);
        $this->entityManager->flush();

        return $drawnTiles; // Retourne un tableau clé-valeur avec les tuiles piochées
    }

// WORKED ---------------------------------------------------
    public function placeTilesInCenter(GameAzul $game,array $tiles): void
    {
        // on doit faire appel a la fabrique 

        // Vérifier et convertir le format des tuiles en clé-valeur
        if (!empty($tiles) && array_values($tiles) === $tiles) {
            // Si le tableau est une liste simple on le convertit en un tableau clé-valeur
            $tiles = array_count_values($tiles);
        }

        $center = $game->getCenter();

        // Ajouter les tuiles au centre
        foreach ($tiles as $tile => $quantity) {
            if (isset($center[$tile])) {
                $center[$tile] += $quantity;
            } else {
                $center[$tile] = $quantity;
            }
        }

        // Mise à jour du centre et de la base de données
        $game->setCenter($center);
        $this->entityManager->persist($game);
        $this->entityManager->flush();
    }

// WORKED ---------------------------------------------------
    public function moveTilesToTileLaying(GameAzul $game, array $tiles): array
    {
        $tileLayings = $game->getTileLayings();

        // Vérifier si les tuiles passées en paramètre sont sous forme clé-valeur
        if (!empty($tiles) && array_values($tiles) === $tiles) {
            $tiles = array_count_values($tiles); // convertir en clé-valeur
        }

        $tilesToPlace = [];
        foreach ($tiles as $color => $quantity) {
            $tilesToPlace = array_merge($tilesToPlace, array_fill(0, $quantity, $color));
        }

        // Mélanger le tableau de tuiles
        shuffle($tilesToPlace);

        // Déterminer le nombre de tuiles qui vont recevoir 4 tuiles exactement
        $numFullTileLaying = intdiv(count($tilesToPlace), 4);
        $remainingTiles = count($tilesToPlace) % 4; // Nombre de tuiles restantes

        // Distribuer les tuiles dans les fabriques
        $tileLayingIndex = 0;
        for ($i = 0; $i < $numFullTileLaying; $i++) {
            $tileLayings[$tileLayingIndex] = array_count_values(array_slice($tilesToPlace, $tileLayingIndex * 4, 4));
            $tileLayingIndex++;
        }

        // Distribuer les tuiles restantes
        if ($remainingTiles > 0) {
            $tileLayings[$tileLayingIndex] = array_count_values(array_slice($tilesToPlace, $tileLayingIndex * 4, $remainingTiles));
        }

        // Mise à jour des fabriques et de la base de données
        $game->setTileLayings($tileLayings);
        $this->entityManager->persist($game);
        $this->entityManager->flush();

        return $tileLayings;
    }



    public function moveTilesToBox(GameAzul $game): array
    {
        // Vérifier le format du tableau des tuiles passé en paramétres
        if(!empty($tiles) && array_values($tiles) === $tiles){
            $tiles = array_count_values($tiles);
        }

        // On récupère la boîte de tuiles et on vérifie si la couleur existe déjà
        $box = $game->getBox();
        foreach($tiles as $color => $quantity){
            if($box[$color]){
                $box[$color] += $quantity; // ajouter la quantité de tuiles à la couleur existante
            }else{
                $box[$color] = $quantity; // ajouter la couleur et sa quantité
            }
        }

        // Mise à jour de la boîte et de la base de données
        $game->setBox($box);
        $this->entityManager->persist($game);
        $this->entityManager->flush();

        return $box;
       
    }

    public function moveTilesToBag(GameAzul $game, array $tiles): array{
         // Vérifier le format du tableau des tuiles passé en paramétres
         if(!empty($tiles) && array_values($tiles) === $tiles){
            $tiles = array_count_values($tiles);
        }

        // On récupère le sac de tuiles et on vérifie si la couleur existe déjà
        $bag = $game->getBag();
        foreach($tiles as $color => $quantity){
            if($bag[$color]){
                $bag[$color] += $quantity;
            }else{
                $bag[$color] = $quantity;
            }
        }

        // Mise à jour du sac et de la base de données
        $game->setBag($bag);
        $this->entityManager->persist($game);
        $this->entityManager->flush();

        return $bag;
    }

    public function moveTilesToFloorLine(PersonalBoardAzul $personalBoard, array $tiles): array{
        // Vérifier le format du tableau des tuiles passé en paramétres
        if(!empty($tiles) && array_values($tiles) === $tiles){
            $tiles = array_count_values($tiles);
        }

       // On récupère la lignePlancher 
         $floorLine = $personalBoard->getFloorLine();
         // Vérification de l'espace disponible dans la lignePlancher
         $remainingSpace = AzulParameters::MAX_NUMBER_OF_FLOOR_TILES - count($floorLine);

            // Si l'espace n'est pas suffisant on les placent dans la boîte
            if($remainingSpace < count($tiles)){
                $tilesToMoveToBox = array_slice($tiles, $remainingSpace);
                $this->moveTilesToBox($personalBoard->getPlayer()->getGameAzul(), $tilesToMoveToBox);
            }else{
                // Sinon on ajoute les tuiles à la lignePlancher
                foreach($tiles as $color => $quantity){
                    if (isset($floorLine[$color])) {
                        $floorLine[$color] += $quantity;  // Ajouter la quantité de tuiles de cette couleur à la ligne de sol
                    } else {
                        $floorLine[$color] = $quantity;  // Ajouter la couleur avec sa quantité
                    }
                }
                $personalBoard->setFloorLine($floorLine);
            }

            // Mise à jour de la lignePlancher et de la base de données
            $this->entityManager->persist($personalBoard);
            $this->entityManager->flush();

            return $floorLine;

    }

    public function moveTilesToPatternLine(PersonalBoardAzul $personalBoard, array $tiles, int $lineNumber): array
    {
        // Vérifier le format du tableau des tuiles passé en paramètre
        if (!empty($tiles) && array_values($tiles) === $tiles) {
            $tiles = array_count_values($tiles);
        }

        // Récupérer la ligne motif
        $patternLine = $personalBoard->getPatternLine();
        if ($lineNumber < 0 || $lineNumber > 4) {
            throw new \InvalidArgumentException("AzulTranslation::RESPONSE_TILE_INVALID_POSITION");
        }

        // Récupérer la ligne motif sélectionnée
        $selectedPatternLine = $patternLine[$lineNumber];

        // Vérifier si la ligne est vide ou si elle contient déjà des tuiles de la même couleur que celles qu'on veut ajouter
        $selectedColor = array_key_first($tiles);
        if (!empty($selectedPatternLine) && $selectedPatternLine[0] != $selectedColor) {
            throw new \InvalidArgumentException("AzulTranslation::RESPONSE_CANNOT_PLACE_TILE_ON_PATTERN_LINE");
        }

        // Vérifier si la ligne motif est pleine
        if (count($selectedPatternLine) >= AzulParameters::MAX_PATTERN_LINE_LENGTH) {
            throw new \InvalidArgumentException("AzulTranslation::RESPONSE_PATTERN_LINE_FULL");
        }

        // Calculer l'espace restant dans la ligne motif
        $remainingSpace = AzulParameters::MAX_PATTERN_LINE_LENGTH - count($selectedPatternLine);

        foreach ($tiles as $color => $quantity) {
            if ($quantity > 0) {
                // Calculer combien de tuiles peuvent être placées dans la ligne motif
                $tilesToPlace = min($remainingSpace, $quantity);

                // Ajouter les tuiles à la ligne motif
                $selectedPatternLine = array_merge($selectedPatternLine, array_fill(0, $tilesToPlace, $color));
                $tiles[$color] -= $tilesToPlace;

                // S'il reste encore des tuiles, on fait appel à la fonction moveTilesToFloorLine
                if ($tiles[$color] > 0) {
                    $this->moveTilesToFloorLine($personalBoard, [$color => $tiles[$color]]);
                }

                $remainingSpace -= $tilesToPlace;

                // Si la ligne choisie n'a plus d'espace après l'ajout des tuiles, on arrête
                if ($remainingSpace == 0) {
                    break;
                }
            }
        }

        // Mise à jour de la ligne motif et de la base de données
        $patternLine[$lineNumber] = $selectedPatternLine;
        $personalBoard->setPatternLine($patternLine);
        $this->logService->sendPlayerLog(
            $personalBoard->getPlayer()->getGameAzul(),
            $personalBoard->getPlayer(),
            $personalBoard->getPlayer()->getUsername() . "AzulTranslation::PLACE_TILE" . " sur la ligne " . ($lineNumber + 1)
        );

        $this->entityManager->persist($personalBoard);
        $this->entityManager->flush();

        return [
            'patternLine' => $patternLine,
            'floorLine' => $personalBoard->getFloorLine(),
        ];
    }
        

 
    public function moveTilesToWall(PersonalBoardAzul $personalBoard): array
    {
        // Récupérer les données actuelles
        $wall = $personalBoard->getWall();
        $patternLineCells = $personalBoard->getPatternLine();
        $floorLine = $personalBoard->getFloorLine();
        $player = $personalBoard->getPlayer();
        $tilesMoved = [];
    
        // Convertir les cellules en tableau si nécessaire
        $patternLineCells = array_map(function($cell) {
            return is_object($cell) ? (array)$cell : $cell;
        }, $patternLineCells);
    
        // Organiser les cellules par ligne
        $organizedLines = $this->transformWallCells($patternLineCells);
    
        // Vérifier quelles lignes sont complètes
        $completeLines = $this->checkCompleteLines($organizedLines);
    
        // Traiter chaque ligne
        foreach ($completeLines as $rowIndex => $isComplete) {
            if ($isComplete) {
                // Trouver la première couleur non-vide dans la ligne
                $color = null;
                foreach ($organizedLines[$rowIndex] as $tileColor) {
                    if ($tileColor !== 'empty') {
                        $color = $tileColor;
                        break;
                    }
                }
    
                if ($color !== null) {
                    // Trouver la colonne appropriée dans le mur
                    $col = $this->getWallColumnForRowAndColor($rowIndex, $color);
    
                    if ($col !== false && $wall[$rowIndex][$col] === null) {
                        // Placer la tuile sur le mur
                        $wall[$rowIndex][$col] = $color;
                        $tilesMoved[] = [
                            'row' => $rowIndex,
                            'col' => $col,
                            'color' => $color
                        ];
    
                        // Marquer toutes les tuiles de cette ligne comme 'empty'
                        foreach ($patternLineCells as &$cell) {
                            // Gérer à la fois les tableaux et objets convertis
                            $cell = is_object($cell) ? (array)$cell : $cell;
                            preg_match('/wallcell-(\d+)-(\d+)/', $cell['id'], $matches);
                            $cellRow = (int)$matches[1];
                            if ($cellRow === $rowIndex) {
                                $cell['color'] = 'empty';
                            }
                        }
                        unset($cell); // Important : briser la référence
                    }
                }
            }
        }
    

        // Mettre à jour les données
        $personalBoard->setWall($wall);
        $personalBoard->setPatternLine($patternLineCells);
        $personalBoard->setFloorLine($floorLine);
    
        // Calculer le score
        $this->scoringService->updateScore($player);
        $newScore = $player->getScore();
    
        $this->entityManager->flush();
    
        return [
            'success' => true,
            'wall' => $wall,
            'patternLine' => $patternLineCells,
            'score' => $newScore,
            'tilesMoved' => $tilesMoved
        ];
    }

    
    private function getWallColumnForRowAndColor(int $row, string $color): int
    {
        // L'ordre des couleurs pour chaque ligne du mur (spécifique à Azul)
        // Le premier chiffre est la ligne, et le deuxième est la colonne pour la couleur
        $colorOrder = [
            ['blue', 'yellow', 'red', 'black', 'white'],
            ['white', 'blue', 'yellow', 'red', 'black'],
            ['black', 'white', 'blue', 'yellow', 'red'],
            ['red', 'black', 'white', 'blue', 'yellow'],
            ['yellow', 'red', 'black', 'white', 'blue']
        ];
    
        // Retourner la colonne de la couleur pour la ligne donnée
        $col = array_search($color, $colorOrder[$row]);
    
        return ($col !== false) ? $col : false; // Si la couleur n'est pas trouvée, on retourne false
    }

    private function transformWallCells(array $wallCells): array
    {
        $result = [];
    
        // Trier les cellules par ordre de ligne et colonne
        usort($wallCells, function ($a, $b) {
            // Convertir en tableau si c'est un objet
            $a = is_object($a) ? (array)$a : $a;
            $b = is_object($b) ? (array)$b : $b;
    
            preg_match('/wallcell-(\d+)-(\d+)/', $a['id'], $matchesA);
            preg_match('/wallcell-(\d+)-(\d+)/', $b['id'], $matchesB);
            
            $rowA = (int)$matchesA[1];
            $colA = (int)$matchesA[2];
            $rowB = (int)$matchesB[1];
            $colB = (int)$matchesB[2];
            
            if ($rowA === $rowB) {
                return $colA <=> $colB;
            }
            return $rowA <=> $rowB;
        });
    
        foreach ($wallCells as $cell) {
            
            // Convertir en tableau si c'est un objet
            $cell = is_object($cell) ? (array)$cell : $cell;
            
           
            preg_match('/wallcell-(\d+)-(\d+)/', $cell['id'], $matches);
            
            if (count($matches) === 3) {
                $rowIndex = (int)$matches[1];
                $colIndex = (int)$matches[2];
                
                if (!isset($result[$rowIndex])) {
                    $result[$rowIndex] = [];
                }
                
                // Ajouter la couleur à la position correspondante
                $result[$rowIndex][$colIndex] = $cell['color'];
            }
        }
    
        // Réorganiser les tableaux pour avoir des index séquentiels
        foreach ($result as &$row) {
            ksort($row);
            $row = array_values($row);
        }
        unset($row);
    
        return $result;
    }
    public function checkCompleteLines($patternLines): array
    {
        // Convertir en tableau si c'est un objet
        if (is_object($patternLines)) {
            $patternLines = json_decode(json_encode($patternLines), true);
        }
    
        $result = [];
        foreach ($patternLines as $rowIndex => $line) {
            // Convertir la ligne en tableau si nécessaire
            if (is_object($line)) {
                $line = (array)$line;
            }
    
            $expectedCount = $rowIndex + 1;
            $filledCount = 0;
    
            foreach ($line as $tile) {
                // Gérer à la fois les tableaux et objets
                $color = is_array($tile) 
                    ? ($tile['color'] ?? 'empty') 
                    : (is_object($tile) ? ($tile->color ?? 'empty') : $tile);
                
                if ($color !== 'empty') {
                    $filledCount++;
                }
            }
    
            $result[$rowIndex] = ($filledCount >= $expectedCount);
        }
    
        return $result;
    }


    

    

   
}
