<?php

namespace Database\Seeders;

use Database\Seeders\AlertSettingSeeder;
use Database\Seeders\FavoriteSeeder;
use Database\Seeders\FirebaseTokenSeeder;
use Database\Seeders\SystemSettingSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call([
            UserSeeder::class,
            SystemSettingSeeder::class,
            FirebaseTokenSeeder::class,
            FavoriteSeeder::class,
            AlertSettingSeeder::class,
        ]);
    }
}
