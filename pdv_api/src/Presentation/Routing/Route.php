<?php

namespace PDV\Api\Presentation\Routing;

class Route
{
  public static function get(string $uri, callable $handlerFactory): void
  {
    Router::add('GET', $uri, $handlerFactory);
  }

  public static function post(string $uri, callable $handlerFactory): void
  {
    Router::add('POST', $uri, $handlerFactory);
  }

  public static function put(string $uri, callable $handlerFactory): void
  {
    Router::add('PUT', $uri, $handlerFactory);
  }

  public static function delete(string $uri, callable $handlerFactory): void
  {
    Router::add('DELETE', $uri, $handlerFactory);
  }
}
