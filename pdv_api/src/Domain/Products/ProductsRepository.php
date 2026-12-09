<?php

namespace PDV\Api\Domain\Products;

interface ProductsRepository
{
  public function all(?string $param): array;
  public function findById(int $productId): ?Products;
  public function add(Products $product): bool;
  public function edit(Products $product): bool;
  public function delete(int $id): bool;
}
