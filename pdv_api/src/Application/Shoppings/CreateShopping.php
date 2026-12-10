<?php

namespace PDV\Api\Application\Shoppings;

use PDV\Api\Domain\Products\ProductsRepository;
use PDV\Api\Domain\ShoppingProducts\ShoppingProducts;
use PDV\Api\Domain\Shoppings\Shoppings;
use PDV\Api\Domain\Shoppings\ShoppingsRepository;
use DomainException;

/** Coordinates product-price lookup, total calculation, and purchase persistence. */
class CreateShopping
{
  public function __construct(
    private ProductsRepository $productsRepository,
    private ShoppingsRepository $shoppingsRepository
  ) {}

  /**
   * @param array<array{productId: int, quantity: int}> $items
   */
  public function execute(int $userId, int $paymentMethodId, array $items): bool
  {
    if ($items === []) {
      throw new DomainException('A compra precisa ter ao menos um produto.');
    }

    $products = [];
    $total = 0;

    foreach ($items as $item) {
      $productId = $item['productId'] ?? 0;
      $quantity = $item['quantity'] ?? 0;
      if (!is_int($productId) || $productId <= 0 || !is_int($quantity) || $quantity <= 0) {
        throw new DomainException('Produto ou quantidade inválidos.');
      }

      $product = $this->productsRepository->findById($productId);
      if ($product === null) {
        throw new DomainException(sprintf('Produto %d não encontrado.', $productId));
      }

      $unitPrice = $product->sellingPrice();
      $total += $unitPrice * $quantity;
      $products[] = new ShoppingProducts($productId, $quantity, $unitPrice);
    }

    return $this->shoppingsRepository->save(new Shoppings(
      $userId,
      $total,
      $paymentMethodId,
      $products
    ));
  }
}
