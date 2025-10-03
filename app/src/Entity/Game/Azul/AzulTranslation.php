<?php

namespace App\Entity\Game\Azul;

interface AzulTranslation
{
    // LOG MESSAGES
    public const  CANNOT_CHOOSE_TILE = "n'a pas pu choisir la tuile";
    public const  CHOOSE_TILE = " a choisi la tuile ";
    public const  PLACE_TILE = " a placé la tuile ";
    public const  DURING_GAME = " durant la partie ";
    public const  CANNOT_PLACE_TILE_ON_PATTERN_LINE = " n'a pas pu placer la tuile sur la ligne MOTIF";
    public const  CANNOT_PLACE_TILE_ON_WALL = " n'a pas pu placer la tuile sur le mur";
    public const  NEW_ROUND = "Une nouvelle manche a commencé durant la partie ";
    public const  CANNOT_CREATE_NEW_ROUND = "Échec de la création d'une nouvelle manche dans la partie ";
    public const  SYSTEM_PLACE_TILE = "Le système a placé la tuile ";
    public const  PLAYER_WIN = " a gagné la partie ";
    public const  GAME_STRING = "La partie ";
    public const  GAME_ENDED = " s'est terminée";

    
    // RESPONSE MESSAGES
    public const  RESPONSE_ALREADY_PLAYED = "Le joueur a déjà joué";
    public const  RESPONSE_CANNOT_CHOOSE_TILE = "Impossible de choisir cette tuile";
    public const  RESPONSE_NEED_TO_CHOOSE_TILE = "Vous devez choisir une tuile";
    public const  RESPONSE_TILE_PLACED = "Tuile placée";
    public const  RESPONSE_CHOOSE_TILE = "Choisissez une tuile";
    public const  RESPONSE_TILE_INVALID_POSITION = "Impossible de placer la tuile ici";
    public const  RESPONSE_CANNOT_PLACE_TILE_ON_PATTERN_LINE = "Impossible de placer la tuile sur cette ligne motif";
    public const  RESPONSE_CANNOT_PLACE_TILE_ON_WALL = "Impossible de placer la tuile sur le mur";
    public const  RESPONSE_END_TURN = "Tour terminé";

}
