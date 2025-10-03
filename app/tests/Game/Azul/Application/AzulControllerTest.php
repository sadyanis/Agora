<?php

namespace App\Tests\Game\Azul\Application;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Repository\Game\Azul\GameAzulRepository;
use App\Repository\Game\Azul\PlayerAzulRepository;
use App\Repository\Platform\UserRepository;
use App\Service\Game\Azul\TileService;
use App\Service\Game\Azul\PlayerService;
use App\Service\Game\Azul\RoundService;
use App\Service\Game\LogService;
use App\Service\Game\MessageService;
use App\Service\Game\PublishService;
use App\Service\Platform\BoardManagerService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use App\Service\Game\AbstractGameManagerService;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Service\Game\Azul\AzulGameManagerService;

class AzulControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private UserRepository $userRepository;
    private PlayerAzulRepository $playerAzulRepository;
    private EntityManagerInterface $entityManager;
    private GameAzulRepository $gameAzulRepository;
    private TileService $tileService;
    private PlayerService $playerService;
    private RoundService $roundService;
    private LogService $logService;
    private MessageService $messageService;
    private PublishService $publishService;
    private BoardManagerService $boardManagerService;
    private AzulGameManagerService $azulGameManagerService;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $container = static::getContainer();

        $this->userRepository = $container->get(UserRepository::class);
        $this->playerAzulRepository = $container->get(PlayerAzulRepository::class);
        $this->entityManager = $container->get(EntityManagerInterface::class);
        $this->gameAzulRepository = $container->get(GameAzulRepository::class);
        $this->tileService = $container->get(TileService::class);
        $this->playerService = $container->get(PlayerService::class);
        $this->roundService = $container->get(RoundService::class);
        $this->logService = $container->get(LogService::class);
        $this->messageService = $container->get(MessageService::class);
        $this->publishService = $container->get(PublishService::class);
        $this->boardManagerService = $container->get(BoardManagerService::class);
        $this->azulGameManagerService = $container->get(AzulGameManagerService::class);
    }

    private function initializeGameWithPlayers(): int
    {
        $user1 = $this->userRepository->findOneByUsername("test0");
        $this->client->loginUser($user1);
        $gameId = $this->azulGameManagerService->createGame();
        $game = $this->gameAzulRepository->findOneById($gameId);
       
        
        
        $this->azulGameManagerService->createPlayer("test0", $game);
        $this->azulGameManagerService->createPlayer("test1", $game);
        $this->azulGameManagerService->createPlayer("test2", $game);
        $this->azulGameManagerService->createPlayer("test3", $game);
        try {
            $this->azulGameManagerService->launchGame($game);
        } catch (\Exception $e) {
            
        }

        // for ($i = 0; $i < 4; $i++) {
        //     $player = new PlayerAzul("test" . $i);
        //     $player->setScore(0);
        //     $player->setGameAzul($game);
        //     $personalBoard = new PersonalBoardAzul();
        //     $personalBoard->setPlayer($player);
        //     $personalBoard->setWall(array_fill(0, 5, array_fill(0, 5, null)));
        //     $personalBoard->setPatternLine(array_fill(0, 5, []));
        //     $personalBoard->setFloorLine([]);
        //     $player->setPersonalBoard($personalBoard);
        //     $game->addPlayer($player);    
            
            
        // }

        
        return $gameId;
    }

    public function testPlayersHaveAccessToGame(): void
    {
        // GIVEN
        $gameId = $this->initializeGameWithPlayers();
        $url = "/game/azul/" . $gameId;
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testGetBag(): void
    {
        // GIVEN
        $gameId = $this->initializeGameWithPlayers();
        $url = "/api/game/" . $gameId . "/bag";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($responseData['success']);
        $this->assertArrayHasKey('bag', $responseData);
    }

    public function testGetCenter(): void
    {
        // GIVEN
        $gameId = $this->initializeGameWithPlayers();
        $url = "/api/game/" . $gameId . "/center";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($responseData['success']);
        $this->assertArrayHasKey('center', $responseData);
    }

    public function testGetBox(): void
    {
        // GIVEN
        $gameId = $this->initializeGameWithPlayers();
        $url = "/api/game/" . $gameId . "/box";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($responseData['success']);
        $this->assertArrayHasKey('box', $responseData);
    }

    public function testGetTileLayings(): void
    {
        // GIVEN
        $gameId = $this->initializeGameWithPlayers();
        $url = "/api/game/" . $gameId . "/tileLayings";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($responseData['success']);
        $this->assertArrayHasKey('tileLayings', $responseData);
    }

    public function testMoveTilesToPatternLine(): void
    {
        // GIVEN
        $gameId = $this->initializeGameWithPlayers();
        $url = "/api/game/" . $gameId . "/move";
        $user = $this->userRepository->findOneByUsername("test0");
        $this->client->loginUser($user);

        $data = [
            'center' => [],
            'tileLayings' => [],
            'patternLines' => [],
            'floorLine' => [],
            'playerName' => 'test0'
        ];
        
        // WHEN
        $this->client->request(
            'POST',
            $url,
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($data)
        );
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_INTERNAL_SERVER_ERROR);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertFalse($responseData['success']);
    }

    public function testMoveTilesWithInvalidData(): void
    {
        // GIVEN
        $gameId = $this->initializeGameWithPlayers();
        $url = "/api/game/" . $gameId . "/move";
        $user = $this->userRepository->findOneByUsername("test0");
        $this->client->loginUser($user);
        
        // WHEN
        $this->client->request(
            'POST',
            $url,
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            'invalid json'
        );
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertFalse($responseData['success']);
    }

    public function testMoveTilesWithoutAuthentication(): void
    {
        // GIVEN
        $gameId = $this->initializeGameWithPlayers();
        $url = "/api/game/" . $gameId . "/move";
        
        $data = [
            'center' => [],
            'tileLayings' => [],
            'patternLines' => [],
            'floorLine' => [],
            'playerName' => 'test0'
        ];
        
        // WHEN
        $this->client->request(
            'POST',
            $url,
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($data)
        );
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
