<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
try {
    $plan = Illuminate\Support\Facades\DB::table('plans')->first();
    print_r($plan);
} catch (\Exception $e) {
    echo $e->getMessage();
}
