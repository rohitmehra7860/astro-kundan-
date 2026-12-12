<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(SampleDataSeeder::class);
        $this->call(AstroKundanContentSeeder::class);
        $this->call(AstroKundanEditorialContentSeeder::class);
    }
}
