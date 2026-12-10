<?php

namespace PDV\Api\Infrastructure\Products;

use DateTimeImmutable;
use PDO;
use PDOStatement;
use PDV\Api\Domain\Products\Products;
use PDV\Api\Domain\Products\ProductsRepository;

class PdoProductsRepository implements ProductsRepository
{
  public function __construct(
    private PDO $connection
  ) {}

  public function all(?string $param): array
  {
    if ($param === null || trim($param) === '') {
      $statement = $this->connection->query(
        'SELECT * FROM pdv.products ORDER BY name ASC'
      );

      return $this->hydrateProductsList($statement);
    }

    $query = "  SELECT  *
                FROM    pdv.products p
                WHERE   p.name      LIKE UPPER(:q)
                OR      p.barcode   LIKE :q
                OR      p.category  LIKE UPPER(:q)
                ORDER BY p.name ASC
    ";
    $statement = $this->connection->prepare($query);
    $statement->execute([':q' => "%{$param}%"]);
    return $this->hydrateProductsList($statement);
  }

  public function findById(int $productId): ?Products
  {
    $statement = $this->connection->prepare('SELECT * FROM pdv.products WHERE id = :id');
    $statement->execute([':id' => $productId]);
    $productData = $statement->fetch();

    if ($productData === false) {
      return null;
    }

    return $this->hydrateProduct($productData);
  }

  public function hydrateProductsList(PDOStatement $statement): array
  {
    $productsDataList = $statement->fetchAll();
    $productsList = [];

    foreach ($productsDataList as $productData) {
      $productsList[] = $this->hydrateProduct($productData);
    }

    return $productsList;
  }

  public function add(Products $product): bool
  {
    $query = "  INSERT INTO pdv.products (
                    name
                ,	  barcode
                ,	  category
                ,	  measurement_unit
                ,	  description
                ,	  inventory
                ,	  min_inventory
                ,	  validate
                ,	  selling_price
                ,	  cost_price
                ,   image
                ) 	VALUES (
                    UPPER(:name)
                ,	  :barcode
                ,   UPPER(:category)
                ,	  UPPER(:measurementUnit)
                ,	  :description
                ,	  :inventory
                ,	  :minInventory
                ,	  :validate
                ,	  :sellingPrice
                ,	  :costPrice
                ,	  :image
                )
    ";

    $statement = $this->connection->prepare($query);
    return $statement->execute([
      ':name' => $product->name,
      ':barcode' => $product->barCode,
      ':category' => $product->category,
      ':measurementUnit' => $product->measurementUnit,
      ':description' => $product->description,
      ':inventory' => $product->inventory(),
      ':minInventory' => $product->minInventory,
      ':validate' => $product->validate->format('Y-m-d'),
      ':sellingPrice' => $product->sellingPrice(),
      ':costPrice' => $product->costPrice(),
      ':image' => $product->image,
    ]);
  }

  public function edit(Products $product): bool
  {
    $query = "  UPDATE pdv.products
                SET
                    name = UPPER(:name)
                ,	  barcode = :barcode
                ,	  category = UPPER(:category)
                ,	  measurement_unit = UPPER(:measurementUnit)
                ,	  description = :description
                ,	  inventory = :inventory
                ,	  min_inventory = :minInventory
                ,	  validate = :validate
                ,	  selling_price = :sellingPrice
                ,	  cost_price = :costPrice
                ,   image = :image
                WHERE id = :id
    ";

    $statement = $this->connection->prepare($query);
    return $statement->execute([
      ':id' => $product->id(),
      ':name' => $product->name,
      ':barcode' => $product->barCode,
      ':category' => $product->category,
      ':measurementUnit' => $product->measurementUnit,
      ':description' => $product->description,
      ':inventory' => $product->inventory(),
      ':minInventory' => $product->minInventory,
      ':validate' => $product->validate->format('Y-m-d'),
      ':sellingPrice' => $product->sellingPrice(),
      ':costPrice' => $product->costPrice(),
      ':image' => $product->image,
    ]);
  }

  public function delete(int $id): bool
  {
    $query = "DELETE FROM pdv.products WHERE id = :id";
    $statement = $this->connection->prepare($query);
    return $statement->execute([':id' => $id]);
  }

  private function hydrateProduct(array $productData): Products
  {
    return new Products(
      $productData['name'],
      $productData['barcode'],
      $productData['category'],
      $productData['measurement_unit'],
      (int) $productData['inventory'],
      (int) $productData['min_inventory'],
      (int) $productData['selling_price'],
      (int) $productData['cost_price'],
      (int) $productData['id'],
      $productData['description'],
      $this->dateFromNullable($productData['validate'] ?? null),
      $this->dateFromNullable($productData['created_at'] ?? null),
      $this->dateFromNullable($productData['modified_at'] ?? null),
      $productData['image']
    );
  }

  private function dateFromNullable(?string $date): ?DateTimeImmutable
  {
    return $date === null || trim($date) === ''
      ? null
      : new DateTimeImmutable($date);
  }
}
