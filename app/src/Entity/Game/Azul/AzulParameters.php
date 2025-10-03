<?php

namespace App\Entity\Game\Azul;

interface AzulParameters
{
    // AZUL GAME PARAMETERS
    public const int MIN_NUMBER_OF_PLAYER = 2;
    public const int MAX_NUMBER_OF_PLAYER = 4;

    // PLAYER PARAMETERS
    public const int NUMBER_OF_TILES_PER_PLAYER = 20;

    // FLOOR PARAMETERS
    public const int MAX_NUMBER_OF_FLOOR_TILES = 7;

    // TILE BAG PARAMETERS
    public const int MAX_NUMBER_OF_TILES_IN_THE_BAG = 101;

    // WALL PARAMETERS
    public const int NUMBER_OF_ROWS_IN_WALL = 5;
    public const int NUMBER_OF_COLUMNS_IN_WALL = 5;

    // PATTERN LINE PARAMETERS
    public const int MIN_PATTERN_LINE_LENGTH = 1;
    public const int MAX_PATTERN_LINE_LENGTH = 5;

    // GAME PHASES
    public const string PHASE_SETUP = 'setup'; // Phase d'initialisation
    public const string PHASE_PLAYING = 'playing'; // Phase de jeu (pioche et placement)
    public const string PHASE_SCORING = 'scoring'; // Phase de décompte des points

    // GAME STATUSES
    public const string STATUS_NOT_STARTED = 'not_started'; // Partie non commencée
    public const string STATUS_IN_PROGRESS = 'in_progress'; // Partie en cours
    public const string STATUS_FINISHED = 'finished'; // Partie terminée

    // FACTORY PARAMETERS
    public const int TILES_PER_FACTORY = 4; // Nombre de tuiles par fabrique
}
