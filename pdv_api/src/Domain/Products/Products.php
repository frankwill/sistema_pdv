<?php

namespace PDV\Api\Domain\Products;

use DateTimeInterface;
use JsonSerializable;

class Products implements JsonSerializable
{
  public function __construct(
    public string $name,
    public string $barCode,
    public string $category,
    public string $measurementUnit,
    private int $inventory,
    public int $minInventory,
    private int $sellingPrice,
    private int $costPrice,
    private ?int $id = null,
    public ?string $description = null,
    public ?DateTimeInterface $validate = null,
    public ?DateTimeInterface $createdAt = null,
    public ?DateTimeInterface $modifiedAt = null,
    public ?string $image = null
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

  public function setId(int $id): void
  {
    $this->id = $id;
  }

  public function inventory()
  {
    return $this->inventory;
  }

  public function sellingPrice()
  {
    return $this->sellingPrice;
  }

  public function costPrice()
  {
    return $this->costPrice;
  }

  public function id()
  {
    return $this->id;
  }
}
