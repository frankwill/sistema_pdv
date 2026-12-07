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

  public function allProducts(?string $param): array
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

  private function hydrateProduct(array $productData): Products
  {
    return new Products(
      $productData['id'],
      $productData['name'],
      $productData['barcode'],
      $productData['category'],
      $productData['measurement_unit'],
      $productData['inventory'],
      $productData['min_inventory'],
      $productData['selling_price'],
      $productData['cost_price'],
      $productData['description'],
      new DateTimeImmutable($productData['validate']),
      new DateTimeImmutable($productData['created_at']),
      new DateTimeImmutable($productData['modified_at']),
      $productData['image']
    );
  }
}
