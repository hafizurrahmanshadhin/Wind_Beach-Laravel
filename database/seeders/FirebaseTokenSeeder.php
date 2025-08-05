<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FirebaseTokenSeeder extends Seeder {
    public function run(): void {
        DB::table('firebase_tokens')->insert([
            [
                'id'         => 1,
                'user_id'    => 2,
                'token'      => 'cwL0Zb4NQ3CDXaHhkokzk4:APA91bGvnvnN88IZQKdVbYriMYMG7HzQD--Ee4xE6NbNmXU8isXo3Nn6TzYL89EaGAbihH6KjIyeUuta0-bgdttMEVUiT-T_K4XtJ7pvWnFlg7mEOisddnk',
                'device_id'  => null,
                'status'     => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'deleted_at' => null,
            ],
            [
                'id'         => 2,
                'user_id'    => 3,
                'token'      => 'cwL0Zb4NQ3CDXaHhkokzk4:APA91bGvnvnN88IZQKdVbYriMYMG7HzQD--Ee4xE6NbNmXU8isXo3Nn6TzYL89EaGAbihH6KjIyeUuta0-bgdttMEVUiT-T_K4XtJ7pvWnFlg7mEOisddnk',
                'device_id'  => null,
                'status'     => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'deleted_at' => null,
            ],
            [
                'id'         => 3,
                'user_id'    => 1,
                'token'      => 'cwL0Zb4NQ3CDXaHhkokzk4:APA91bGvnvnN88IZQKdVbYriMYMG7HzQD--Ee4xE6NbNmXU8isXo3Nn6TzYL89EaGAbihH6KjIyeUuta0-bgdttMEVUiT-T_K4XtJ7pvWnFlg7mEOisddnk',
                'device_id'  => null,
                'status'     => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'deleted_at' => null,
            ],
        ]);
    }
}
