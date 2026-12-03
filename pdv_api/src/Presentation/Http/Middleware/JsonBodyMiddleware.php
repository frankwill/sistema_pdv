<?php

namespace PDV\Api\Presentation\Http\Middleware;

use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class JsonBodyMiddleware implements MiddlewareInterface
{
  public function process(
    ServerRequestInterface $request,
    RequestHandlerInterface $handler
  ): ResponseInterface {
    $contentType = strtolower(trim(explode(';', $request->getHeaderLine('Content-Type'))[0]));

    if ($contentType !== 'application/json') {
      return $handler->handle($request);
    }

    $body = (string) $request->getBody();

    if (trim($body) === '') {
      return $handler->handle($request->withAttribute('parsedBody', []));
    }

    try {
      $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
    } catch (\JsonException) {
      return Response::json('Invalid JSON body', 400);
    }

    if (!is_array($data)) {
      return Response::json('The JSON body must be an object or an array', 400);
    }

    return $handler->handle($request->withAttribute('parsedBody', $data));
  }
}
