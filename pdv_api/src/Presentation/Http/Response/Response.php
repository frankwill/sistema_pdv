<?php

namespace PDV\Api\Presentation\Http\Response;

use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Response as Psr7Response;

class Response
{
  public static function json(
    string $message,
    int $statusCode,
    array|null $data = null
  ): ResponseInterface {

    $response = new Psr7Response($statusCode);
    $response = $response->withHeader(
      'Content-Type',
      'application/json; charset=utf-8'
    );

    $responseData = [
      'success' => $statusCode >= 200 && $statusCode < 300,
      'message' => $message,
      'data' => $data
    ];

    $response->getBody()->write(
      json_encode(
        $responseData,
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
      )
    );

    return $response;
  }
}
