<?php

namespace App\Tests\Entity\Game\Puissance4;

use App\Entity\Game\Puissance4\PlayerP4;
use PHPUnit\Framework\TestCase;

class PlayerP4Test extends TestCase
{
    private PlayerP4 $player;

    protected function setUp(): void
    {
        $this->player = new PlayerP4('test_player');
    }

    public function testInitialState()
    {
        $this->assertNull($this->player->getId());
        $this->assertEquals('test_player', $this->player->getUsername());
        $this->assertFalse($this->player->isExcluded());
    }

    public function testIdManagement()
    {
        $this->player->setId(123);
        $this->assertEquals(123, $this->player->getId());
    }

    public function testUsernameManagement()
    {
        // Test avec un nom d'utilisateur valide
        $this->player->setUsername('john_doe');
        $this->assertEquals('john_doe', $this->player->getUsername());

        // Test avec un nom null
        $this->player->setUsername(null);
        $this->assertNull($this->player->getUsername());

        // Test avec une chaîne vide
        $this->player->setUsername('');
        $this->assertEquals('', $this->player->getUsername());
    }

    public function testExcludedStatus()
    {
        // Test d'activation du statut excluded
        $this->player->setExcluded(true);
        $this->assertTrue($this->player->isExcluded());

        // Test de désactivation
        $this->player->setExcluded(false);
        $this->assertFalse($this->player->isExcluded());
    }

    public function testFluentInterface()
    {
        // Vérifie que setUsername retourne l'instance courante (fluent interface)
        $result = $this->player->setUsername('test');
        $this->assertSame($this->player, $result);
    }

    public function testDefaultValues()
    {
        $newPlayer = new PlayerP4('test_player');
        $this->assertFalse($newPlayer->isExcluded());
        $this->assertEquals('test_player', $newPlayer->getUsername());
        $this->assertNull($newPlayer->getId());
    }

    // Test supplémentaire pour vérifier la cohérence des types
    public function testTypeConsistency()
    {
        $this->assertIsBool($this->player->isExcluded());
        $this->assertNull($this->player->getId()); // Même si null, le typage est int|null

        $this->player->setUsername('string');
        $this->assertIsString($this->player->getUsername());

        $this->player->setUsername(null);
        $this->assertNull($this->player->getUsername());
    }
}