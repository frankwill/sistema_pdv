<?php

namespace PDV\Api\Infrastructure\Inventory;

use PDV\Api\Domain\Inventory\InventoryRepository;

class PdoInventoryRepository implements InventoryRepository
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
                ,	  p.inventory       \"inventory\"
                ,	  p.min_inventory   \"minInventory\"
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

  public function addMovement(): bool
  {
    $query = "  INSERT INTO pdv.inventory_movements (
                  product_id
                ,	type
                ,	quantity
                ,	user_id
                ) VALUES (
                  :product_id
                ,	:type
                ,	:quantity
                ,	:user_id
                )
    ";

    $productId = null;
    $type = null;
    $quantity = null;
    $userId = null;

    $statement = $this->connection->prepare($query);
    return $statement->execute([
      ':product_id' => $productId,
      ':type' => $type,
      ':quantity' => $quantity,
      ':user_id' => $userId
    ]);
  }
}
