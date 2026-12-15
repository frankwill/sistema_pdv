<?php

namespace PDV\Api\Presentation\Inventory;

use PDV\Api\Domain\Inventory\Inventory;
use PDV\Api\Domain\Inventory\InventoryRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class AddMovementInventoryController implements RequestHandlerInterface
{

  public function __construct(private InventoryRepository $inventoryRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getAttribute('parsedBody', []);

    if (!is_array($parameters)) {
      return Response::json('Invalid request body', 500);
    }

    $productId = filter_var($parameters['productId'], FILTER_VALIDATE_INT);
    $type = filter_var($parameters['type']);
    $quantity = filter_var($parameters['quantity'], FILTER_VALIDATE_INT);
    $description = filter_var($parameters['description']);
    $userId = filter_var($parameters['userId'], FILTER_VALIDATE_INT);

    $inventory = new Inventory(
      $productId,
      $type,
      $quantity,
      $description,
      null,
      null,
      $userId
    );

    $result = $this->inventoryRepository->addMovement($inventory);

    if(!$result) {
      return Response::json('Ocorreu um erro ao realizar essa movimentação', 500);
    }

    return Response::json('Movimentação realizada com sucesso', 201);
  }
}
