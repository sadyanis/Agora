<?php
namespace App\Tests\Game\Azul\Unit\Entity;
use App\Entity\Game\Azul\GameAzul;
use PHPUnit\Framework\TestCase;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\TileLayingAzul;
use App\Entity\Game\Azul\BoxAzul;
use App\Entity\Game\Azul\CenterAzul;
use App\Entity\Game\Azul\BagAzul;


class GameAzulTest extends TestCase
{
   private GameAzul $gameAzul;
    protected function setUp(): void
    {
         $this->gameAzul = new GameAzul();
    }
    public function testGetWinner() : void
    {
        //GIVEN
        $winner = 1;
        //WHEN
        $this->gameAzul->setWinner($winner);
        //THEN
        $this->assertEquals($winner, $this->gameAzul->getWinner());
    }
    public function testAddPlayers() : void
    {
        //GIVEN
        $player = new PlayerAzul("Player1");
        $this->gameAzul->addPlayer($player);
        //WHEN
        $players = $this->gameAzul->getPlayers();
        //THEN
        $this->assertContains($player, $players);
    }

        
    
    public function testRemovePlayer() : void
    {
        //GIVEN
        $player = new PlayerAzul("Player1");
        $this->gameAzul->addPlayer($player);
        //WHEN
        $this->gameAzul->removePlayer($player);
        //THEN
        $this->assertFalse($this->gameAzul->getPlayers()->contains($player));
    }

    public function testGetBagAzul() : void 
    {
        //GIVEN
        // bag is type of json value key 
        $bag = ['red' => 5, 'blue' => 3];
        //WHEN
        $this->gameAzul->setBag($bag);
         //THEN
        $this->assertEquals($bag, $this->gameAzul->getBag());
        
    }
    public function testGetCenterAzul() : void 
    {
        //GIVEN
        $center = ['red' => 5, 'blue' => 3];
        //WHEN
        $this->gameAzul->setCenter($center);
         //THEN
        $this->assertEquals($center, $this->gameAzul->getCenter());
        
    }
    public function testGetBoxAzul() : void 
    {
        //GIVEN
        $box = ['red' => 5, 'blue' => 3];
        //WHEN
        $this->gameAzul->setBox($box);
         //THEN
        $this->assertEquals($box, $this->gameAzul->getBox());
        
    }
    public function testGetTileLayingAzuls() : void
    {
        //GIVEN
        $tileLaying =  ['red' => 2, 'blue' => 2];
        //WHEN
        $this->gameAzul->setTileLayings($tileLaying);
        //THEN
        $this->assertEquals($tileLaying, $this->gameAzul->getTileLayings());

    }
    
}