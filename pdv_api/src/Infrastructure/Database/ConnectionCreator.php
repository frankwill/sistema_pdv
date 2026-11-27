<?php

namespace PDV\Api\Infrastructure\Database;

use PDO;

class ConnectionCreator
{
  public static function createConnection(): PDO
  {
    $host = $_ENV['DB_HOST'];
    $port = $_ENV['DB_PORT'];
    $dbName = $_ENV['DB_NAME'];
    $user = $_ENV['DB_USER'];
    $password = $_ENV['DB_PASSWORD'];

    $dns = "pgsql:host={$host};port={$port};dbname={$dbName};user={$user};password={$password}";
    $connection = new PDO($dns);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    return $connection;
  }
}
