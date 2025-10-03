<?php

namespace App\Tests\Service\Game\P4;

use PHPUnit\Framework\TestCase;
use App\Service\Game\P4\P4Service;
use App\Entity\Game\Puissance4\GameP4;
use App\Entity\Game\Puissance4\PlayerP4;
use App\Entity\Game\Puissance4\GridP4;
use App\Repository\Game\Puissance4\GameP4Repository;
use App\Repository\Game\Puissance4\PlayerP4Repository;
use App\Repository\Game\Puissance4\GridP4Repository;
use App\Service\Game\LogService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mercure\HubInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;

class P4ServiceTest extends TestCase
{
    private P4Service $p4Service;
    private EntityManagerInterface|MockObject $entityManager;
    private PlayerP4Repository|MockObject $playerP4Repository;
    private GridP4Repository|MockObject $gridP4Repository;
    private GameP4Repository|MockObject $gameP4Repository;
    private LogService|MockObject $logService;
    private HubInterface|MockObject $hub;
    private LoggerInterface|MockObject $logger;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->playerP4Repository = $this->createMock(PlayerP4Repository::class);
        $this->gridP4Repository = $this->createMock(GridP4Repository::class);
        $this->gameP4Repository = $this->createMock(GameP4Repository::class);
        $this->logService = $this->createMock(LogService::class);
        $this->hub = $this->createMock(HubInterface::class);
        $this->logger = $this->createMock(LoggerInterface::class);

        $this->p4Service = new P4Service(
            $this->entityManager,
            $this->playerP4Repository,
            $this->gridP4Repository,
            $this->gameP4Repository,
            $this->logService,
            $this->hub,
            $this->logger
        );
    }

    public function testAddTokenSuccessfully(): void
    {
        // Create test players
        $player1 = new PlayerP4('player1');
        $player1->setId(1);

        $player2 = new PlayerP4('player2');
        $player2->setId(2);

        // Create test game
        $game = new GameP4($player1);
        $game->setPlayer2($player2);
        $game->setTurn(1); // Player 1's turn
        $game->setWinner(0); // Initialize winner to null

        // Create initial grid
        $grid = new GridP4($game);
        $game->addGridStatus($grid);

        // Configure entity manager expectations
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(GridP4::class));

        $this->entityManager->expects($this->once())
            ->method('flush');

        // Test adding a token
        $result = $this->p4Service->addToken($game, $player1, 3);
        $this->assertTrue($result);
    }

    public function testAddTokenWrongTurn(): void
    {
        // Create test players
        $player1 = new PlayerP4('player1');
        $player1->setId(1);


        $player2 = new PlayerP4('player2');
        $player2->setId(2);

        // Create test game
        $game = new GameP4($player1);
        $game->setPlayer2($player2);
        $game->setTurn(1); // Player 1's turn
        $game->setWinner(0); // Initialize winner to null
        $bool = $this->p4Service->addToken($game, $player2, 3);

        $this->assertFalse($bool);
        
    }

    public function testAddTokenToFullColumn(): void
    {
        // Create test players
        $player1 = new PlayerP4('player1');
        $player1->setId(1);

        // Create test game
        $game = new GameP4($player1);
        $game->setTurn(1);
        $game->setWinner(0); // Initialize winner to null

        // Create a grid with a full column
        $grid = new GridP4($game);
        $fullColumnData = array_fill(0, 6, array_fill(0, 7, null));
        for ($i = 0; $i < 6; $i++) {
            $fullColumnData[$i][3] = 1; // Fill column 3
        }
        $grid->setData($fullColumnData);
        $game->addGridStatus($grid);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Column is full.");

        $this->p4Service->addToken($game, $player1, 3);
    }

    public function testCheckForHorizontalWinner(): void
    {
        // Create test players and game
        $player1 = new PlayerP4('player1');
        $player1->setId(1);
        
        $game = new GameP4($player1);
        $game->setTurn(1);
        $game->setWinner(0); // Initialize winner to null

        // Create a grid with almost horizontal winning condition
        $grid = new GridP4($game);
        $winningData = array_fill(0, 6, array_fill(0, 7, 0)); // Initialize with 0 for empty cells
        // Place 3 tokens in a row, leaving the 4th position empty
        for ($i = 0; $i < 3; $i++) {
            $winningData[5][$i] = 1; // Three in a row horizontally
        }
        $grid->setData($winningData);
        $game->addGridStatus($grid);

        // Configure entity manager expectations
        $this->entityManager->expects($this->once())
            ->method('persist');
        $this->entityManager->expects($this->once())
            ->method('flush');

        // Add token to complete winning condition
        $result = $this->p4Service->addToken($game, $player1, 3); // Add to position 3 to complete the line
        $this->assertTrue($result);
        $this->assertEquals(1, $game->getWinner());
        $this->assertFalse($game->getStatus());
    }

    public function testGetPlayerByUsername(): void
    {
        $username = "testPlayer";
        $expectedPlayer = new PlayerP4($username);

        $this->playerP4Repository->expects($this->once())
            ->method('findOneBy')
            ->with(['username' => $username])
            ->willReturn($expectedPlayer);

        $game = new GameP4($expectedPlayer);
        $result = $this->p4Service->getPlayerByUsername($game, $username);

        $this->assertSame($expectedPlayer, $result);
    }

    public function testGetPlayerByUsernameNotFound(): void
    {
        $username = "nonExistentPlayer";

        $this->playerP4Repository->expects($this->once())
            ->method('findOneBy')
            ->with(['username' => $username])
            ->willReturn(null);

        $game = new GameP4(new PlayerP4($username));
        $result = $this->p4Service->getPlayerByUsername($game, 'nonExistentPlayer');

        $this->assertNull($result);
    }
}
