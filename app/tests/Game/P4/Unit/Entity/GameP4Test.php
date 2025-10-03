<?php

namespace App\Tests\Entity\Game\Puissance4;

use App\Entity\Game\Puissance4\GameP4;
use App\Entity\Game\Puissance4\GridP4;
use App\Entity\Game\Puissance4\PlayerP4;
use App\Service\Game\AbstractGameManagerService;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;
use Doctrine\Common\Collections\Collection;

class GameP4Test extends TestCase
{
    private GameP4 $game;
    private PlayerP4 $player1;
    private PlayerP4 $player2;

    protected function setUp(): void
    {
        $this->player1 = new PlayerP4('player1');
        $this->player2 = new PlayerP4('player2');
        $this->game = new GameP4($this->player1);
    }

    public function testInitialState()
    {
        $this->assertSame($this->player1, $this->game->getPlayer1());
        $this->assertNull($this->game->getPlayer2());
        $this->assertTrue($this->game->getStatus());
        $this->assertEquals(1, $this->game->getTurn());
        
        $this->assertEquals(AbstractGameManagerService::P4_LABEL, $this->game->getGameName());
        $this->assertInstanceOf(ArrayCollection::class, $this->game->getGridStatuses());
    }

    public function testAddAndRemoveGridStatus()
    {
        $gridStatus = new GridP4( $this->game);
        $this->game->addGridStatus($gridStatus);

        $this->assertTrue($this->game->getGridStatuses()->contains($gridStatus));
        

        // $this->game->removeGridStatus($gridStatus);
        // $this->assertFalse($this->game->getGridStatuses()->contains($gridStatus));
       
    }

    public function testGetGrid()
    {
        // Test avec une grille vide
        $this->assertEquals([], $this->game->getGrid());

        // Test avec une grille remplie
        $gridStatus = new GridP4($this->game);
        $gridData = [
            [0, 0, 0, 0, 0, 0, 0],
            [0, 0, 0, 0, 0, 0, 0],
            [0, 0, 1, 1, 1, 1, 1],
            [1, 1, 1, 1, 1, 1, 1],
            [2, 2, 2, 2, 2, 2, 2],
            [2, 2, 2, 2, 2, 2, 2]
        ];
        $gridStatus->setData($gridData);
        $this->game->addGridStatus($gridStatus);

        $this->assertEquals($gridData, $this->game->getGrid());
    }

    public function testPlayerManagement()
    {
        $this->game->setPlayer2($this->player2);
        $this->assertSame($this->player2, $this->game->getPlayer2());

        $this->game->setStatus(false);
        $this->assertFalse($this->game->getStatus());
    }

    public function testTurnManagement()
    {
        $this->assertEquals(1, $this->game->getTurn());

        $this->game->setTurn(2);
        $this->assertEquals(2, $this->game->getTurn());

        $this->game->switchTurn();
        $this->assertEquals(1, $this->game->getTurn());

        $this->game->switchTurn();
        $this->assertEquals(2, $this->game->getTurn());
    }

    public function testWinnerManagement()
    {
        

        $this->game->setWinner(1);
        $this->assertEquals(1, $this->game->getWinner());

        $this->game->setWinner(2);
        $this->assertEquals(2, $this->game->getWinner());
    }

    public function testGameNameIsConstant()
    {
        $this->assertEquals(AbstractGameManagerService::P4_LABEL, $this->game->getGameName());
        
        $newGame = new GameP4($this->player1);
        $this->assertEquals(AbstractGameManagerService::P4_LABEL, $newGame->getGameName());
    }
}