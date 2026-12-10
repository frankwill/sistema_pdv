<?php

namespace PDV\Api\Domain\Shoppings;

use DateTimeInterface;
use PDV\Api\Domain\ShoppingProducts\ShoppingProducts;

class Shoppings
{
  /** @param ShoppingProducts[] $products */
  public function __construct(
    public int $userId,
    private int $total,
    public int $paymentMethod,
    private array $products,
    public ?int $id = null,
    public ?DateTimeInterface $createdAt = null,
    public ?int $clientId = null,
  ) {}

  public function total()
  {
    return $this->total;
  }

  public function products()
  {
    return $this->products;
  }
}
