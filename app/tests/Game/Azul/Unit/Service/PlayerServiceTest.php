<?php

namespace App\Tests\Service\Game\Azul;

use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\GameAzul;
use App\Repository\Game\Azul\PersonalBoardAzulRepository;
use App\Repository\Game\Azul\PlayerAzulRepository;
use App\Service\Game\Azul\PlayerService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use App\Entity\Game\Azul\PersonalBoardAzul;

class PlayerServiceTest extends TestCase
{
    private PlayerService $service;
    private $entityManagerMock;
    private $playerRepositoryMock;
    private $personalBoardRepositoryMock;
    private $gameAzuleMock;

    protected function setUp(): void
    {
        $this->gameAzuleMock = $this->createMock(GameAzul::class);
        $this->entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $this->playerRepositoryMock = $this->createMock(PlayerAzulRepository::class);
        $this->personalBoardRepositoryMock = $this->createMock(PersonalBoardAzulRepository::class);
        $this->service = new PlayerService(
            $this->entityManagerMock,
            $this->playerRepositoryMock,
            $this->personalBoardRepositoryMock
        );
    }

    public function testGetPlayerByUsernameWhenPlayerExists()
    {
        // Création d'un joueur fictif
        $expectedPlayer = new PlayerAzul('testplayer');
        $expectedPlayer->setScore(10);

        // Configuration du mock
        $this->playerRepositoryMock->expects($this->once())
            ->method('findByUserNameAndGame')
            ->with('testplayer', $this->gameAzuleMock)
            ->willReturn($expectedPlayer);

        // Appel de la méthode à tester
        $result = $this->service->getPlayerByUsername('testplayer', $this->gameAzuleMock);

        // Assertions
        $this->assertEquals($result, $expectedPlayer);
        $this->assertEquals('testplayer', $result->getUsername());
        $this->assertEquals(10, $result->getScore());
    }

    public function testGetPlayerByUsernameWhenPlayerDoesNotExist()
    {
        // Configuration du mock pour retourner null
        $this->playerRepositoryMock->expects($this->once())
        ->method('findByUserNameAndGame')
        ->with('nonexistent', $this->gameAzuleMock)
        ->willReturn(null);

        // Appel de la méthode à tester
        $result = $this->service->getPlayerByUsername('nonexistent', $this->gameAzuleMock);

        // Assertions
        $this->assertNull($result);
    }

    // Test supplémentaire pour vérifier que EntityManager n'est pas utilisé dans cette méthode
    public function testEntityManagerNotUsedInGetPlayerByUsername()
    {
        $this->playerRepositoryMock->method('findByUserNameAndGame')->willReturn(new PlayerAzul('test'));
        
        // On s'assure que EntityManager n'est jamais appelé
        $this->entityManagerMock->expects($this->never())
            ->method('persist');
        $this->entityManagerMock->expects($this->never())
            ->method('flush');
        $this->entityManagerMock->expects($this->never())
            ->method('remove');

        $this->service->getPlayerByUsername('test', $this->gameAzuleMock);
    }
    public function testUpdatePersonalBoardWhenPersonalBoardExists()
    {
        // Création d'un plateau personnel fictif
        $personalBoard = new PersonalBoardAzul();
        $personalBoard->setPatternLine([1, 2, 3]);
        $personalBoard->setFloorLine([0, 0, 0]);

        // Configuration du mock
        $this->entityManagerMock->expects($this->once())
            ->method('contains')
            ->willReturn(true);
        $this->entityManagerMock->expects($this->Exactly(0))
            ->method('persist')
            ->with($personalBoard);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');
        
        $this->entityManagerMock->expects($this->once())
            ->method('getUnitOfWork');
        $this->entityManagerMock->expects($this->once())
            ->method('getClassMetadata')
            ->with(get_class($personalBoard));
             
            

        // Appel de la méthode à tester
        $this->service->updatePersonalBoard($personalBoard, [1, 2], [0, 0]);

        // Assertions
        $this->assertEquals([1, 2], $personalBoard->getPatternLine());
        $this->assertEquals([0, 0], $personalBoard->getFloorLine());
    }

    public function testUpdatePersonalBoardWhenPersonalBoardDoesNotExist()
    {
        // Création d'un plateau personnel fictif
        $personalBoard = new PersonalBoardAzul();
        $personalBoard->setPatternLine([1, 2, 3]);
        $personalBoard->setFloorLine([0, 0, 0]);

        // Configuration du mock
        $this->entityManagerMock->expects($this->once())
            ->method('contains')
            ->willReturn(false);
        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($personalBoard);
        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        // Appel de la méthode à tester
        $this->service->updatePersonalBoard($personalBoard, [1, 2], [0, 0]);

        // Assertions
        $this->assertEquals([1, 2], $personalBoard->getPatternLine());
        $this->assertEquals([0, 0], $personalBoard->getFloorLine());
    }
}