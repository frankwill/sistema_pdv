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

  public function productsInInventory(): array
  {
    $query = "SELECT
                  p.name            \"product\"
                ,	p.inventory       \"inventory\"
                ,	p.min_inventory   \"minInventory\"
              FROM 	pdv.products p
              WHERE	p.inventory > 0
    ";

    $statement = $this->connection->query($query);
    return $statement->fetchAll();
  }

  public function recentTransactions(): array
  {
    $query = "  SELECT	DISTINCT
                    p.name
                  ,	p.modified_at
                FROM
                    pdv.inventory_movements im
                  ,	pdv.products p
                WHERE	im.product_id = p.id
                ORDER BY p.modified_at DESC
    ";

    $statement = $this->connection->query($query);
    return $statement->fetchAll();
  }
}
