<?php

namespace App\Controller\Game;

use App\Entity\Game\DTO\GameTranslation;
use App\Entity\Game\Puissance4\GameP4;
use App\Service\Game\LogService;
use App\Service\Game\MessageService;
use App\Service\Game\P4\P4Service;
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
use Symfony\Component\Mercure\HubInterface;

use Symfony\Bundle\SecurityBundle\Security;





#[IsGranted('ROLE_USER')]
class P4Controller extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private P4Service $service;
    private PublishService $publishService;
    private LogService $logService;
    private MessageService $messageService;
    private BoardManagerService $boardManagerService;

    private Security $security;


    public function __construct(
        EntityManagerInterface $entityManager,
        P4Service $service,
        LogService $logService,
        PublishService $publishService,
        MessageService $messageService,
        BoardManagerService $boardManagerService,
        Security $security
    ) {
        $this->publishService = $publishService;
        $this->entityManager = $entityManager;
        $this->logService = $logService;
        $this->service = $service;
        $this->messageService = $messageService;
        $this->boardManagerService = $boardManagerService;
        $this->security = $security;

    }

    #[Route('/game/p4/{id}', name: 'app_game_show_p4')]
    public function showGame(GameP4 $game): Response
    {
        if ($game->isPaused() || !$game->isLaunched()) {
            return new Response(
                GameTranslation::GAME_NOT_ACCESSIBLE_MESSAGE,
                Response::HTTP_FORBIDDEN
            );
        }

        return $this->render('/Game/P4/index.html.twig', [
            'game' => $game,
        ]);

    }

    #[Route('/game/p4/{id}/add-token', name: 'app_game_add_token_p4', methods: ['POST'])]
    public function addToken(GameP4 $game, Request $request): JsonResponse
    {
        try {
            if ($game->getWinner() !== 0 && $game->getWinner() !== null) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'La partie est terminée!',
                    'winner' => $game->getWinner(),
                    'winningCombination' => $game->getWinningCombination() // Add this if your game logic supports it
                ], Response::HTTP_FORBIDDEN);
            }
    
            $player = $this->service->getPlayerByUsername($game, $this->security->getUser()->getUsername());
            if ($player === null) {
                return new JsonResponse(['success' => false, 'message' => 'Player not found'], Response::HTTP_NOT_FOUND);
            }
    
            $data = json_decode($request->getContent(), true);
            $column = $data['column'] ?? null;
            if ($column === null) {
                return new JsonResponse(['success' => false, 'message' => 'Column not specified'], Response::HTTP_BAD_REQUEST);
            }
    
            $this->service->addToken($game, $player, $column);
    
            // Get the updated grid, current turn, and winner
            $grid = $game->getGrid();
            $turn = $game->getTurn();
            $winner = $game->getWinner();
            $winningCombination = $game->getWinningCombination(); // Add this if your game logic supports it
    
            return new JsonResponse([
                'success' => true,
                'grid' => $grid,
                'turn' => $turn,
                'winner' => $winner,
                'winningCombination' => $winningCombination // Include the winning combination
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    #[Route('/game/p4/{id}/grid', name: 'app_game_get_grid_p4', methods: ['GET'])]
public function getGrid(GameP4 $game): JsonResponse
{
    try {
        // Get the current grid
        $grid = $game->getGrid();

        return new JsonResponse(['success' => true, 'grid' => $grid], Response::HTTP_OK);
    } catch (Exception $e) {
        return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}

#[Route('/game/p4/{id}/restart', name: 'app_game_restart_p4', methods: ['POST'])]
public function restartGame(GameP4 $game, HubInterface $hub): JsonResponse
{
    try {
        // Check if the user is authorized to restart the game
        $player = $this->service->getPlayerByUsername($game, $this->security->getUser()->getUsername());
        if ($player === null) {
            return new JsonResponse(['success' => false, 'message' => 'Player not found'], Response::HTTP_NOT_FOUND);
        }

        // Restart the game
        $this->service->restartGame($game);

        // Publish the restart event to the Mercure hub
        $update = new Update(
            sprintf('/game/p4/%d', $game->getId()), // Topic for this game
            json_encode(['type' => 'restart'])
        );
        $hub->publish($update);

        // Persist the changes
        $this->entityManager->flush();

        return new JsonResponse(['success' => true, 'message' => 'Game restarted successfully'], Response::HTTP_OK);
    } catch (Exception $e) {
        return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}

}
