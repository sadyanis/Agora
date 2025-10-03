<?php
namespace App\Service\Game\Azul;

use App\Entity\Game\Azul\PersonalBoardAzul;
use App\Entity\Game\Azul\PlayerAzul;
use App\Entity\Game\Azul\CenterAzul;
use App\Repository\Game\Azul\PlayerAzulRepository;
use App\Repository\Game\Azul\PersonalBoardAzulRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Game\Azul\GameAzul;

class PlayerService
{
    private EntityManagerInterface $entityManager;
    private PlayerAzulRepository $playerAzulRepository;
    private PersonalBoardAzulRepository $personalBoardAzulRepository;

    public function __construct(EntityManagerInterface $entityManager, PlayerAzulRepository $playerAzulRepository, PersonalBoardAzulRepository $personalBoardAzulRepository)
    {
        $this->entityManager = $entityManager;
        $this->playerAzulRepository = $playerAzulRepository;
        $this->personalBoardAzulRepository = $personalBoardAzulRepository;
    }

    public function takeTilesFromCenter(PlayerAzul $player, CenterAzul $center, string $color): void
    {
        // prendre des tuiles du centre
    }

    public function placeTilesOnBoard(PlayerAzul $player, array $tiles): void
    {
            // placer des tuiles sur le plateau du joueur
    }

    public function managePersonalBoard(PlayerAzul $player): void
    {
        // gérer le plateau personnel du joueur
    }


    public function updatePersonalBoard(PersonalBoardAzul $personalBoard, array $patternLines, array $floorLine): void
{


    // Met à jour la propriété
    $personalBoard->setPatternLine($patternLines);
    $personalBoard->setFloorLine($floorLine);

    // S'assurer que l'entité est suivie
    if (!$this->entityManager->contains($personalBoard)) {
        $this->entityManager->persist($personalBoard);
    }

    // Forcer Doctrine à recalculer le change set
    $uow = $this->entityManager->getUnitOfWork();
    $meta = $this->entityManager->getClassMetadata(get_class($personalBoard));
    $uow->recomputeSingleEntityChangeSet($meta, $personalBoard);

    // Sauvegarde en base
    $this->entityManager->flush();
}



    public function getPlayerByUsername(string $username, GameAzul $game): ?PlayerAzul
    {

   $player =    $this->playerAzulRepository->findByUsernameAndGame($username, $game);
   return $player;
    }

    public function getPersonnalBoardByID(int $id): ?PersonalBoardAzul
{
    return $this->personalBoardAzulRepository->findByPlayerId($id);
}

}
