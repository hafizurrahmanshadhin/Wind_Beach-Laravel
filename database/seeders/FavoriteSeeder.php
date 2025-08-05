<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FavoriteSeeder extends Seeder {
    public function run(): void {
        DB::table('favorites')->insert([
            [
                'user_id'     => 2,
                'name'        => 'Cala Pous',
                'latitude'    => '3.8263741',
                'longitude'   => '40.0505199',
                'is_favorite' => 1,
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
        ]);
    }
}
