<?php

namespace App\Tests\Game\P4\Integration\Service;

use App\Entity\Game\Puissance4\GameP4;
use App\Entity\Game\Puissance4\PlayerP4;
use App\Entity\Game\Puissance4\GridP4;
use App\Service\Game\P4\P4Service;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use App\Repository\Game\Puissance4\PlayerP4Repository;
use App\Repository\Game\Puissance4\GameP4Repository;
use App\Repository\Game\Puissance4\GridP4Repository;

class P4ServiceIntegrationTest extends KernelTestCase
{
    private ?EntityManagerInterface $entityManager;
    private ?P4Service $p4Service;
    private ?PlayerP4Repository $playerRepository;
    private ?GameP4Repository $gameRepository;
    private ?GridP4Repository $gridRepository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
            
        $this->p4Service = self::getContainer()->get(P4Service::class);
        $this->playerRepository = self::getContainer()->get(PlayerP4Repository::class);
        $this->gameRepository = self::getContainer()->get(GameP4Repository::class);
        $this->gridRepository = self::getContainer()->get(GridP4Repository::class);
    }

    // public function testCompleteGameFlow(): void
    // {
    //     // Create players
    //     $player1 = new PlayerP4('player1_test');
    //     $this->entityManager->persist($player1);
    //     $this->entityManager->flush();
    //     $player2 = new PlayerP4('player2_test');
    //     $this->entityManager->persist($player2);
    //     $this->entityManager->flush();

    //     // Create game
    //     $game = new GameP4($player1);
    //     $game->setPlayer2($player2);
        
    //     $game->setWinner(0);
        
    //     $this->entityManager->persist($game);
    //     $this->entityManager->flush();

    //     // Tester addToken a tour de rôle
    //     $this->p4Service->addToken($game, $player1, 0); 
    //     $this->assertEquals(2, $game->getTurn());
        
    //     $this->p4Service->addToken($game, $player2, 1); 
    //     $this->assertEquals(1, $game->getTurn());
        
    //     $this->p4Service->addToken($game, $player1, 0); 
    //     $this->assertEquals(2, $game->getTurn());

    //     // Vérifier la grille
    //     $latestGrid = $game->getGridStatuses()->last();
    //     $gridData = $latestGrid->getData();
        
    //     // Vérifier si les jetons sont dans les positions correctes
    //     $this->assertEquals(1, $gridData[5][0]); 
    //     $this->assertEquals(2, $gridData[5][1]); 
    //     $this->assertEquals(1, $gridData[4][0]); 
    // }

    // public function testWinningCondition(): void
    // {
    //     // Create players
    //     $player1 = new PlayerP4('winner_test');
        
    //     $this->entityManager->persist($player1);
    //     $this->entityManager->flush();
        
    //     $player2 = new PlayerP4('loser_test');
    //     $player2->setUsername('loser_test');

    //     $this->entityManager->persist($player2);
    //     $this->entityManager->flush();
    //     // Create game
    //     $game = new GameP4($player1);
    //     $game->setPlayer2($player2);
    //     $game->setWinner(0);
        
    //     $this->entityManager->persist($game);
    //     $this->entityManager->flush();

    //     // Créer une situation de victoire
    //     $this->p4Service->addToken($game, $player1, 0); 
    //     $this->p4Service->addToken($game, $player2, 1); 
    //     $this->p4Service->addToken($game, $player1, 0); 
    //     $this->p4Service->addToken($game, $player2, 1); 
    //     $this->p4Service->addToken($game, $player1, 0); 
    //     $this->p4Service->addToken($game, $player2, 1); 
    //     $this->p4Service->addToken($game, $player1, 0); 

    //     // Vérifier la condition de victoire
    //     $this->assertEquals(1, $game->getWinner());
    //     $this->assertFalse($game->getStatus());
    // }

    public function testPlayerRetrieval(): void
    {
        // Create test player
        $player = new PlayerP4('integration_test_player');
        $player->setUsername('integration_test_player');
        $player->setId(15);

        $this->entityManager->persist($player);
        $this->entityManager->flush();

        // Create game
        $game = new GameP4($player);
        $game->setWinner(0);
        
        $this->entityManager->persist($game);
        $this->entityManager->flush();

        // Test player retrieval
        $foundPlayer = $this->p4Service->getPlayerByUsername($game, 'integration_test_player');
        $this->assertNotNull($foundPlayer);
        $this->assertEquals('integration_test_player', $foundPlayer->getUsername());

        // Test non-existent player
        $nonExistentPlayer = $this->p4Service->getPlayerByUsername($game, 'non_existent_player');
        $this->assertNull($nonExistentPlayer);
    }
}
