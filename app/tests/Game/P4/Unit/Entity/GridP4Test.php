<?php

namespace App\Tests\Entity\Game\Puissance4;

use App\Entity\Game\Puissance4\GameP4;
use App\Entity\Game\Puissance4\GridP4;
use App\Entity\Game\Puissance4\PlayerP4;
use PHPUnit\Framework\TestCase;

class GridP4Test extends TestCase
{
    private GridP4 $grid;
    private GameP4 $game;

    protected function setUp(): void
    {
        $player = new PlayerP4('test_player');
        $this->game = new GameP4($player);
        $this->grid = new GridP4($this->game);
    }

    public function testInitialState()
    {
        // Test de l'initialisation de la grille
        $initialData = [
            [0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0]
        ];

        $this->assertEquals($initialData, $this->grid->getData());
       
        $this->assertInstanceOf(\DateTime::class, $this->grid->getCreatedAt());
    }

    public function testAddTokenSuccessfully()
    {
        
        // Test d'ajout de jeton dans une colonne vide
        //WHEN
        $result = $this->grid->addToken(0, 1); 
        $data = $this->grid->getData();
        $result2 = $this->grid->addToken(0, 2); 
        //THEN
        $this->assertTrue($result);
        $this->assertEquals(1, $data[5][0]); 
        $this->assertTrue($result2);
        
        
        
        $data = $this->grid->getData();
        $this->assertEquals(2, $data[4][0]); 
    }

    public function testAddTokenToFullColumn()
    {
        // Remplir une colonne complètement
        for ($i = 0; $i < 6; $i++) {
            $this->grid->addToken(0, 1);
        }
        
        // Tenter d'ajouter un jeton dans une colonne pleine
        $result = $this->grid->addToken(0, 1);
        $this->assertFalse($result);
    }

    public function testAddTokenToInvalidColumn()
    {
        // Colonne négative
        $result = $this->grid->addToken(-1, 1);
        $this->assertFalse($result);
        
        // Colonne trop grande
        $result = $this->grid->addToken(7, 1);
        $this->assertFalse($result);
    }

    public function testSetAndGetData()
    {
        $newData = [
            [0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0],
            [0,0,1,0,0,0,0],
            [0,0,2,0,0,0,0],
            [0,0,1,0,0,0,0],
            [0,0,2,0,0,0,0]
        ];
        
        $this->grid->setData($newData);
        $this->assertEquals($newData, $this->grid->getData());
    }

    public function testAddMoveSuccessfully()
    {
        // Test de la méthode addMove (identique à addToken)
        $result = $this->grid->addMove(3, 1);
        $this->assertTrue($result);
        
        $data = $this->grid->getData();
        $this->assertEquals(1, $data[5][3]);
    }

    public function testAddMoveToFullColumn()
    {
        // Remplir une colonne
        for ($i = 0; $i < 6; $i++) {
            $this->grid->addMove(2, 1);
        }
        
        // Tenter d'ajouter dans une colonne pleine
        $result = $this->grid->addMove(2, 1);
        $this->assertFalse($result);
    }

  
}