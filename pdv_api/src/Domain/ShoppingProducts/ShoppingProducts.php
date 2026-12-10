<?php

namespace PDV\Api\Domain\ShoppingProducts;

class ShoppingProducts
{
  public function __construct(
    private int $productId,
    private int $quantity,
    private int $unitPrice,
  ) {}

  public function productId()
  {
    return $this->productId;
  }

  public function quantity()
  {
    return $this->quantity;
  }

  public function unitPrice()
  {
    return $this->unitPrice;
  }
}
