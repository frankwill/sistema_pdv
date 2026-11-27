<?php

namespace PDV\Api\Presentation\Routing;

use PDV\Api\Presentation\Http\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Factory\ServerRequestFactory;

class Router
{
  private static array $routes = [];

  /** @param class-string<RequestHandlerInterface> $handlerClass */
  public static function add(string $method, string $uri, string $handlerClass): void
  {
    self::$routes[] = [
      'method' => $method,
      'uri' => $uri,
      'handler' => $handlerClass
    ];
  }

  public static function dispatch(): ResponseInterface
  {
    $request = ServerRequestFactory::createFromGlobals();

    $method = $request->getMethod();
    $uri = $request->getUri()->getPath();

    foreach (self::$routes as $route) {
      if ($route['method'] === $method && $route['uri'] === $uri) {
        $handlerClass = $route['handler'];
        $handler = new $handlerClass();

        if (!$handler instanceof RequestHandlerInterface) {
          throw new \LogicException(sprintf(
            'Route handler %s must implement %s.',
            $handlerClass,
            RequestHandlerInterface::class
          ));
        }

        return $handler->handle($request);
      }
    }

    return Response::json('No matching routes', 404);
  }
}
