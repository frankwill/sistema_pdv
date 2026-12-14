<?php

namespace PDV\Api\Domain\InventoryDashboard;

interface InventoryDashboardRepository
{
  public function summary(): array;
}
