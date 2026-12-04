<?php

namespace PDV\Api\Infrastructure\Shoppings;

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
        ':total' => $shoppings->total,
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

      foreach ($shoppings->products as $product) {
        $statement->execute([
          ':shopping_id' => $shoppingId,
          ':product_id' => $product->productId,
          ':quantity' => $product->quantity,
          ':unit_price' => $product->unitPrice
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
}
