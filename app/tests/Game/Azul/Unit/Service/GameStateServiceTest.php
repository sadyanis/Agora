<?php

namespace App\Tests\Service\Game\Azul;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Service\Game\Azul\GameStateService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class GameStateServiceTest extends TestCase
{
    private GameStateService $service;
    private $entityManagerMock;

    protected function setUp(): void
    {
        $this->entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $this->service = new GameStateService($this->entityManagerMock);
    }

    public function testCheckEndOfGameWhenWallComplete()
    {
        // Création d'un jeu avec un joueur ayant un mur complet
        $game = new GameAzul();
        $player = new PlayerAzul('testplayer');
        $personalBoard = new PersonalBoardAzul();
        
        // Mur complet (une ligne avec 5 tuiles)
        $wall = [
            [1, 1, 1, 1, 1], // Ligne complète
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0]
        ];
        
        $personalBoard->setWall($wall);
        $player->setPersonalBoard($personalBoard);
        $game->addPlayer($player);

        // Mock EntityManager
        

        $result = $this->service->checkEndOfGame($game);
        $this->assertTrue($result);
    }

    public function testCheckEndOfGameWhenWallNotComplete()
    {
        // Création d'un jeu avec un joueur ayant un mur incomplet
        $game = new GameAzul();
        $player = new PlayerAzul('testplayer');
        $personalBoard = new PersonalBoardAzul();
        
        // Mur incomplet
        $wall = [
            [1, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0]
        ];
        
        $personalBoard->setWall($wall);
        $player->setPersonalBoard($personalBoard);
        $game->addPlayer($player);

        // Mock EntityManager
        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($game);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $result = $this->service->checkEndOfGame($game);
        $this->assertFalse($result);
    }

    public function testDetermineWinnerWithSingleWinner()
    {
        $game = new GameAzul();
        
        $player1 = new PlayerAzul('player1');
        $player1->setScore(10);
        
        $player2 = new PlayerAzul('player2');
        $player2->setScore(15);
        
        $game->addPlayer($player1);
        $game->addPlayer($player2);

        // Mock EntityManager
        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($game);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $winners = $this->service->determineWinner($game);
        
        $this->assertCount(1, $winners);
        $this->assertEquals('player2', $winners[0]->getUsername());
    }

    public function testDetermineWinnerWithTie()
    {
        $game = new GameAzul();
        
        $player1 = new PlayerAzul('player1');
        $player1->setScore(15);
        
        $player2 = new PlayerAzul('player2');
        $player2->setScore(15);
        
        $game->addPlayer($player1);
        $game->addPlayer($player2);

        // Mock EntityManager
        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($game);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $winners = $this->service->determineWinner($game);
        
        $this->assertCount(2, $winners);
        $this->assertEquals(15, $winners[0]->getScore());
        $this->assertEquals(15, $winners[1]->getScore());
    }

    // public function testManageGameTransitionsFromSetupToPlaying()
    // {
    //     $game = new GameAzul();
    //     $game->setCurrentPhase(GameAzul::PHASE_SETUP);
    //     $game->setLaunched(true);

    //     // Mock EntityManager
    //     $this->entityManagerMock->expects($this->once())
    //         ->method('persist')
    //         ->with($game);
    //     $this->entityManagerMock->expects($this->once())
    //         ->method('flush');

    //     $this->service->manageGameTransitions($game);
        
    //     $this->assertEquals(GameAzul::PHASE_PLAYING, $game->getCurrentPhase());
    // }

    // public function testManageGameTransitionsFromPlayingToScoring()
    // {
    //     $game = new GameAzul();
    //     $game->setCurrentPhase(GameAzul::PHASE_PLAYING);
    //     $game->setLaunched(true);

    //     // Mock EntityManager
    //     $this->entityManagerMock->expects($this->once())
    //         ->method('persist')
    //         ->with($game);
    //     $this->entityManagerMock->expects($this->once())
    //         ->method('flush');

    //     $this->service->manageGameTransitions($game);
        
    //     $this->assertEquals(GameAzul::PHASE_SCORING, $game->getCurrentPhase());
    // }

    // public function testManageGameTransitionsFromScoringToFinished()
    // {
    //     $game = new GameAzul();
    //     $game->setCurrentPhase(GameAzul::PHASE_SCORING);
    //     $game->setLaunched(true);
        
    //     // Ajout d'un joueur avec mur complet pour déclencher la fin de partie
    //     $player = new PlayerAzul('winner');
    //     $personalBoard = new PersonalBoardAzul();
    //     $personalBoard->setWall([
    //         [1, 1, 1, 1, 1],
    //         [null, null, null, null, null],
    //         [null, null, null, null, null],
    //         [null, null, null, null, null],
    //         [null, null, null, null, null]
    //     ]);
    //     $player->setPersonalBoard($personalBoard);
    //     $player->setScore(100);
    //     $game->addPlayer($player);

    //     // Mock EntityManager
    //     $this->entityManagerMock->expects($this->exactly(2)) // Pour checkEndOfGame et determineWinner
    //         ->method('persist')
    //         ->with($game);
    //     $this->entityManagerMock->expects($this->exactly(2))
    //         ->method('flush');

    //     $this->service->manageGameTransitions($game);
        
    //     $this->assertEquals(GameAzul::STATUS_FINISHED, $game->getStatus());
    //     $this->assertEquals('winner', $game->getWinner()->getUsername());
    // }

    // public function testManageGameTransitionsFromScoringToSetup()
    // {
    //     $game = new GameAzul();
    //     $game->setCurrentPhase(GameAzul::PHASE_SCORING);
    //     $game->setLaunched(true);
        
    //     // Ajout d'un joueur avec mur incomplet pour continuer la partie
    //     $player = new PlayerAzul('player');
    //     $personalBoard = new PersonalBoardAzul();
    //     $personalBoard->setWall([
    //         [1, null, null, null, null],
    //         [null, null, null, null, null],
    //         [null, null, null, null, null],
    //         [null, null, null, null, null],
    //         [null, null, null, null, null]
    //     ]);
    //     $player->setPersonalBoard($personalBoard);
    //     $game->addPlayer($player);

    //     // Mock EntityManager
    //     $this->entityManagerMock->expects($this->exactly(2)) // Pour checkEndOfGame et transition
    //         ->method('persist')
    //         ->with($game);
    //     $this->entityManagerMock->expects($this->exactly(2))
    //         ->method('flush');

    //     $this->service->manageGameTransitions($game);
        
    //     $this->assertEquals(GameAzul::PHASE_SETUP, $game->getCurrentPhase());
    //     $this->assertNotEquals(GameAzul::STATUS_FINISHED, $game->getStatus());
    // }
}