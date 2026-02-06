<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

$app = require BASE_PATH . '/bootstrap/app.php';

$response = $app->handle(Walu\Core\Request::capture());
$response->send();
