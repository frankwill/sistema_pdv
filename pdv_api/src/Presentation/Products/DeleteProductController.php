<?php

namespace PDV\Api\Presentation\Products;

use PDV\Api\Domain\Products\ProductsRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class DeleteProductController implements RequestHandlerInterface
{
  public function __construct(private ProductsRepository $productsRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getQueryParams();
    if (!is_array($parameters)) {
      return Response::json('Invalid request body', 400);
    }

    $id = filter_var($parameters['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id) {
      return Response::json('Invalid or missing purchase data', 400);
    }

    $result = $this->productsRepository->delete($id);

    if(!$result) {
      return Response::json('Ocorreu um erro ao excluir o produto', 400);
    }

    return Response::json('Produto excluido com sucesso', 200);
  }
}
