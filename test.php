<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\Illuminate\Support\Facades\DB::enableQueryLog();

$request = Illuminate\Http\Request::create('/profiles', 'GET', ['department_id' => 1, 'search' => '']);
app()->instance('request', $request);

$controller = app(\App\Http\Controllers\ProfileController::class);
$response = $controller->index($request);

$view = $response->getData();
echo 'Users count: ' . count($view['users']) . PHP_EOL;
print_r(\Illuminate\Support\Facades\DB::getQueryLog());
