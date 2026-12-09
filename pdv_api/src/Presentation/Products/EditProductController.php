<?php

namespace PDV\Api\Presentation\Products;

use DateTimeImmutable;
use PDV\Api\Domain\Products\Products;
use PDV\Api\Domain\Products\ProductsRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class EditProductController implements RequestHandlerInterface
{
  public function __construct(private ProductsRepository $productsRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getAttribute('parsedBody', []);
    if (!is_array($parameters)) {
      return Response::json('Invalid request body', 400);
    }

    $id = filter_var($parameters['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($parameters['name'] ?? null);
    $barcode = filter_var($parameters['barcode'] ?? null);
    $category = filter_var($parameters['category'] ?? null);
    $measurementUnit = filter_var($parameters['measurement_unit'] ?? null);
    $description = filter_var($parameters['description'] ?? null);
    $inventory = filter_var($parameters['inventory' ?? null], FILTER_VALIDATE_INT);
    $minInventory = filter_var($parameters['min_inventory' ?? null], FILTER_VALIDATE_INT);
    $validate = filter_var($parameters['validate'] ?? null);
    $sellingPrice = filter_var($parameters['selling_price' ?? null], FILTER_VALIDATE_INT);
    $costPrice = filter_var($parameters['cost_price' ?? null], FILTER_VALIDATE_INT);

    if (
      !$id ||
      !$name ||
      !$barcode ||
      !$category ||
      !$measurementUnit ||
      !$inventory ||
      !$minInventory ||
      !$validate ||
      !$sellingPrice  ||
      !$costPrice
    ) {
      return Response::json('Invalid or missing purchase data', 400);
    }

    $product = new Products(
      $name,
      $barcode,
      $category,
      $measurementUnit,
      $inventory,
      $minInventory,
      $sellingPrice,
      $costPrice,
      null,
      $description,
      new DateTimeImmutable($validate),
      null,
      null,
      null
    );

    $product->setId($id);

    $result = $this->productsRepository->edit($product);
    if(!$result) {
      return Response::json('Ocorreu um erro ao tentar editar um produto', 400);
    }

    return Response::json('Produto editado com sucesso', 201);
  }
}
