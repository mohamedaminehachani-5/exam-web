<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        Note::create([
            'title' => 'Bienvenue',
            'content' => 'Ceci est une note de démonstration.',
            'priority' => 'low',
            'user_id' => $user->id,
        ]);

        Note::create([
            'title' => 'À faire',
            'content' => "Terminer le CRUD React/Laravel.\nTester les erreurs 401/422.",
            'priority' => 'medium',
            'user_id' => $user->id,
        ]);

        Note::create([
            'title' => 'Important',
            'content' => 'Ne pas oublier de rendre le compte rendu PDF (4–6 pages).',
            'priority' => 'high',
            'user_id' => $user->id,
        ]);
    }
}
