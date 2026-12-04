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
    $userId = filter_var($parameters['userId'], FILTER_VALIDATE_INT);
    $total = filter_var($parameters['total'], FILTER_VALIDATE_INT);
    $paymentMethodId = filter_var($parameters['paymentMethodId'], FILTER_VALIDATE_INT);
    $productId = filter_var($parameters['productId'], FILTER_VALIDATE_INT);
    $quantity = filter_var($parameters['quantity'], FILTER_VALIDATE_INT);
    $unitPrice = filter_var($parameters['unitPrice'], FILTER_VALIDATE_INT);

    $shoppingProducts = ['products' => new ShoppingProducts($productId, $quantity, $unitPrice)];

    if(
      !$userId ||
      !$total ||
      !$paymentMethodId ||
      !$productId ||
      !$quantity ||
      !$unitPrice
    ) {
      Response::json("Invalid parameters", 400);
    }

    $shoppings = new Shoppings(
      $userId,
      $total,
      $paymentMethodId,
      $shoppingProducts
    );

    $saveResult = $this->repository->save($shoppings);
    if(!$saveResult) {
      return Response::json('Não foi possivel concluir a venda', 500);
    }

    return Response::json('Compra finalizada', 201);
  }
}
