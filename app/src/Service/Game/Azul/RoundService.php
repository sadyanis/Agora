<?php
namespace App\Service\Game\Azul;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Repository\Game\Azul\PlayerAzulRepository;
use Doctrine\ORM\EntityManagerInterface;

class RoundService
{
    private EntityManagerInterface $entityManager;
    private TileService $tileService;
    public function __construct(EntityManagerInterface $entityManager, TileService $tileService)
    {
        $this->entityManager = $entityManager;
        $this->tileService = $tileService;
    }
    

    public function initializeFirstRound(GameAzul $game): void
    {
        // if($this->checkEndOfRound($game)){
            

            // placer la tuile 1 dans le centre
            // $this->tileService->placeTilesInCenter($game, ["one" => 1]);
            $game->setCenter([["one" => 1]]);
            // suppression de la tuile 1 du sac
            $bag = $game->getBag();
            $bag["one"] = 0;
            $game->setBag($bag);
            $this->entityManager->persist($game);
            $this->entityManager->flush();
            // nombre de tuiles à piocher
            $TilesToDraw = count($game->getTileLayings()) * 4;
             // verifier si le nombre de tuiles dans le sac est suffisant
            if($TilesToDraw > array_sum($game->getBag())){
                $this->tileService->moveTilesToBag($game, $game->getbag());
            }
            $drawnTiles = $this->tileService->drawTiles($game, $TilesToDraw);
            $this->tileService->moveTilesToTileLaying($game, $drawnTiles);
            

        // }
        
    }


    public function initializeNextRound(GameAzul $game): void
    {
        if($this->checkEndOfRound($game)){
            

            // placer la tuile 1 dans le centre
            $game->setCenter([["one" => 1]]);

            // suppression de la tuile 1 du sac 
            $bag = $game->getBag();
            $bag["one"] = 0;
            $game->setBag($bag);
            $this->entityManager->persist($game);
            $this->entityManager->flush();
            // nombre de tuiles à piocher
            $TilesToDraw = count($game->getTileLayings()) * 4;
             // verifier si le nombre de tuiles dans le sac est suffisant
            if($TilesToDraw > array_sum($game->getBag())){
                $this->tileService->moveTilesToBag($game, $game->getbag());
            }
            $drawnTiles = $this->tileService->drawTiles($game, $TilesToDraw);
            $this->tileService->moveTilesToTileLaying($game, $drawnTiles);
            // $game->setCenter([["one" => 1]]);
            $players = $game->getPlayers();
            foreach($players as $player){
                $personalBoard = $player->getPersonalBoard();
                $personalBoard->setFloorLine([]);
                $this->tileService->moveTilesToWall($personalBoard);
                $this->entityManager->persist($personalBoard);
            }
            $this->entityManager->flush();
        }
        
    }

    public function handlePlayerTurn(GameAzul $game, string $playerName): void
    {
       $players = $game->getPlayers();
       foreach($players as $player){
           if($player->getUsername() === $playerName){
               $player->setTurnOfPlayer(true);
           }else{
                $player->setTurnOfPlayer(false);
              }
              $this->entityManager->persist($player);
              $this->entityManager->flush();
       }
       // $game->setTurnOfPlayer($player);
       

    }

    public function checkEndOfRound(GameAzul $game): bool
    {
        $tileLayings = $game->getTileLayings();
        $centerTiles = $game->getCenter();
        // Vérifier si tous les sous-tableaux sont vides
        $allEmpty = true;
        foreach ($tileLayings as $tileLaying) {
            if (!empty($tileLaying)) {
                $allEmpty = false;
                break;
            }
        }

        if (!empty($centerTiles)){
            $allEmpty = false;
        }
        
        if ($allEmpty) {
            // Si tous les sous-tableaux sont vides, la partie est terminée
            return true;
        }  

        if(empty($game->getCenter()) && empty($game->getTileLayings())){
        }
        if($this->isEmpty($game->getCenter()) && $allEmpty) {

            return true;
        }
        return false;
    }
    private function isEmpty(array $array): bool
    {
        foreach($array as $value){
            if($value > 0){
                return false;
            }
        }
        return true;
    }

    public function startDecorating(GameAzul $game): void
    {
        $game->setDecorationPhase(true);
        $this->entityManager->persist($game);
        $this->entityManager->flush();
    }

    public function endDecorating(GameAzul $game): void
    {
        $game->setDecorationPhase(false);
        $this->entityManager->persist($game);
        $this->entityManager->flush();
    }
}