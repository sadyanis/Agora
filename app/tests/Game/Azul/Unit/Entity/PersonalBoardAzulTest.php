<?php
namespace App\Tests\Game\Azul\Unit\Entity;
use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\TileAzul;

use PHPUnit\Framework\TestCase;

class PersonalBoardAzulTest extends TestCase
{
    private PersonalBoardAzul $personalBoardAzul;
    protected function setUp(): void
    {
        $this->personalBoardAzul = new PersonalBoardAzul();
           
    }
    public function testSetPlayer() : void
    {
        //GIVEN
        $player = new PlayerAzul( "Player1"); 
        //WHEN
        $this->personalBoardAzul->setPlayer($player);
        //THEN
        $this->assertSame($player, $this->personalBoardAzul->getPlayer());
    }
    
    
   
    public function testSetAndGetFloorLine()
    {
        $floor = [1, 1, 0, 0, 1, 0, 0];
        $this->personalBoardAzul->setFloorLine($floor);

        $this->assertSame($floor, $this->personalBoardAzul->getFloorLine());
    }

    public function testSetAndGetPatternLine()
    {
        $patternLine = [
            [1],
            [1, 0],
            [0, 1, 0],
            [1, 1, 0, 0],
            [0, 0, 1, 1, 1]
        ];
        $this->personalBoardAzul->setPatternLine($patternLine);

        $this->assertSame($patternLine, $this->personalBoardAzul->getPatternLine());
    }

    public function testSetAndGetWall()
    {
        $wall = [
            [1, 0, 0, 1, 1],
            [0, 1, 1, 0, 0],
            [1, 1, 0, 1, 0],
            [0, 0, 1, 0, 1],
            [1, 0, 1, 1, 0]
        ];
        $this->personalBoardAzul->setWall($wall);

        $this->assertSame($wall, $this->personalBoardAzul->getWall());
    }
}


?>