<?php

namespace PDV\Api\Domain\Products;

interface ProductsRepository
{
  public function allProducts(): array;
}
