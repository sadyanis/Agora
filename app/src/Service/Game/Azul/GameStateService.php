<?php
namespace App\Service\Game\Azul;

use App\Entity\Game\Azul\GameAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\TileAzul;
use App\Entity\Game\Azul\TileFactory;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class GameStateService 
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * Vérifie si la partie est terminée.
     */
    public function checkEndOfGame(GameAzul $game): bool
    {
        foreach ($game->getPlayers() as $player) {
            $personalBoard = $player->getPersonalBoard();
            $wall = $personalBoard->getWall();

            // Vérifie si une ligne horizontale est complète
            foreach ($wall as $row) {
                if (count(array_filter($row)) === 5) { // 5 tuiles dans une ligne
                    return true;
                }
            }
        }

        $this->entityManager->persist($game);
        $this->entityManager->flush();
        return false;
}

    /**
     * Détermine le(s) gagnant(s) de la partie.
     */
    public function determineWinner(GameAzul $game): array
    {
        //$scors= scor->scorMthode

        $players = $game->getPlayers();
        $winners = [];
        $highestScore = 0;

        foreach ($players as $player) {
            if ($player->getScore() > $highestScore) {
                $highestScore = $player->getScore();
                $winners = [$player];
            } elseif ($player->getScore() === $highestScore) {
                $winners[] = $player;
            }
        }

        $this->entityManager->persist($game);
        $this->entityManager->flush();
        return $winners;
        
    }

    /**
     * Gère les transitions entre les phases du jeu.
     */
    // public function manageGameTransitions(GameAzul $game): void
    // {
    //     // Vérifie si la partie est déjà terminée
    //     if ($game->getStatus() === GameAzul::STATUS_FINISHED) {
    //         return;
    //     }

    //     // Vérifie si la partie n'a pas encore commencé
    //     if (!$game->isLaunched()) {
    //         return;
    //     }

    //     // Gestion des phases de jeu
    //     $currentPhase = $game->getCurrentPhase();
    //     switch ($currentPhase) {
    //         case GameAzul::PHASE_SETUP:
    //             // Phase 1 : Distribution des tuiles
    //             $this->distributeTiles($game);
    //             $game->setCurrentPhase(GameAzul::PHASE_PLAYING);
    //             break;

    //         case GameAzul::PHASE_PLAYING:
    //             // Phase 2 : Placement des tuiles (géré par les actions des joueurs)
    //             // Cette phase est gérée par d'autres services ou contrôleurs.
    //             // On passe simplement à la phase suivante.
    //             $game->setCurrentPhase(GameAzul::PHASE_SCORING);
    //             break;

    //         case GameAzul::PHASE_SCORING:
    //             // Phase 3 : Calcul des points
    //             $this->calculateScores($game);

    //             // Phase 4 : Vérification de la fin de partie
    //             if ($this->checkEndOfGame($game)) {
    //                 $winners = $this->determineWinner($game);
    //                 $game->setWinner($winners[0] ?? null); // Prend le premier gagnant en cas d'égalité
    //                 $game->setStatus(GameAzul::STATUS_FINISHED);
    //             } else {
    //                 // Si la partie n'est pas terminée, on revient à la phase de setup
    //                 $game->setCurrentPhase(GameAzul::PHASE_SETUP);
    //             }
    //             break;

    //         default:
    //             throw new \Exception("Unknown game phase: " . $currentPhase);
    //     }

        // Persiste les modifications dans la base de données
    //     $this->entityManager->persist($game);
    //     $this->entityManager->flush();
    // }

    /*private function distributeTiles(GameAzul $game): void
    {
        $bag = $game->getBag();
        $factories = $game->getFactories();

        // Mélange les tuiles dans le sac
        shuffle($bag);

        // Distribue les tuiles aux fabriques
        foreach ($factories as $factory) {
            $factoryTiles = array_splice($bag, 0, 4); // Prend 4 tuiles du sac
            $factory->setTiles($factoryTiles);
            $this->entityManager->persist($factory);
        }

        // Met à jour le sac dans le jeu
        $game->setBag($bag);
        $this->entityManager->persist($game);
        $this->entityManager->flush();
    }*/

    /*private function calculateScores(GameAzul $game): void
    {
        foreach ($game->getPlayers() as $player) {
            $score = $this->calculatePlayerScore($player);
            $player->setScore($score);
            $this->entityManager->persist($player);
        }
        $this->entityManager->flush();
    }*/

    private function calculatePlayerScore(PlayerAzul $player): int
    {
        $personalBoard = $player->getPersonalBoard();
        $wall = $personalBoard->getWall();
        $score = 0;

        // Calcul des points pour le mur
        foreach ($wall as $row) {
            foreach ($row as $tile) {
                if ($tile !== null) {
                    $score += 1; // Exemple simplifié
                }
            }
        }

        // Calcul des points pour la ligne de sol (pénalités)
        $floorLine = $personalBoard->getFloorLine();
        $score -= count($floorLine); // Pénalité de 1 point par tuile

        return $score;
    }
}