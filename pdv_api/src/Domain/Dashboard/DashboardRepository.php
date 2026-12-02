<?php

namespace PDV\Api\Domain\Dashboard;

interface DashboardRepository
{
  public function summary(): array;
  public function recentSales(): array;
  public function inventoryAlerts(): array;
}
