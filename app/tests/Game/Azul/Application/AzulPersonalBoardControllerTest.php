<?php

namespace App\Tests\Game\Azul\Application;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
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
use App\Service\Game\AbstractGameManagerService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use App\Service\Game\Azul\AzulGameManagerService;
class AzulPersonalBoardControllerTest extends WebTestCase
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

    private function initializeGameWithPlayers(): array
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
            echo $e->getMessage();
        }
        
        $player = $this->playerAzulRepository->findOneByUsername("test0");
        $personalBoard = $player->getPersonalBoard();
        
        return ['game' => $game, 'player' => $player, 'personalBoard' => $personalBoard];
    }

    public function testGetWall(): void
    {
        // GIVEN
        $entities = $this->initializeGameWithPlayers();
        $personalBoard = $entities['personalBoard'];
        $url = "/api/personalBoard/" . $personalBoard->getId() . "/wall";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($responseData['success']);
        $this->assertArrayHasKey('wall', $responseData);
    }

    public function testGetPatternLine(): void
    {
        // GIVEN
        $entities = $this->initializeGameWithPlayers();
        $personalBoard = $entities['personalBoard'];
        $url = "/api/personalBoard/" . $personalBoard->getId() . "/patternLine";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($responseData['success']);
        $this->assertArrayHasKey('patternLine', $responseData);
    }

    public function testGetFloorLine(): void
    {
        // GIVEN
        $entities = $this->initializeGameWithPlayers();
        $personalBoard = $entities['personalBoard'];
        $url = "/api/personalBoard/" . $personalBoard->getId() . "/floorLine";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertTrue($responseData['success']);
        $this->assertArrayHasKey('floorLine', $responseData);
    }

    public function testGetWallWithInvalidId(): void
    {
        // GIVEN
        $url = "/api/personalBoard/999999/wall";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    public function testGetPatternLineWithInvalidId(): void
    {
        // GIVEN
        $url = "/api/personalBoard/999999/patternLine";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    public function testGetFloorLineWithInvalidId(): void
    {
        // GIVEN
        $url = "/api/personalBoard/999999/floorLine";
        
        // WHEN
        $this->client->request("GET", $url);
        
        // THEN
        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }
}
