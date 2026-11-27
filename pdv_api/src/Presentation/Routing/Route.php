<?php

namespace PDV\Api\Presentation\Routing;

class Route
{
  /** @param class-string<\Psr\Http\Server\RequestHandlerInterface> $handlerClass */
  public static function get(string $uri, string $handlerClass): void
  {
    Router::add('GET', $uri, $handlerClass);
  }

  /** @param class-string<\Psr\Http\Server\RequestHandlerInterface> $handlerClass */
  public static function post(string $uri, string $handlerClass): void
  {
    Router::add('POST', $uri, $handlerClass);
  }

  /** @param class-string<\Psr\Http\Server\RequestHandlerInterface> $handlerClass */
  public static function put(string $uri, string $handlerClass): void
  {
    Router::add('PUT', $uri, $handlerClass);
  }

  /** @param class-string<\Psr\Http\Server\RequestHandlerInterface> $handlerClass */
  public static function delete(string $uri, string $handlerClass): void
  {
    Router::add('DELETE', $uri, $handlerClass);
  }
}
