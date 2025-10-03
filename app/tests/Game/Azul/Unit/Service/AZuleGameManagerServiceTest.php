<?php

namespace App\Tests\Service\Game\Azul;

use App\Entity\Game;
use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Platform\User;
use App\Repository\Game\Azul\PlayerAzulRepository;
use App\Service\Game\Azul\AzulGameManagerService;
use App\Service\Game\Azul\AzulParameters;
use App\Service\Game\Azul\RoundService;
use App\Service\Game\LogService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use App\Service\Game\AbstractGameManagerService;
use Symfony\Component\Security\Core\User\UserInterface;

use Doctrine\Common\Collections\ArrayCollection;

class AZuleGameManagerServiceTest extends TestCase
{
    private AzulGameManagerService $service;
    private $entityManagerMock;
    private $logServiceMock;
    private $securityMock;
    private $playerRepositoryMock;
    private $roundServiceMock;

    protected function setUp(): void
    {
        $this->entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $this->logServiceMock = $this->createMock(LogService::class);
        $this->securityMock = $this->createMock(Security::class);
        $this->playerRepositoryMock = $this->createMock(PlayerAzulRepository::class);
        $this->roundServiceMock = $this->createMock(RoundService::class);

        $this->service = new AzulGameManagerService(
            $this->entityManagerMock,
            $this->logServiceMock,
            $this->securityMock,
            $this->playerRepositoryMock,
            $this->roundServiceMock
        );
    }

//     public function testCreateGameSuccessfully()
// {
//     $game = new GameAzul();
//     $game->setId(1); // Simuler un ID
    
//     $this->entityManagerMock->expects($this->once())
//         ->method('persist')
//         ->willReturnCallback(function($arg) use ($game) {
//             $game->setId(1); // Simuler l'ID après persistance
//         });
    
//     $this->entityManagerMock->expects($this->once())
//         ->method('flush');
    
//     $this->logServiceMock->expects($this->once())
//         ->method('sendSystemLog');
    
//     $result = $this->service->createGame();
    
//     $this->assertEquals(1, $game->getId());
// }

    // public function testCreatePlayerSuccessfully()
    // {
    //     $game = $this->createMock(GameAzul::class);
    //     $game->method('getGameName')->willReturn(AbstractGameManagerService::AZUL_LABEL);
    //     $game->method('isLaunched')->willReturn(false);
    //     $game->method('getPlayers')->willReturn(new ArrayCollection());

        

    //     $this->playerRepositoryMock->method('findOneBy')
    //         ->willReturn(null);
    //         // $userMock = $this->createMock(UserInterface::class);
    //         // $userMock->method('getUserIdentifier')->willReturn('testuser');
    //         // $this->securityMock->method('getUser')->willReturn($userMock);

    //     // Vérifie que persist est appelé pour le joueur et le personal board
    //     $this->entityManagerMock->expects($this->exactly(2))
    //         ->method('persist');

    //     $this->entityManagerMock->expects($this->once())
    //         ->method('flush');

    //     $this->logServiceMock->expects($this->once())
    //         ->method('sendPlayerLog');

    //     $result = $this->service->createPlayer('testuser', $game);
        
    //     $this->assertEquals(AbstractGameManagerService::SUCCESS, $result);
    // }

    public function testCreatePlayerWhenGameAlreadyLaunched()
    {
        $game = $this->createMock(GameAzul::class);
        $game->method('getGameName')->willReturn(AbstractGameManagerService::AZUL_LABEL);
        $game->method('isLaunched')->willReturn(true);

        $result = $this->service->createPlayer('testuser', $game);
        
        $this->assertEquals(AbstractGameManagerService::ERROR_GAME_ALREADY_LAUNCHED, $result);
    }

    // public function testDeletePlayerSuccessfully()
    // {
    //     $game = $this->createMock(GameAzul::class);
    //     $game->method('getId')->willReturn(1);
        
    //     $player = $this->createMock(PlayerAzul::class);

    //     $this->entityManagerMock->method('getRepository')
    //         ->willReturn($this->createMock(PlayerAzulRepository::class));

    //     $this->entityManagerMock->expects($this->once())
    //         ->method('remove')
    //         ->with($player);

    //     $this->entityManagerMock->expects($this->once())
    //         ->method('flush');

    //     $this->logServiceMock->expects($this->once())
    //         ->method('sendSystemLog');

    //     // Méthode pour simuler la récupération du joueur
    //     $this->service = $this->getMockBuilder(AzulGameManagerService::class)
    //         ->setConstructorArgs([
    //             $this->entityManagerMock,
    //             $this->logServiceMock,
    //             $this->securityMock,
    //             $this->playerRepositoryMock,
    //             $this->roundServiceMock
    //         ])
    //         ->onlyMethods(['getPlayerFromNameAndGame'])
    //         ->getMock();

    //     $this->service->method('getPlayerFromNameAndGame')
    //         ->willReturn($player);

    //     $result = $this->service->deletePlayer('testuser', $game);
        
    //     $this->assertEquals(AzulGameManagerService::SUCCESS, $result);
    // }

    public function testLaunchGameSuccessfully()
    {
        
        $game = $this->createMock(GameAzul::class);
        $game->method('getGameName')->willReturn(AbstractGameManagerService::AZUL_LABEL);
        $game->method('getPlayers')->willReturn(new ArrayCollection([$this->createMock(PlayerAzul::class)]));

        $this->entityManagerMock->expects($this->once())
            ->method('persist')
            ->with($game);

        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $this->roundServiceMock->expects($this->once())
            ->method('initializeFirstRound')
            ->with($game);

        $this->logServiceMock->expects($this->once())
            ->method('sendSystemLog');

        $result = $this->service->launchGame($game);
        
        $this->assertEquals(AbstractGameManagerService::SUCCESS, $result);
    }

    public function testDeleteGameSuccessfully()
    {
        $game = $this->createMock(GameAzul::class);
        $game->method('getGameName')->willReturn(AbstractGameManagerService::AZUL_LABEL);
        $game->method('getPlayers')->willReturn(new ArrayCollection([$this->createMock(PlayerAzul::class)]));

        $this->entityManagerMock->expects($this->exactly(2)) // Pour chaque joueur + le jeu
            ->method('remove');

        $this->entityManagerMock->expects($this->once())
            ->method('flush');

        $this->logServiceMock->expects($this->once())
            ->method('sendSystemLog');

        $result = $this->service->deleteGame($game);
        
        $this->assertEquals(AbstractGameManagerService::SUCCESS, $result);
    }
}