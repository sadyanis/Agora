<?php

namespace App\Tests\Service\Game\Azul;

use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Service\Game\Azul\ScoringService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class ScoringServiceTest extends TestCase
{
    private ScoringService $service;
    private $entityManagerMock;

    protected function setUp(): void
    {
        $this->entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $this->service = new ScoringService($this->entityManagerMock);
    }

    public function testCalculateScoreWithEmptyBoard()
    {
        $player = $this->createPlayerWithBoard(
            wall: array_fill(0, 5, array_fill(0, 5, null)),
            patternLine: array_fill(0, 5, []),
            floorLine: []
        );

        $score = $this->service->calculateScore($player);
        $this->assertEquals(0, $score);
    }

    public function testCalculateScoreWithSingleTile()
    {
        $wall = array_fill(0, 5, array_fill(0, 5, null));
        $wall[0][0] = 'blue'; // Isolated tile

        $player = $this->createPlayerWithBoard(
            wall: $wall,
            patternLine: array_fill(0, 5, []),
            floorLine: []
        );

        $score = $this->service->calculateScore($player);
        $this->assertEquals(1, $score); // 1 point for isolated tile
    }

    public function testCalculateScoreWithRowConnection()
    {
        $wall = array_fill(0, 5, array_fill(0, 5, null));
        $wall[0][0] = 'blue';
        $wall[0][1] = 'red'; // Connected in row

        $player = $this->createPlayerWithBoard(
            wall: $wall,
            patternLine: array_fill(0, 5, []),
            floorLine: []
        );

        $score = $this->service->calculateScore($player);
        // 1 (first tile) + 2 (second tile with row connection)
        $this->assertEquals(2, $score);
    }

    public function testCalculateScoreWithColumnConnection()
    {
        $wall = array_fill(0, 5, array_fill(0, 5, null));
        $wall[0][0] = 'blue';
        $wall[1][0] = 'red'; // Connected in column

        $player = $this->createPlayerWithBoard(
            wall: $wall,
            patternLine: array_fill(0, 5, []),
            floorLine: []
        );

        $score = $this->service->calculateScore($player);
        
        $this->assertEquals(2, $score);
    }

    public function testCalculateScoreCalcul()
    {
        $wall = [
            [null, null, 'blue', null, null],
            [null, null, 'blue', null, null],
            ['red', 'red', 'blue', null, null],
            [null, null, null, null, null],
            [null, null, null, null, null],
        ];// Connected in column

        $player = $this->createPlayerWithBoard(
            wall: $wall,
            patternLine: array_fill(0, 7, []),
            floorLine: []
        );

        $score = $this->service->calculateScore($player);
        // 1 (first tile) + 2 (second tile with column connection)
        $this->assertEquals(6, $score);
    }

    public function testCalculateScoreWithFloorLinePenalty()
    {
        $player = $this->createPlayerWithBoard(
            wall: array_fill(0, 5, array_fill(0, 5, null)),
            patternLine: array_fill(0, 5, []),
            floorLine : [
                ['id' => 23, 'color' => 'blue'],
                ['id' => 24, 'color' => 'red'],
                ['id' => 25, 'color' => 'red'],
                ['id' => 26, 'color' => 'green'],
                ['id' => 26, 'color' => 'green'],
                ['id' => 26, 'color' => 'empty'],
                ['id' => 26, 'color' => 'empty'],
            ]
        );
        

        $score = $this->service->calculateScore($player);
        // 0 (no wall points) - 8 (floor line penalty)
        $this->assertEquals(-8, $score);
    }

    public function testCalculateFloorLinePenalty()
    {
        // Test with different numbers of tiles in floor line
        $this->assertEquals(8,$this->service->calculateFloorLinePenalty( [
            ['id' => 23, 'color' => 'blue'],
            ['id' => 24, 'color' => 'red'],
            ['id' => 25, 'color' => 'red'],
            ['id' => 26, 'color' => 'green'],
            ['id' => 26, 'color' => 'green'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
        ]));
        $this->assertEquals(6, $this->service->calculateFloorLinePenalty( [
            ['id' => 23, 'color' => 'blue'],
            ['id' => 24, 'color' => 'red'],
            ['id' => 25, 'color' => 'red'],
            ['id' => 26, 'color' => 'green'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
        ]));
        $this->assertEquals(14, $this->service->calculateFloorLinePenalty( [
            ['id' => 23, 'color' => 'blue'],
            ['id' => 24, 'color' => 'red'],
            ['id' => 25, 'color' => 'red'],
            ['id' => 26, 'color' => 'green'],
            ['id' => 26, 'color' => 'green'],
            ['id' => 26, 'color' => 'red'],
            ['id' => 26, 'color' => 'red'],
        ]));
        $this->assertEquals(4,$this->service->calculateFloorLinePenalty( [
            ['id' => 23, 'color' => 'blue'],
            ['id' => 24, 'color' => 'red'],
            ['id' => 25, 'color' => 'red'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
        ]));
        $this->assertEquals(2,$this->service->calculateFloorLinePenalty( [
            ['id' => 23, 'color' => 'blue'],
            ['id' => 24, 'color' => 'red'],
            ['id' => 25, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
            ['id' => 26, 'color' => 'empty'],
        ]));
    }
    

    public function testUpdateScore()
    {
        $player = $this->createPlayerWithBoard(
            wall: array_fill(0, 5, array_fill(0, 5, null)),
            patternLine: array_fill(0, 5, []),
            floorLine: [
                ['id' => 23, 'color' => 'blue'],
                ['id' => 24, 'color' => 'empty'],
                ['id' => 25, 'color' => 'empty'],
                ['id' => 26, 'color' => 'empty'],
                ['id' => 26, 'color' => 'empty'],
                ['id' => 26, 'color' => 'empty'],
                ['id' => 26, 'color' => 'empty'],
            ] // 1 tile penalty
        );

        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($player);

        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $this->service->updateScore($player);

        $this->assertEquals(-1, $player->getScore());
    }

    private function createPlayerWithBoard(array $wall, array $patternLine, array $floorLine): PlayerAzul
    {
        $player = new PlayerAzul('testplayer');
        $personalBoard = new PersonalBoardAzul();
        $personalBoard->setWall($wall);
        $personalBoard->setPatternLine($patternLine);
        $personalBoard->setFloorLine($floorLine);
        $player->setPersonalBoard($personalBoard);
        return $player;
    }

    private function invokePrivateMethod($object, string $methodName, array $parameters = [])
    {
        $reflection = new \ReflectionClass(get_class($object));
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);
        return $method->invokeArgs($object, $parameters);
    }
}