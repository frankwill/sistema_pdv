<?php

namespace PDV\Api\Presentation\Routing;

use PDV\Api\Presentation\Http\Response\Response;
use PDV\Api\Presentation\Http\Middleware\JsonBodyMiddleware;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Factory\ServerRequestFactory;

class Router
{
  private static array $routes = [];

  public static function add(string $method, string $uri, callable $handlerFactory): void
  {
    self::$routes[] = [
      'method' => $method,
      'uri' => $uri,
      'handler' => $handlerFactory
    ];
  }

  public static function dispatch(): ResponseInterface
  {
    $request = ServerRequestFactory::createFromGlobals();

    $method = $request->getMethod();
    $uri = $request->getUri()->getPath();

    foreach (self::$routes as $route) {
      if ($route['method'] === $method && $route['uri'] === $uri) {
        $handler = ($route['handler'])();

        if (!$handler instanceof RequestHandlerInterface) {
          throw new \LogicException(sprintf(
            'Route handler %s must implement %s.',
            RequestHandlerInterface::class
          ));
        }

        return (new JsonBodyMiddleware())->process($request, $handler);
      }
    }

    return Response::json('No matching routes', 404);
  }
}
