<?php

namespace App\Tests\Service\Game\Azul;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Service\Game\Azul\TileService;
use App\Service\Game\Azul\ScoringService;
use App\Service\Game\LogService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class TileServiceTest extends TestCase
{
    private TileService $service;
    private $entityManagerMock;
    private $logServiceMock;
    private $scoringServiceMock;

    protected function setUp(): void
    {
        $this->entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $this->logServiceMock = $this->createMock(LogService::class);
        $this->scoringServiceMock = $this->createMock(ScoringService::class);

        $this->service = new TileService(
            $this->entityManagerMock,
            $this->logServiceMock,
            $this->scoringServiceMock
        );
    }

    public function testDrawTiles()
    {
        $game = new GameAzul();
        $game->setBag([
            'blue' => 5,
            'yellow' => 5,
            'red' => 5,
            'black' => 5,
            'white' => 5,
            'one' => 1
        ]);

        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($game);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $result = $this->service->drawTiles($game, 10);

        $this->assertIsArray($result);
        $this->assertLessThanOrEqual(10, array_sum($result));
        $this->assertArrayNotHasKey('one', $result);
    }

    public function testPlaceTilesInCenter()
    {
        $game = new GameAzul();
        $game->setCenter([]);

        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($game);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $this->service->placeTilesInCenter($game, ['blue' => 2, 'red' => 1]);

        $center = $game->getCenter();
        $this->assertEquals(2, $center['blue'] ?? 0);
        $this->assertEquals(1, $center['red'] ?? 0);
    }

    public function testMoveTilesToTileLaying()
    {
        $game = new GameAzul();
        $game->setTileLayings([]);

        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($game);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $result = $this->service->moveTilesToTileLaying($game, ['blue' => 4, 'red' => 4]);

        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
    }

    public function testMoveTilesToBag()
    {
        $game = new GameAzul();
        $game->setBag(['blue' => 5]);

        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($game);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $result = $this->service->moveTilesToBag($game, ['blue' => 2]);

        $this->assertEquals(7, $result['blue']);
    }

    public function testMoveTilesToFloorLine()
    {
        $player = new PlayerAzul('test');
        $game = new GameAzul();
        $player->setGameAzul($game);
        $personalBoard = new PersonalBoardAzul();
        $personalBoard->setPlayer($player);
        $personalBoard->setFloorLine([]);

        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($personalBoard);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $result = $this->service->moveTilesToFloorLine($personalBoard, ['blue' => 2]);

        $this->assertEquals(2, $result['blue'] ?? 0);
    }

    public function testMoveTilesToPatternLine()
    {
        $player = new PlayerAzul('test');
        $game = new GameAzul();
        $player->setGameAzul($game);
        $personalBoard = new PersonalBoardAzul();
        $personalBoard->setPlayer($player);
        $personalBoard->setPatternLine(array_fill(0, 5, []));

        $this->logServiceMock->expects($this->once())
            ->method('sendPlayerLog');

        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($personalBoard);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $result = $this->service->moveTilesToPatternLine($personalBoard, ['blue' => 2], 0);

        $this->assertCount(2, $result['patternLine'][0]);
    }

    public function testMoveTilesToWall()
    {
        $player = new PlayerAzul('test');
        $game = new GameAzul();
        $player->setGameAzul($game);
        $personalBoard = new PersonalBoardAzul();
        $personalBoard->setPlayer($player);
        $personalBoard->setWall(array_fill(0, 5, array_fill(0, 5, null)));
        $patternLineData = [
            ['id'=>'wallcell-0-4','color' => 'empty'],
            ['id' => 'wallcell-1-3', 'color' => 'empty'], ['id' => 'wallcell-1-4', 'color' => 'blue'],
            ['id' => 'wallcell-2-2', 'color' => 'empty'], ['id' => 'wallcell-2-3', 'color' => 'empty'], ['id' => 'wallcell-2-4', 'color' => 'red'],
            ['id' => 'wallcell-3-1', 'color' => 'empty'], ['id' => 'wallcell-3-2', 'color' => 'empty'], ['id' => 'wallcell-3-3', 'color' => 'empty'], ['id' => 'wallcell-3-4', 'color' => 'empty'],
            ['id' => 'wallcell-4-0', 'color' => 'empty'], ['id' => 'wallcell-4-1', 'color' => 'empty'], ['id' => 'wallcell-4-2', 'color' => 'empty'], ['id' => 'wallcell-4-3', 'color' => 'empty'], ['id' => 'wallcell-4-4', 'color' => 'empty'],
        ];
        $personalBoard->setPatternLine($patternLineData);
        $personalBoard->setFloorLine([]);

        $this->scoringServiceMock->expects($this->once())
            ->method('updateScore')
            ->with($player);

        $this->entityManagerMock->expects($this->once())
            ->method('flush');
        
        $result = $this->service->moveTilesToWall($personalBoard);

        $this->assertTrue($result['success']);
        $this->assertNull($result['wall'][0][0]);
    }

    public function testGetWallColumnForRowAndColor()
    {
        $this->assertEquals(0, $this->invokePrivateMethod($this->service, 'getWallColumnForRowAndColor', [0, 'blue']));
        $this->assertEquals(1, $this->invokePrivateMethod($this->service, 'getWallColumnForRowAndColor', [0, 'yellow']));
        $this->assertEquals(2, $this->invokePrivateMethod($this->service, 'getWallColumnForRowAndColor', [1, 'yellow']));
    }

    private function invokePrivateMethod($object, string $methodName, array $parameters = [])
    {
        $reflection = new \ReflectionClass(get_class($object));
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);
        return $method->invokeArgs($object, $parameters);
    }
}