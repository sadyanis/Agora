<?php

namespace App\Tests\Service\Game\Azul;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Service\Game\Azul\RoundService;
use App\Service\Game\Azul\TileService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class RoundServiceTest extends TestCase
{
    private RoundService $service;
    private $entityManagerMock;
    private $tileServiceMock;

    protected function setUp(): void
    {
        $this->entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $this->tileServiceMock = $this->createMock(TileService::class);
        
        $this->service = new RoundService(
            $this->entityManagerMock,
            $this->tileServiceMock
        );
    }

    public function testInitializeFirstRound()
    {
        $game = new GameAzul();
        $game->setBag([
            'blue' => 20,
            'black' => 20,
            'red' => 20,
            'yellow' => 20,
            'white' => 20,
            'one' => 1
        ]);
        $game->setTileLayings(array_fill(0, 5, []));

        // Configurer les attentes des mocks
        $this->tileServiceMock->expects($this->exactly(0))
            ->method('moveTilesToBag')
            ->with($game, $game->getBag());

        $this->tileServiceMock->expects($this->once())
            ->method('drawTiles')
            ->with($game, 20) // 5 tileLayings * 4
            ->willReturn(['blue' => 4, 'red' => 4, 'yellow' => 4, 'black' => 4, 'white' => 4]);

        $this->tileServiceMock->expects($this->once())
            ->method('moveTilesToTileLaying')
            ->with($game, ['blue' => 4, 'red' => 4, 'yellow' => 4, 'black' => 4, 'white' => 4]);

        $this->entityManagerMock->expects($this->exactly(1))
            ->method('persist')
            ->with($game);

        $this->entityManagerMock->expects($this->exactly(1))
            ->method('flush');

        $this->service->initializeFirstRound($game);

        $this->assertEquals(0, $game->getBag()['one']);
    }

    public function testInitializeNextRoundWhenRoundEnded()
    {
        $game = new GameAzul();
        $game->setBag([
            'blue' => 20,
            'black' => 20,
            'red' => 20,
            'yellow' => 20,
            'white' => 20,
            'one' => 1
        ]);
        $game->setTileLayings([]);
        $game->setCenter([]);

        // Configurer les attentes des mocks
        $this->tileServiceMock->expects($this->exactly(0))
            ->method('moveTilesToBag')
            ->with($game, $game->getBag());

        $this->tileServiceMock->expects($this->once())
            ->method('drawTiles')
            ->willReturn(['blue' => 4, 'red' => 4]);

        $this->tileServiceMock->expects($this->once())
            ->method('moveTilesToTileLaying');

        $this->entityManagerMock->expects($this->exactly(1))
            ->method('persist')
            ->with($game);

        $this->entityManagerMock->expects($this->exactly(2))
            ->method('flush');

        $this->service->initializeNextRound($game);
    }

    public function testInitializeNextRoundWhenRoundNotEnded()
    {
        $game = new GameAzul();
        $game->setTileLayings([['blue' => 1]]);
        $game->setCenter(['red' => 1]);

        $this->tileServiceMock->expects($this->never())
            ->method('placeTilesInCenter');

        $this->tileServiceMock->expects($this->never())
            ->method('drawTiles');

        $this->service->initializeNextRound($game);
    }

    public function testHandlePlayerTurn()
    {
        $game = new GameAzul();
        $player1 = new PlayerAzul('player1');
        $player2 = new PlayerAzul('player2');
        $game->addPlayer($player1);
        $game->addPlayer($player2);

        $this->entityManagerMock->expects($this->exactly(2))
            ->method('persist');

        $this->entityManagerMock->expects($this->exactly(2))
            ->method('flush');

        $this->service->handlePlayerTurn($game, 'player1');

        $this->assertTrue($player1->isTurnOfPlayer());
        //$this->assertFalse($player2->isTurnOfPlayer());
    }

    public function testCheckEndOfRoundWhenTrue()
    {
        $game = new GameAzul();
        $game->setTileLayings([]);
        $game->setCenter([]);

        $result = $this->service->checkEndOfRound($game);
        $this->assertTrue($result);
    }

    public function testCheckEndOfRoundWhenFalse()
    {
        $game = new GameAzul();
        $game->setTileLayings([['blue' => 1]]);
        $game->setCenter([]);

        $result = $this->service->checkEndOfRound($game);
        $this->assertFalse($result);
    }

    public function testIsEmptyWithEmptyArray()
    {
        $result = $this->invokePrivateMethod($this->service, 'isEmpty', [[]]);
        $this->assertTrue($result);
    }

    public function testIsEmptyWithNonEmptyArray()
    {
        $result = $this->invokePrivateMethod($this->service, 'isEmpty', [['blue' => 1]]);
        $this->assertFalse($result);
    }

    /**
     * Helper pour tester les méthodes privées
     */
    private function invokePrivateMethod($object, string $methodName, array $parameters = [])
    {
        $reflection = new \ReflectionClass(get_class($object));
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);
        return $method->invokeArgs($object, $parameters);
    }
}