<?php

namespace PDV\Api\Presentation\Routing;

use Psr\Http\Server\MiddlewareInterface;

class Route
{
  /** @param MiddlewareInterface[] $middlewares */
  public static function get(string $uri, callable $handlerFactory, array $middlewares = []): void
  {
    Router::add('GET', $uri, $handlerFactory, $middlewares);
  }

  /** @param MiddlewareInterface[] $middlewares */
  public static function post(string $uri, callable $handlerFactory, array $middlewares = []): void
  {
    Router::add('POST', $uri, $handlerFactory, $middlewares);
  }

  /** @param MiddlewareInterface[] $middlewares */
  public static function put(string $uri, callable $handlerFactory, array $middlewares = []): void
  {
    Router::add('PUT', $uri, $handlerFactory, $middlewares);
  }

  /** @param MiddlewareInterface[] $middlewares */
  public static function delete(string $uri, callable $handlerFactory, array $middlewares = []): void
  {
    Router::add('DELETE', $uri, $handlerFactory, $middlewares);
  }
}
