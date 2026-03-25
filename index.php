<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Request.php';
require_once __DIR__ . '/src/RandomGenerator.php';
require_once __DIR__ . '/src/Renderer.php';
require_once __DIR__ . '/src/App.php';

session_start();

$request = new \App\Src\Request($_GET, $_POST);
$renderer = new \App\Src\Renderer();
$app = new \App\Src\App($request, $renderer);
$app->run();
