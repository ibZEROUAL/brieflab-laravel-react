<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Comptes de démonstration (mot de passe : « password »).
 */
class UserSeeder extends Seeder
{
    public const FORMATEUR_EMAIL = 'formateur@brieflab.test';

    public const COORDINATION_EMAIL = 'coordination@brieflab.test';

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => self::FORMATEUR_EMAIL],
            ['name' => 'Formateur Démo', 'password' => 'password'],
        );

        User::updateOrCreate(
            ['email' => self::COORDINATION_EMAIL],
            ['name' => 'Coordination Pédagogique', 'password' => 'password'],
        );
    }
}
