<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Grant;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Grant::factory()->count(50)->create();
        $this->call([
            RoleSeeder::class,
        ]);




    }
}
