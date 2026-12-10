<?php

namespace PDV\Api\Infrastructure\Shoppings;

use DateTimeInterface;
use PDO;
use PDV\Api\Domain\Shoppings\Shoppings;
use PDV\Api\Domain\Shoppings\ShoppingsRepository;

class PdoShoppingsRepository implements ShoppingsRepository
{
  public function __construct(private PDO $connection) {}

  public function save(Shoppings $shoppings): bool
  {
    $this->connection->beginTransaction();
    try {
      $queryInsertShoppings = "  INSERT INTO pdv.shoppings (
                                          user_id
                                      , 	total
                                      , 	payment_method_id
                                  ) 	VALUES (
                                        :user_id
                                      ,	:total
                                      ,	:payment_method_id
                                  ) RETURNING id
      ";

      $statement = $this->connection->prepare($queryInsertShoppings);
      $statement->execute([
        ':user_id' => $shoppings->userId,
        ':total' => $shoppings->total(),
        ':payment_method_id' => $shoppings->paymentMethod
      ]);

      $shoppingId = $statement->fetchColumn();

      // shopping_products
      $queryInsertShoppingProducts = " INSERT INTO pdv.shopping_products (
                                          shopping_id,
                                          product_id,
                                          quantity,
                                          unit_price
                                      ) VALUES (
                                          :shopping_id,
                                          :product_id,
                                          :quantity,
                                          :unit_price
                                      )
      ";

      $statement = $this->connection->prepare($queryInsertShoppingProducts);

      foreach ($shoppings->products() as $product) {
        $statement->execute([
          ':shopping_id' => $shoppingId,
          ':product_id' => $product->productId(),
          ':quantity' => $product->quantity(),
          ':unit_price' => $product->unitPrice()
        ]);
      }

      $this->connection->commit();

      return true;
    } catch (\Throwable $th) {
      if ($this->connection->inTransaction()) {
        $this->connection->rollBack();
      }

      return false;
    }
  }

  public function sales(
    ?DateTimeInterface $startDate = null,
    ?DateTimeInterface $endDate = null
  ): array {
    $hasDateFilters = '';
    $parameters = [];

    if ($startDate) {
      $hasDateFilters .= ' AND s.created_at >= :start_date';
      $parameters[':start_date'] = $startDate->format('Y-m-d H:i:s');
    }

    if ($endDate) {
      $hasDateFilters .= ' AND s.created_at <= :end_date';
      $parameters[':end_date'] = $endDate->format('Y-m-d H:i:s');
    }

    $query = "  SELECT
                    '#' || s.id AS \"codeSale\",
                    s.created_at AS \"data\",
                    (SELECT c.name
                     FROM pdv.clients c
                     WHERE c.id = s.client_id) AS \"client\",
                    u.name AS \"seller\",
                    s.total AS \"total\",
                    pm.description AS \"paymentMethod\"
                FROM pdv.shoppings s,
                     pdv.users u,
                     pdv.payment_methods pm
                WHERE s.user_id = u.id
                AND s.payment_method_id = pm.id
                {$hasDateFilters}
                ORDER BY s.id DESC
    ";

    $statement = $this->connection->prepare($query);
    $statement->execute($parameters);

    return $statement->fetchAll();
  }
}
