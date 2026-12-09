<?php

use PDV\Api\Infrastructure\Database\ConnectionCreator;
use PDV\Api\Presentation\Routing\Router;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$pdo = ConnectionCreator::createConnection();

$routes = require_once __DIR__ . '/../src/Presentation/Routing/routes.php';

$routes($pdo);

$response = Router::dispatch();

http_response_code($response->getStatusCode());

foreach ($response->getHeaders() as $name => $values) {
  foreach ($values as $value) {
    header(sprintf('%s: %s', $name, $value), false);
  }
}

echo $response->getBody();
