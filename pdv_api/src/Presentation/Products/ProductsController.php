<?php

namespace PDV\Api\Presentation\Products;

use PDV\Api\Presentation\Http\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ProductsController implements RequestHandlerInterface
{
  public function handle(ServerRequestInterface $request): ResponseInterface
  {

    $products = [
      ['id' => 1, 'name' => 'Mouse'],
      ['id' => 2, 'name' => 'Teclado']
    ];

    return Response::json('Produtos encontrados', 200, $products);
  }
}
