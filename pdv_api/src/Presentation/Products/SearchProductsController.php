<?php

namespace PDV\Api\Presentation\Products;

use PDV\Api\Domain\Products\ProductsRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class SearchProductsController implements RequestHandlerInterface
{
  public function __construct(private ProductsRepository $repository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getQueryParams();
    if (!is_array($parameters)) {
      return Response::json('Invalid query params', 400);
    }

    $productParam = filter_var($parameters['q'] ?? null);

    if (!$productParam || empty($productParam)) {
      return Response::json('Invalid product param', 400);
    }

    $products = $this->repository->search($productParam);

    if (empty($products)) {
      return Response::json('Nenhum produto encontrado', 404);
    }

    return Response::json('Produto encontrado', 200, $products);
  }
}
