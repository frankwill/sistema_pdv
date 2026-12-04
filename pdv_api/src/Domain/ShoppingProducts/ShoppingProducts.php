<?php

namespace PDV\Api\Domain\ShoppingProducts;

class ShoppingProducts
{
  public function __construct(
    public int $productId,
    public int $quantity,
    public int $unitPrice,
  ) {}
}
