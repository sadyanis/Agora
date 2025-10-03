<?php

namespace App\Tests\Game\Azul\Integration\Service;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\TileLayingAzul;
use App\Entity\Game\Azul\TileAzul;
use App\Service\Game\Azul\RoundService;
use App\Service\Game\Azul\TileService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\Game\AbstractGameManagerService;
use Exception;

class RoundServiceIntegrationTest extends KernelTestCase{


    public function testInitializeFirstRound(): void {
        $azulRoundService = static :: getContainer()->get(RoundService::class);
        $entityManager = static :: getContainer()->get(EntityManagerInterface::class);
        $tileService = static :: getContainer()->get(TileService::class);
        $RoundService = static :: getContainer()->get(RoundService::class);
        $game = $this->createGameAzul(2);
        
        $RoundService->initializeFirstRound($game);
        // verifier que $bag n'est pas vide
        $this->assertNotEmpty($game->getBag());
        // verifier que bag["one"] n'existe pas
        $this->assertArrayNotHasKey("one", $game->getBag());
        // verifier que center == ["one" => 1]
        $this->assertEquals([["one" => 1]], $game->getCenter());
        // verifier que tileLayings contien 5 fabriques
        $this->assertCount(5, $game->getTileLayings());
        // verifier que chaque fabriques contien 4 tuiles (la somme de ces valeurs doit etre égale à 20)
        foreach ($game->getTileLayings() as $tileLaying => $count) {
            $tileCount = array_sum($count);
            $this->assertSame(4, $tileCount);
        }
        
        
    }
    public function testInitializeNextRoundWhenIsNotEndOfRound(): void {
        
        $entityManager = static :: getContainer()->get(EntityManagerInterface::class);
        $tileService = static :: getContainer()->get(TileService::class);
        $RoundService = static :: getContainer()->get(RoundService::class);
        $game = $this->createGameAzul(2);
        $game->setCenter([
            'blue' => 4,
            'black' => 5,
            'red' => 2,
            'yellow' => 1,
            'white' => 4,
            
        ]);
        
        $entityManager->persist($game);
        $entityManager->flush();
        $currentbag = $game->getBag();
        $currentCenter = $game->getCenter();
        $RoundService->initializeNextRound($game);

        $this->assertSame($currentCenter, $game->getCenter());
        // verifier que $bag n'est pas vide
        $this->assertNotEmpty($game->getBag());
        $this->assertSame($currentbag, $game->getBag());

        // verifier que bag["one"] existe
        $this->assertArrayHasKey("one", $game->getBag()); 
        
        
        
    }
    public function testInitializeNextRoundWhenIsEndOfRound(): void {
        $entityManager = static :: getContainer()->get(EntityManagerInterface::class);
        $tileService = static :: getContainer()->get(TileService::class);
        $RoundService = static :: getContainer()->get(RoundService::class);
        $game = $this->createGameAzul(2);
        // set a empty tileLaying
        $game->setTileLayings([]);
       
        
        $entityManager->persist($game);
        $entityManager->flush();
        
        
        $RoundService->initializeNextRound($game);

        // verifier que bag n'est pas vide
        $this->assertNotEmpty($game->getBag());
        // verifier que bag["one"] n'existe pas
          $this->assertArrayNotHasKey("one", $game->getBag());
        // verifier que chaque fabriques contien 4 tuiles (la somme de ces valeurs doit etre égale à 20)
         foreach ($game->getTileLayings() as $tileLaying => $count) {
            $tileCount = array_sum($count);
           $this->assertSame(4, $tileCount);
         }
        // verifier que tileLayings contien 5 fabriques
      $this->assertCount(0, $game->getTileLayings());
         //verifier que center == ["one" => 1]
        $this->assertEquals([["one" => 1]], $game->getCenter());
        
    }

    public function testHandlePlayerTurn(): void {
        $entityManager = static :: getContainer()->get(EntityManagerInterface::class);
        $game = $this->createGameAzul(2);
        $game->setLaunched(true);
        $entityManager->persist($game);
        $entityManager->flush();
        $azulRoundService = static :: getContainer()->get(RoundService::class);
        $azulRoundService->handlePlayerTurn($game, "Player 1");
        // verifier que le joueur 1 est le joueur actif
        foreach ($game->getPlayers() as $player) {
            if ($player->getUsername() == "Player 1") {
                $this->assertTrue($player->isTurnOfPlayer());
            } else {
                $this->assertFalse($player->isTurnOfPlayer());
            }
        }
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
            $personalBoard->setWall(array_fill(0, 5, array_fill(0, 5, null)));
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