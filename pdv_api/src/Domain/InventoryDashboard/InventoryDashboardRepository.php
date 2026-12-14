<?php

namespace PDV\Api\Domain\InventoryDashboard;

interface InventoryDashboardRepository
{
  public function summary(): array;
  public function productsInInventory(): array;
  public function recentTransactions(): array;
}
