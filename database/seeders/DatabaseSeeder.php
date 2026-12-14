<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Templates\TPL_NAVY_01\TplNavy01Seeder;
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

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $seeders = [
            RolePermissionSeeder::class,
            TenantSeeder::class,
            UserSeeder::class,
            AppSettingSeeder::class,
            SocialMediaSeeder::class,
            BackupPermissionSeeder::class,

            TplNavy01Seeder::class,
        ];

        foreach ($seeders as $seeder) {
            $this->call($seeder);
        }
    }
}
