<?php

namespace PDV\Api\Presentation\Shoppings;

use PDV\Api\Application\Shoppings\CreateShopping;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ShoppingsController implements RequestHandlerInterface
{
  public function __construct(private CreateShopping $createShopping) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getAttribute('parsedBody', []);
    if (!is_array($parameters)) {
      return Response::json('Invalid request body', 400);
    }

    $userId = filter_var($parameters['userId'] ?? null, FILTER_VALIDATE_INT);
    $paymentMethodId = filter_var($parameters['paymentMethodId'] ?? null, FILTER_VALIDATE_INT);
    $missingUserId = $userId === false || $userId === null || $userId <= 0;
    $missingPaymentMethod = $paymentMethodId === false || $paymentMethodId === null || $paymentMethodId <= 0;
    $missingItems = !isset($parameters['items']) || !is_array($parameters['items']);

    if (
      $missingUserId ||
      $missingPaymentMethod ||
      $missingItems
    ) {
      return Response::json('Invalid or missing purchase data', 400);
    }

    $items = [];
    foreach ($parameters['items'] as $item) {
      if (!is_array($item)) {
        return Response::json('Invalid item data', 400);
      }

      $productId = filter_var($item['productId'] ?? null, FILTER_VALIDATE_INT);
      $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
      $missingProductId = $productId === false || $productId === null || $productId <= 0;
      $missingQuantity = $quantity === false || $quantity === null || $quantity <= 0;

      if ($missingProductId || $missingQuantity) {
        return Response::json('Invalid product or quantity', 400);
      }
      $items[] = ['productId' => $productId, 'quantity' => $quantity];
    }

    try {
      $saveResult = $this->createShopping->execute($userId, $paymentMethodId, $items);
    } catch (\DomainException $exception) {
      return Response::json($exception->getMessage(), 400);
    }

    if (!$saveResult) {
      return Response::json('Não foi possivel concluir a venda', 500);
    }

    return Response::json('Compra finalizada', 201);
  }
}
