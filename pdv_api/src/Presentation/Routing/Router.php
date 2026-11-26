<?php

namespace PDV\Api\Presentation\Routing;

use PDV\Api\Presentation\Http\Response;
use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Factory\ServerRequestFactory;

class Router
{
  private static array $routes = [];

  public static function add(string $method, string $uri, array $action): void
  {
    self::$routes[] = [
      'method' => $method,
      'uri' => $uri,
      'action' => $action
    ];
  }

  public static function dispatch(): void
  {
    $request = ServerRequestFactory::createFromGlobals();

    $method = $request->getMethod();
    $uri = $request->getUri()->getPath();

    foreach (self::$routes as $route) {
      if (
        $route['method'] !== $method ||
        $route['uri'] !== $uri
      ) {
        Response::json(
          404,
          [
            'success' => false,
            'message' => 'Rota não encontrada',
            'data' => null
          ]
        );
      }

      [$controller, $action] = $route['action'];
      $controller = new $controller();
      $response = $controller->$action($request);
      print_r($response); die;

      return;
    }
  }
}
