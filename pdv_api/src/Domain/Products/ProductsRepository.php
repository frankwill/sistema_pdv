<?php

namespace PDV\Api\Domain\Products;

interface ProductsRepository
{
  public function allProducts(?string $param): array;
  public function findById(int $productId): ?Products;
  public function addProduct(Products $product): bool;
}
