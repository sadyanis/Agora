<?php

namespace App\Generator\Game;


use App\Repository\Game\Puissance4\GridP4Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Id\AbstractIdGenerator;

class GridIdGenerator extends AbstractIdGenerator
{
    public function __construct(
        private readonly GridP4Repository $gridP4Repository
    ) {
    }

    public function generateId(EntityManagerInterface $em, $entity): mixed
    {

        $grid = $this->gridP4Repository->findOneBy([], ['id' => 'DESC']);
        $id = $grid == null ? 0 : $grid->getId();

        return $id + 1;
    }

}
