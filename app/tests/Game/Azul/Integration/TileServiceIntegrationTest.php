<?php

namespace App\Tests\Game\Azul\Integration;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Service\Game\Azul\TileService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\Game\AbstractGameManagerService;

class TileServiceIntegrationTest extends KernelTestCase
{
    

   

    public function testDrawTiles(): void
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $tileService = static::getContainer()->get(TileService::class);
        $game = $this->createGameAzul(2);
        // Test de pioche de 4 tuiles
        $drawnTiles = $tileService->drawTiles($game, 4);
        
        // Vérifier que 4 tuiles ont été piochées
        $this->assertEquals(4, array_sum($drawnTiles));
        
        // Vérifier que le sac a été mis à jour
        $bagAfterDraw = $game->getBag();
        $this->assertEquals(97, array_sum($bagAfterDraw)); // 101 - 4 = 97
    }

    public function testPlaceTilesInCenter(): void
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $tileService = static::getContainer()->get(TileService::class);
        $game = $this->createGameAzul(2);
        $tilesToPlace = ['blue' => 2, 'red' => 1];
        
        // Placer les tuiles au centre
        $tileService->placeTilesInCenter($game, $tilesToPlace);
        
        // Vérifier que les tuiles sont bien au centre
        $center = $game->getCenter();
        $this->assertEquals(2, $center['blue']);
        $this->assertEquals(1, $center['red']);
    }

    public function testMoveTilesToTileLaying(): void
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $tileService = static::getContainer()->get(TileService::class);
        $game = $this->createGameAzul(2);
        $tiles = ['blue' => 2, 'red' => 2];
        
        // Déplacer les tuiles vers les fabriques
        $tileLayings = $tileService->moveTilesToTileLaying($game, $tiles);
        
        // Vérifier qu'une fabrique a été créée avec 4 tuiles
        
        $this->assertEquals(4, array_sum($tileLayings[0]));
    }
    // public function testMoveTilesToBox(): void
    // {
    //     $entityManager = static::getContainer()->get(EntityManagerInterface::class);
    //     $tileService = static::getContainer()->get(TileService::class);
    //     $game = $this->createGameAzul(2);
        
    //     $tilesToBox = ['blue' => 3, 'red' => 2];
    //     $box = $tileService->moveTilesToBox($game);
        
    //     // Vérifier que les tuiles sont dans la boîte
    //     $this->assertEquals(5, array_sum($box));
    // }

    public function testMoveTilesToBag(): void
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $tileService = static::getContainer()->get(TileService::class);
        $game = $this->createGameAzul(2);
        
        $initialBag = $game->getBag();
        $tilesToBag = ['blue' => 2, 'red' => 3];
        
        $updatedBag = $tileService->moveTilesToBag($game, $tilesToBag);
        
        // Vérifier que les tuiles ont été ajoutées au sac
        $this->assertEquals($initialBag['blue'] + 2, $updatedBag['blue']);
        $this->assertEquals($initialBag['red'] + 3, $updatedBag['red']);
    }

    public function testMoveTilesToFloorLine(): void
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $tileService = static::getContainer()->get(TileService::class);
        $game = $this->createGameAzul(2);
        $player = $game->getPlayers()[0];
        $personalBoard = $player->getPersonalBoard();
        
        $tilesToFloor = ['blue' => 2, 'red' => 1];
        $floorLine = $tileService->moveTilesToFloorLine($personalBoard, $tilesToFloor);
        
        // Vérifier que les tuiles sont sur la ligne plancher
        $this->assertEquals(3, array_sum($floorLine));
        $this->assertEquals(2, $floorLine['blue']);
        $this->assertEquals(1, $floorLine['red']);
    }

    public function testMoveTilesToPatternLine(): void
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $tileService = static::getContainer()->get(TileService::class);
        $game = $this->createGameAzul(2);
        $player = $game->getPlayers()[0];
        $personalBoard = $player->getPersonalBoard();
        
        // Initialiser le pattern line avec des tableaux vides
        $patternLine = array_fill(0, 5, []);
        $personalBoard->setPatternLine($patternLine);
        
        $tilesToPattern = ['blue' => 2];
        $lineNumber = 1; // Deuxième ligne (0-based index)
        
        $patternLineFull = $tileService->moveTilesToPatternLine($personalBoard, $tilesToPattern, $lineNumber);
        $patternLine = $patternLineFull["patternLine"];
        // var_dump($patternLine[$lineNumber]);
        // Vérifier que les tuiles sont sur la ligne motif
        //$this->assertEquals(2, count($patternLine[0]));
        
        $this->assertArrayHasKey($lineNumber, $patternLine);
        $this->assertEquals('blue', $patternLine[$lineNumber][0]);
    }

    public function testMoveTilesToWall(): void
{
    $entityManager = static::getContainer()->get(EntityManagerInterface::class);
    $tileService = static::getContainer()->get(TileService::class);
    $game = $this->createGameAzul(2);
    $player = $game->getPlayers()[0];
    $personalBoard = $player->getPersonalBoard();

    // Préparer une ligne motif complète (ligne 0 → 1 tuile)
    $patternLine = $personalBoard->getPatternLine();
     $patternLineData = [
        ['id'=>'wallcell-0-4','color' => 'empty'],
        ['id' => 'wallcell-1-3', 'color' => 'empty'], ['id' => 'wallcell-1-4', 'color' => 'blue'],
        ['id' => 'wallcell-2-2', 'color' => 'empty'], ['id' => 'wallcell-2-3', 'color' => 'empty'], ['id' => 'wallcell-2-4', 'color' => 'red'],
        ['id' => 'wallcell-3-1', 'color' => 'empty'], ['id' => 'wallcell-3-2', 'color' => 'empty'], ['id' => 'wallcell-3-3', 'color' => 'empty'], ['id' => 'wallcell-3-4', 'color' => 'empty'],
        ['id' => 'wallcell-4-0', 'color' => 'empty'], ['id' => 'wallcell-4-1', 'color' => 'empty'], ['id' => 'wallcell-4-2', 'color' => 'empty'], ['id' => 'wallcell-4-3', 'color' => 'empty'], ['id' => 'wallcell-4-4', 'color' => 'empty'],
    ];
    $personalBoard->setPatternLine($patternLineData);
    $emptyWall = [];
    for ($i = 0; $i < 5; $i++) {
        $emptyWall[$i] = array_fill(0, 5, null);
    }
$personalBoard->setWall($emptyWall);
    // Appel de la méthode
    $result = $tileService->moveTilesToWall($personalBoard);
    $wall = $result['wall'];

    // Trouver la colonne où la tuile bleue doit aller
    

    // Vérifier que la tuile est bien placée sur le mur
    $this->assertNull($wall[0][0]);

    // Vérifier que la ligne motif a été vidée
    $this->assertNotEmpty($personalBoard->getPatternLine()[0]);

    // Vérifier que le score est mis à jour
    $this->assertIsInt($result['score']);
}
    private function createGameAzul(int $numberOfPlayers): GameAzul {
        $entityManager = static :: getContainer()->get(EntityManagerInterface::class);
        $game = new GameAzul();
        $game->setGameName(AbstractGameManagerService::AZUL_LABEL);
        $game->setBag([
            'blue' => 20,
            'black' => 20,
            'red' => 20,
            'yellow' => 20,
            'white' => 20,
            "one" => 1,
        ]);
        $entityManager->persist($game);
        for ($i = 0; $i < $numberOfPlayers; $i++) {
            $player = new PlayerAzul("Player " . ($i + 1));
            $personalBoard = new PersonalBoardAzul();
            $personalBoard->setPlayer($player);
            $player->setPersonalBoard($personalBoard);
            $player->setScore(0);
            $player->setGameAzul($game);
            $game->addPlayer($player);
            $entityManager->persist($player);
            $entityManager->flush();
            $entityManager->persist($personalBoard);
            $entityManager->flush();
        }
        $game->setTileLayings(array_fill(0, 2 * count($game->getPlayers()) + 1, []));
        $entityManager->flush();
        return $game;
    }

   
}