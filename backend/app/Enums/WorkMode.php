<?php

namespace App\Enums;

/**
 * Mode de travail prévu par les modalités pédagogiques d'un brief.
 */
enum WorkMode: string
{
    case Individuel = 'individuel';
    case Groupe = 'groupe';
}
