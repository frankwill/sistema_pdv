<?php

namespace PDV\Api\Domain\Products;

interface ProductsRepository
{
  public function allProducts(): array;
  public function findById(int $productId): ?Products;
  public function search(string $param): array;
}
