<?php

namespace PDV\Api\Presentation\Shoppings;

use PDV\Api\Domain\ShoppingProducts\ShoppingProducts;
use PDV\Api\Domain\Shoppings\Shoppings;
use PDV\Api\Domain\Shoppings\ShoppingsRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ShoppingsController implements RequestHandlerInterface
{
  public function __construct(private ShoppingsRepository $repository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getAttribute('parsedBody', []);
    if (!is_array($parameters)) {
      return Response::json('Invalid request body', 400);
    }

    $requiredFields = [
      'userId',
      'total',
      'paymentMethodId',
      'productId',
      'quantity',
      'unitPrice',
    ];
    $values = [];

    foreach ($requiredFields as $field) {
      $value = filter_var($parameters[$field] ?? null, FILTER_VALIDATE_INT);
      if ($value === false || $value === null || $value <= 0) {
        return Response::json(sprintf('Invalid or missing parameter: %s', $field), 400);
      }
      $values[$field] = $value;
    }

    $shoppingProducts = ['products' => new ShoppingProducts(
      $values['productId'],
      $values['quantity'],
      $values['unitPrice']
    )];

    $shoppings = new Shoppings(
      $values['userId'],
      $values['total'],
      $values['paymentMethodId'],
      $shoppingProducts
    );

    $saveResult = $this->repository->save($shoppings);
    if(!$saveResult) {
      return Response::json('Não foi possivel concluir a venda', 500);
    }

    return Response::json('Compra finalizada', 201);
  }
}
