<?php
namespace App\Tests\Game\Azul\Unit\Entity;
use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\PlayerAzul;
use PHPUnit\Framework\TestCase;

class PlayerAzulTest extends TestCase
{
    private PlayerAzul $playerAzul;
    protected function setUp(): void
    {
        $this->playerAzul = new PlayerAzul( "Player1");
    }
public function testSetGame() : void
{
    //GIVEN
    $game = new GameAzul();
    //WHENE
    $this->playerAzul->setGameAzul($game);
    //THEN
    $this->assertSame($game, $this->playerAzul->getGameAzul());
}

public function testSetPersonalBoard() : void
{
   //GIVEN
   $personalBoard = new PersonalBoardAzul();
   //WHEN
   $this->playerAzul->setPersonalBoard($personalBoard);
   //THEN
   $this->assertSame($personalBoard, $this->playerAzul->getPersonalBoard());


}
}
?>