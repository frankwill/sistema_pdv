<?php

namespace PDV\Api\Domain\Shoppings;

use DateTimeInterface;
use PDV\Api\Domain\ShoppingProducts\ShoppingProducts;

class Shoppings
{
  /** @param ShoppingProducts[] $products */
  public function __construct(
    public int $userId,
    public int $total,
    public int $paymentMethod,
    public array $products,
    public ?int $id = null,
    public ?DateTimeInterface $createdAt = null,
    public ?int $clientId = null,
  ) {}
}
