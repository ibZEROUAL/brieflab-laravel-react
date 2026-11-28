<?php

namespace App\Enums;

enum DocumentType: string
{
    case Referentiel = 'referentiel';
    case FicheSprint = 'fiche_sprint';
    case Brief = 'brief';
    case Guide = 'guide';
    case Autre = 'autre';
}
