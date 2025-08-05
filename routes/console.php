<?php

use App\Console\Commands\MakeService;
use App\Console\Commands\SendAlerts;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

//# registering make service class command
Artisan::command('make:service {name}', function ($name) {
    $this->call(MakeService::class, ['name' => $name]);
});

Schedule::command(SendAlerts::class)->everyMinute();
