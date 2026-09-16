<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Profissional;
use App\Models\User;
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
        $user = User::factory()->create([
            'name' => 'Luan',
            'email' => 'test@example.com',
        ]);

        $this->call(PlanilhaSeeder::class);
        $this->call(ExpositorSeeder::class);

        // Login de desenvolvimento ligado ao dono da planilha, para ver e testar os cadastros.
        Profissional::query()->where('nome', 'Luan')->update(['user_id' => $user->id]);
    }
}
