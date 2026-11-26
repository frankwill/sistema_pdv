<?php

namespace PDV\Api\Presentation\Routing;

class Route
{
  public static function get(string $uri, array $action): void
  {
    Router::add('GET', $uri, $action);
  }

  public static function post(string $uri, array $action): void
  {
    Router::add('POST', $uri, $action);
  }

  public static function put(string $uri, array $action): void
  {
    Router::add('PUT', $uri, $action);
  }

  public static function delete(string $uri, array $action): void
  {
    Router::add('DELETE', $uri, $action);
  }
}
