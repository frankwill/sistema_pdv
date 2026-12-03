<?php

namespace PDV\Api\Presentation\Routing;

use PDV\Api\Presentation\Http\Response\Response;
use PDV\Api\Presentation\Http\Middleware\JsonBodyMiddleware;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Factory\ServerRequestFactory;

class Router
{
  private static array $routes = [];

  public static function add(
    string $method,
    string $uri,
    callable $handlerFactory,
    array $middlewares = []
  ): void
  {
    self::$routes[] = [
      'method' => $method,
      'uri' => $uri,
      'handler' => $handlerFactory,
      'middlewares' => $middlewares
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

        $middlewares = [new JsonBodyMiddleware(), ...$route['middlewares']];

        foreach (array_reverse($middlewares) as $middleware) {
          if (!$middleware instanceof MiddlewareInterface) {
            throw new \LogicException(sprintf(
              'Route middleware must implement %s.',
              MiddlewareInterface::class
            ));
          }

          $handler = new MiddlewareRequestHandler($middleware, $handler);
        }

        return $handler->handle($request);
      }
    }

    return Response::json('No matching routes', 404);
  }
}

class MiddlewareRequestHandler implements RequestHandlerInterface
{
  public function __construct(
    private MiddlewareInterface $middleware,
    private RequestHandlerInterface $next
  ) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    return $this->middleware->process($request, $this->next);
  }
}
