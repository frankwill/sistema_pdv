<?php

namespace PDV\Api\Domain\Inventory;

interface InventoryRepository
{
  public function summary(): array;
  public function productsInInventory(): array;
  public function recentTransactions(): array;
  public function addMovement(Inventory $inventory): bool;
}
