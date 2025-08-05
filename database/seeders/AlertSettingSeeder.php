<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlertSettingSeeder extends Seeder {
    public function run(): void {
        DB::table('alert_settings')->insert([
            [
                'user_id'        => 2,
                'favorite_id'    => 1,
                'wind_direction' => 'NW',
                'wind_speed_min' => 10,
                'wind_speed_max' => 20,
                'planning_ahead' => 1,
                'specific_day'   => '2025-03-12',
                'hours_of_day'   => '13:00-16:00',
                'is_active'      => 1,
                'status'         => 'active',
                'created_at'     => Carbon::now(),
                'updated_at'     => Carbon::now(),
                'deleted_at'     => null,
            ],
        ]);
    }
}
