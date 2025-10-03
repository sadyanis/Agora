<?php

namespace App\Tests\Game\Azul\Integration\Service;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\TileAzul;
use App\Service\Game\Azul\GameStateService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use App\Repository\Game\Azul\PlayerAzulRepository;
use App\Repository\Game\Azul\GameAzulRepository;
use App\Service\Game\AbstractGameManagerService;
use ReflectionClass;

class GameStateServiceIntegrationTest extends KernelTestCase
{
    private ?EntityManagerInterface $entityManager;
    private ?GameStateService $gameStateService;
    private ?PlayerAzulRepository $playerRepository;
    private ?GameAzulRepository $gameRepository;
    private ?PlayerAzul $player1;
    private ?PlayerAzul $player2;
    private ?PersonalBoardAzul $personalBoard1;
    private ?PersonalBoardAzul $personalBoard2;
    private ?GameAzul $game;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
            
        $this->gameStateService = self::getContainer()->get(GameStateService::class);
        $this->playerRepository = self::getContainer()->get(PlayerAzulRepository::class);
        $this->gameRepository = self::getContainer()->get(GameAzulRepository::class);

       
        
       
    }

    public function testGameTransitionsFlow(): void
    {
        $this->game = $this->createGameAzul(2);
        $this->game->setLaunched(true);
        $this->game->setDecorationPhase(true);

        
        
        $this->entityManager->flush();

        // Test phase transitions
        //$this->gameStateService->manageGameTransitions($this->game);
        $this->assertTrue( $this->game->isDecorationPhase());
        $this->assertNotEmpty($this->game->getBag());
        $this->assertEquals(2, count($this->game->getPlayers()));
        // Simulate playing phase
        

        // Test scoring phase
        
       
    }

    public function testCheckEndOfGame(): void
    {
        $this->game = $this->createGameAzul(2);
        $this->game->setLaunched(true);
        $this->game->setDecorationPhase(true);
        $this->player1 = $this->game->getPlayers()[0];
        $this->player2 = $this->game->getPlayers()[1];
        $this->personalBoard1 = $this->player1->getPersonalBoard();
        $this->personalBoard2 = $this->player2->getPersonalBoard();

        // Set up a winning condition with a complete horizontal line
        $wall1 = [
            [1, 1, 1, 1, 1], // Complete first row
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0]
        ];
        $this->personalBoard1->setWall($wall1);
        
        $wall2 = [
            [1, 1, 0, 1, 1], // Incomplete row
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0]
        ];
        $this->personalBoard2->setWall($wall2);
        
        
        $this->entityManager->flush();

        $isGameEnd = $this->gameStateService->checkEndOfGame($this->game);
        $this->assertTrue($isGameEnd, 'Game should end when a horizontal line is complete');
    }

    public function testDetermineWinner(): void
    {
        $this->game = $this->createGameAzul(2);
        $this->game->setLaunched(true);
        $this->game->setDecorationPhase(true);
        $this->player1 = $this->game->getPlayers()[0];
        $this->player2 = $this->game->getPlayers()[1];
        $this->player1->setScore(20);
        $this->player2->setScore(15);
        
        
        $this->entityManager->flush();

        $winners = $this->gameStateService->determineWinner($this->game);
        $this->assertCount(1, $winners);
        $this->assertEquals($this->player1, $winners[0]);
    }

    public function testCalculatePlayerScore(): void
    {
        $this->game = $this->createGameAzul(2);
        $this->game->setLaunched(true);
        $this->game->setDecorationPhase(true);
        $this->player1 = $this->game->getPlayers()[0];
        $this->player2 = $this->game->getPlayers()[1];
        $this->personalBoard1 = $this->player1->getPersonalBoard();
        $this->personalBoard2 = $this->player2->getPersonalBoard();
        // Set up wall with some tiles
        $wall = [
            [1, 1, 1, 0, 0], // 3 tiles in first row
            [1, 1, 0, 0, 0], // 2 tiles in second row
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0]
        ];
        $this->personalBoard1->setWall($wall);
        $this->personalBoard1->setFloorLine([1, 1]); // 2 penalty tiles
        
        $this->entityManager->persist($this->player1);
        $this->entityManager->flush();

        // Use reflection to test private method
        $reflection = new ReflectionClass(GameStateService::class);
        $method = $reflection->getMethod('calculatePlayerScore');
        $method->setAccessible(true);

        $score = $method->invoke($this->gameStateService, $this->player1);
        // Expected: 5 tiles (1 point each) - 2 penalty tiles = 23 points
        $this->assertEquals(23, $score);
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

    protected function tearDown(): void
    {
        parent::tearDown();

        // Clean up the database
        if ($this->entityManager) {
            $this->entityManager->close();
            $this->entityManager = null;
        }
    }
}
