<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Ken Kaneki',
            'email' => 'eyepatch@ghoul.com',
            'password' => bcrypt('iam@ghoul69'),
        ]);

        User::factory(6)->create();
    }
}
