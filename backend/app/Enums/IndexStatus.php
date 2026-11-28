<?php

namespace App\Enums;

/**
 * Statut d'indexation d'un document.
 */
enum IndexStatus: string
{
    case NotIndexed = 'not_indexed';
    case Pending = 'pending';
    case Indexed = 'indexed';
    case Failed = 'failed';
}
