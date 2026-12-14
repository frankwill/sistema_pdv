<?php

namespace PDV\Api\Infrastructure\InventoryDashboard;

use PDV\Api\Domain\InventoryDashboard\InventoryDashboardRepository;

class PdoInventoryDashboard implements InventoryDashboardRepository
{
  public function __construct(private \PDO $connection) {}

  public function summary(): array
  {
    $query = "  SELECT
                    COUNT(id)         \"totalProducts\"
                ,		COUNT(inventory)  \"totalItens\"
                ,		(
                      SELECT count(id)
                      FROM 	pdv.products p
                      WHERE  p.inventory < p.min_inventory
                    )                 \"lowInventory\"
                FROM 	pdv.products
    ";

    $statement = $this->connection->query($query);
    return $statement->fetchAll();
  }
}

