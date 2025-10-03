<?php

namespace App\Controller\Game;

use App\Entity\Game\Azul\AzulTranslation;
use App\Entity\Game\Azul\GameAzul;
use App\Service\Game\LogService;
use App\Service\Game\Azul\TileService;
use App\Service\Game\Azul\PlayerService;
use App\Service\Game\Azul\RoundService;
use App\Service\Game\MessageService;
use App\Service\Game\PublishService;
use App\Service\Platform\BoardManagerService;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mercure\Update;

use Symfony\Bundle\SecurityBundle\Security;





#[IsGranted('ROLE_USER')]
class AzulController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private TileService $tileService;
    private PlayerService $playerService;
    private PublishService $publishService;
    private LogService $logService;
    private MessageService $messageService;
    private BoardManagerService $boardManagerService;

    private Security $security;
    private RoundService $roundService;




    public function __construct(
        EntityManagerInterface $entityManager,
        TileService $tileService,
        PlayerService $playerService,
        LogService $logService,
        PublishService $publishService,
        MessageService $messageService,
        BoardManagerService $boardManagerService,
        Security $security,
        RoundService $roundService
    ) {
        $this->publishService = $publishService;
        $this->entityManager = $entityManager;
        $this->logService = $logService;
        $this->tileService = $tileService;
        $this->playerService = $playerService;
        $this->messageService = $messageService;
        $this->boardManagerService = $boardManagerService;
        $this->security = $security;
        $this->roundService = $roundService;

    }

    #[Route('/game/azul/{id}', name: 'app_game_show_azul')]
    public function index(GameAzul $game): Response
    {
        $players = $game->getPlayers();
        $tileLayings = $game->getTileLayings();
        $center = $game->getCenter();
        $user = $this->security->getUser();
        $player = $players->filter(function ($player) use ($user) {
            return $player->getUsername() === $user->getUsername();
        })->first();
        $decoration = $game->isDecorationPhase();
        $personalBoards = $players->map(fn($player) => $this->playerService->getPersonnalBoardByID($player->getId()));
        $personalBoard = $this->playerService->getPersonnalBoardByID($player->getId());
        return $this->render('Game/Azul/index.html.twig', [
            'game' => $game,
            'players' => $players,
            'tileLayings' => $tileLayings,
            'center' => $center,
            'player' => $player,
            'decoration' => $decoration,
            'personalBoard' => $personalBoard,
            'personalBoards' => $personalBoards
        ]);
    }
    #[Route('/api/game/{id}/bag', name: 'get_game_bag', methods: ['GET'])]
    public function getBag(GameAzul $game): JsonResponse
    {
        try {
            $bag = $game->getBag();

            return new JsonResponse(['success' => true, 'bag' => $bag], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/game/{id}/center', name: 'get_game_center', methods: ['GET'])]
    public function getCenter(GameAzul $game): JsonResponse
    {
        try {
            $center = $game->getCenter();

            return new JsonResponse(['success' => true, 'center' => $center], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/game/{id}/box', name: 'get_game_box', methods: ['GET'])]
    public function getBox(GameAzul $game): JsonResponse
    {
        try {
            $box = $game->getBox();

            return new JsonResponse(['success' => true, 'box' => $box], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/game/{id}/tileLayings', name: 'get_game_tileLayings', methods: ['GET'])]
    public function getTileLayings(GameAzul $game): JsonResponse
    {
    try {
        $tileLayings = $game->getTileLayings();

        return new JsonResponse(['success' => true, 'tileLayings' => $tileLayings], Response::HTTP_OK);
    } catch (Exception $e) {
        return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}

#[Route('/api/game/{id}/move', name: 'move_tiles', methods: ['POST'])]
public function moveTilesToPatternLine(Request $request, GameAzul $game): JsonResponse
{
    try {
    $data = json_decode($request->getContent(), true);

    if (!$data) {
        return new JsonResponse(['success' => false, 'message' => 'Invalid JSON data'], Response::HTTP_BAD_REQUEST);
    }

    try {
        $user = $this->security->getUser();
        $player = $this->playerService->getPlayerByUsername($user->getUsername(), $game);

        if (!$player) {
            return new JsonResponse(['success' => false, 'message' => 'Player not found'], Response::HTTP_NOT_FOUND);
        }

        // Assuming the JSON contains all necessary game state data
        // $game->setBag($data['bag'] ?? []);
        $game->setCenter($data['center'] ?? []);
        $game->setTileLayings($data['tileLayings'] ?? []);
        
        $this->roundService->handlePlayerTurn($game, $data["playerName"]);
        $personalBoard = $this->playerService->getPersonnalBoardByID($data["playerID"]);
        if (!$personalBoard) {
            return new JsonResponse(['success' => false, 'message' => 'Personal board not found'], Response::HTTP_NOT_FOUND);
        }
        $this->playerService->updatePersonalBoard(
            $personalBoard,
            json_decode($data["patternLines"])?? [],
            json_decode($data['floorLine']) ?? []
        );
        
        $this->entityManager->persist($game);
        
        $this->entityManager->flush();

        $this->roundService->initializeNextRound($game,$personalBoard);
        // $this->publishUpdate($game);
        $this->logService->sendPlayerLog($game, $player, $player->getUsername() . " a déplacé des tuiles vers la ligne de motif.");

        return new JsonResponse(['success' => true, 'message' => 'Game state updated successfully'.json_encode($data["patternLines"])], Response::HTTP_OK);
    } catch (Exception $e) {
        return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
    } catch (Exception $e) {
        return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}


public function publishUpdate(GameAzul $game)
{
    $update = new Update(
        sprintf('/game/azul/%d', $game->getId()),
        json_encode([
            'center' => $game->getCenter(),
            'tileLayings' => $game->getTileLayings(),
            'players' => array_map(function ($player) {
                return [
                    'username' => $player->getUsername(),
                    'patternLine' => $player->getPersonalBoard()->getPatternLine(),
                    'floorLine' => $player->getPersonalBoard()->getFloorLine(),
                ];
            }, $game->getPlayers()->toArray()),
        ])
    );

    $this->hub->publish($update);
}
}