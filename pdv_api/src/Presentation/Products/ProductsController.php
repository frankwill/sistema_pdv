<?php

namespace PDV\Api\Presentation\Products;

use PDV\Api\Domain\Products\ProductsRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ProductsController implements RequestHandlerInterface
{
  public function __construct(private ProductsRepository $productsRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getQueryParams();
    if (!is_array($parameters)) {
      return Response::json('Invalid query params', 400);
    }

    $productParam = filter_var($parameters['q'] ?? null);

    $products = $this->productsRepository->all($productParam);

    if (empty($products)) {
      return Response::json('Nenhum produto encontrado', 404);
    }

    return Response::json('Produtos encontrados', 200, $products);
  }
}
