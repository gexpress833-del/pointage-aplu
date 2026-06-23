<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Holiday;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'nom' => 'Administrateur',
                'email' => 'admin@apl.cd',
                'password' => 'admin123',
                'role' => 'admin',
                'cabinet' => null,
            ],
            [
                'nom' => 'Responsable RH',
                'email' => 'rh@apl.cd',
                'password' => 'rh123',
                'role' => 'rh',
                'cabinet' => null,
            ],
            [
                'nom' => 'Admin Cabinet Test',
                'email' => 'cabinet@apl.cd',
                'password' => 'cabinet123',
                'role' => 'cabinet_admin',
                'cabinet' => 'president',
            ],
            [
                'nom' => 'Utilisateur Test Admin',
                'email' => 'test.admin@apl.cd',
                'password' => 'test1234',
                'role' => 'admin',
                'cabinet' => null,
            ],
            [
                'nom' => 'Utilisateur Test RH',
                'email' => 'test.rh@apl.cd',
                'password' => 'test1234',
                'role' => 'rh',
                'cabinet' => null,
            ],
            [
                'nom' => 'Utilisateur Test Cabinet',
                'email' => 'test.cabinet@apl.cd',
                'password' => 'test1234',
                'role' => 'cabinet_admin',
                'cabinet' => 'president',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'nom' => $user['nom'],
                    'password' => \Illuminate\Support\Facades\Hash::make($user['password']),
                    'role' => $user['role'],
                    'cabinet' => $user['cabinet'],
                ]
            );
        }

        // Exemples de jours fériés
        $holidays = [
            ['name' => 'Nouvel An', 'date' => date('2027-01-01')],
            ['name' => 'Fête du Travail', 'date' => date('2027-05-01')],
        ];

        foreach ($holidays as $h) {
            Holiday::updateOrCreate(
                ['date' => $h['date']],
                ['name' => $h['name'], 'description' => null]
            );
        }
    }
}
