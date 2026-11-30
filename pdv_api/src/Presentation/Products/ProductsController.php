<?php

namespace PDV\Api\Presentation\Products;

use PDV\Api\Infrastructure\Products\PdoProductsRepository;
use PDV\Api\Presentation\Http\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ProductsController implements RequestHandlerInterface
{
  public function __construct(private PdoProductsRepository $repository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $products = $this->repository->allProducts();

    return Response::json('Produtos encontrados', 200, $products);
  }
}
