<?php

namespace PDV\Api\Infrastructure\Dashboard;

use PDV\Api\Domain\Dashboard\DashboardRepository;

class PdoDashboardRepository implements DashboardRepository
{
  public function __construct(
    private \PDO $connection
  ) {}

  public function summary(): array {
    $query = "  SELECT
                (
                    SELECT COALESCE(SUM(total), 0)
                    FROM pdv.shoppings
                    WHERE created_at >= CURRENT_DATE
                      AND created_at < CURRENT_DATE + INTERVAL '1 day'
                )  \"sales_today\",
                (
                    SELECT COALESCE(SUM(total), 0)
                    FROM pdv.shoppings
                    WHERE created_at >= DATE_TRUNC('month', CURRENT_DATE)
                      AND created_at < DATE_TRUNC('month', CURRENT_DATE) + INTERVAL '1 month'
                )  \"sales_month\",
                (
                    SELECT COUNT(*)
                    FROM pdv.products
                )  \"total_products\",
                (
                    SELECT COUNT(*)
                    FROM pdv.clients
                )  \"total_clients\"
    ";

    $statement = $this->connection->query($query);
    return $statement->fetchAll();
  }

  public function recentSales(): array
  {
    $query = "  SELECT
                    s.id
                  ,	s.created_at
                  ,	s.total
                  ,	pm.description
                FROM
                    pdv.shoppings s
                  ,	pdv.payment_methods pm
                WHERE 	s.payment_method_id = pm.id
                ORDER BY s.created_at DESC
    ";

    $statement = $this->connection->query($query);
    return $statement->fetchAll();
  }

  public function inventoryAlerts(): array
  {
    $query = "  SELECT
                    p.name
                  ,	p.min_inventory
                  , 	p.inventory
                FROM 	pdv.products p
                WHERE  	p.inventory < p.min_inventory
    ";

    $statement = $this->connection->query($query);
    return $statement->fetchAll();
  }
}
