<?php
namespace App\Controller\Game;

use App\Entity\Game\Azul\PersonalBoardAzul;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;
use Exception;

class AzulPersonalBoardController extends AbstractController
{
    #[Route('/api/personalBoard/{id}/wall', name: 'get_personalBoard_wall', methods: ['GET'])]
    public function getWall(PersonalBoardAzul $personalBoard): JsonResponse
    {
        try {
            $wall = $personalBoard->getWall();

            return new JsonResponse(['success' => true, 'wall' => $wall], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/personalBoard/{id}/patternLine', name: 'get_personalBoard_patternLine', methods: ['GET'])]
    public function getPatternLine(PersonalBoardAzul $personalBoard): JsonResponse
    {
        try {
            $bag = $personalBoard->getPatternLine();

            return new JsonResponse(['success' => true, 'patternLine' => $bag], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/api/personalBoard/{id}/floorLine', name: 'get_personalBoard_floorLine', methods: ['GET'])]
    public function getFloorLine(PersonalBoardAzul $personalBoard): JsonResponse
    {
        try {
            $bag = $personalBoard->getFloorLine();

            return new JsonResponse(['success' => true, 'floorLine' => $bag], Response::HTTP_OK);
        } catch (Exception $e) {
            return new JsonResponse(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}