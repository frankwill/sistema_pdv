<?php

namespace PDV\Api\Domain\Products;

use DateTimeInterface;
use JsonSerializable;

class Products implements JsonSerializable
{
  public function __construct(
    private int $id,
    private string $name,
    private string $barCode,
    private string $category,
    private string $measurementUnit,
    private int $inventory,
    private int $minInventory,
    private int $sellingPrice,
    private int $costPrice,
    private ?string $description = null,
    private ?DateTimeInterface $validate = null,
    private ?DateTimeInterface $createdAt = null,
    private ?DateTimeInterface $modifiedAt = null,
    private ?string $image = null
  ) {}

  public function jsonSerialize(): array
  {
    return [
      'id' => $this->id,
      'name' => $this->name,
      'barCode' => $this->barCode,
      'category' => $this->category,
      'measurement_unit' => $this->measurementUnit,
      'inventory' => $this->inventory,
      'min_inventory' => $this->minInventory,
      'selling_price' => $this->sellingPrice,
      'cost_price' => $this->costPrice,
      'description' => $this->description,
      'validate' => $this->validate?->format('d/m/Y'),
      'created_at' => $this->createdAt?->format('d/m/Y H:i:s'),
      'modified_at' => $this->modifiedAt?->format('d/m/Y H:i:s'),
      'image' => $this->image
    ];
  }

  public function getImagePath(): string
  {
    return $this->image;
  }

  public function setImagePath(string $imagePath): void
  {
    $this->image = $imagePath;
  }
}
